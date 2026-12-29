<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\SellerOrderResource;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @group Orders
 *
 * Endpoints for placing orders and managing order workflows.
 */
class OrderController extends Controller
{
    /**
     * List orders
     *
     * Returns orders for the authenticated user based on role visibility (admin, seller, or customer). Requires authentication.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin view
        if ($user->isAdmin()) {
            // Admin can see all orders, with relationships loaded
            return $this->success(OrderResource::collection(
                Order::with('user', 'items.product')->latest()->paginate(10)
            ));
        }

        // Seller view (orders that include at least one of their products)
        if ($user->isSeller()) {
            $orders = Order::with('items.product')
                ->whereHas('items', function ($query) use ($user) {
                    $query->whereHas('product', function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    });
                })
                ->latest()
                ->paginate(10);

            return $this->success(SellerOrderResource::collection($orders));
        }

        // Customer view
        $query = $user->orders()->with('items.product')->latest();
        if ($request->filter === 'active') {
            $query->whereIn('status', ['pending', 'processing', 'shipped']);
        } elseif ($request->filter === 'previous') {
            $query->whereIn('status', ['delivered', 'cancelled']);
        }

        return $this->success(OrderResource::collection($query->get()));
    }

    /**
     * Show order
     *
     * Returns details for a specific order if the authenticated user is allowed to view it. Requires authentication.
     */
    public function show(Request $request, Order $order)
    {
        $order->load('items.product');

        $this->authorize('view', $order);

        if ($request->user()->isSeller()) {
            return $this->success(new SellerOrderResource($order));
        }

        return $this->success(new OrderResource($order));
    }

    /**
     * Update order status
     *
     * Updates the status of an order. Requires admin role.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $this->authorize('update', $order);

        $newStatus = $request->validated()['status'];

        $result = DB::transaction(function () use ($order, $newStatus) {
            $lockedOrder = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->status;

            if ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
                return ['error' => 'Cancelled orders cannot be reopened after stock has been restored.'];
            }

            if ($previousStatus === 'delivered' && $newStatus === 'cancelled') {
                return ['error' => 'Delivered orders cannot be cancelled.'];
            }

            $restoredStock = false;
            if ($previousStatus !== 'cancelled' && $newStatus === 'cancelled') {
                $productIds = $lockedOrder->items->pluck('product_id')->unique()->sort()->values();
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lockedOrder->items as $item) {
                    if ($product = $lockedProducts->get($item->product_id)) {
                        $product->increment('stock', $item->quantity);
                    }
                }
                $restoredStock = true;
            }

            $lockedOrder->update(['status' => $newStatus]);

            return ['order' => $lockedOrder, 'restored_stock' => $restoredStock];
        });

        if (isset($result['error'])) {
            return $this->error($result['error'], 422);
        }

        if (! empty($result['restored_stock'])) {
            CatalogCache::flushProducts();
        }

        return $this->success(new OrderResource($result['order']->fresh()), 'Order status updated successfully');
    }

    /**
     * Checkout
     *
     * Places a new order from the authenticated customer's cart and selected address. Requires customer role.
     */
    public function checkout(CheckoutRequest $request)
    {
        $this->authorize('create', Order::class);

        $validated = $request->validated();
        $user = $request->user();

        // Ensure the address belongs to the user
        $address = $user->addresses()->where('id', $validated['address_id'])->first();
        if (! $address) {
            return $this->error('Invalid address', 400);
        }

        // ---start transaction---
        $result = DB::transaction(function () use ($user, $address) {
            // Lock the customer's cart rows inside the transaction to prevent concurrent double-checkout
            $cartItems = CartItem::where('user_id', $user->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                return ['error' => 'Cart is empty', 'code' => 400];
            }

            // Lock products in deterministic order to prevent overselling / deadlocks
            $productIds = $cartItems->pluck('product_id')->unique()->sort()->values();
            $lockedProducts = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            foreach ($cartItems as $cartItem) {
                $product = $lockedProducts->get($cartItem->product_id);
                if (! $product || $product->stock < $cartItem->quantity) {
                    $name = $product?->name ?? 'Product';

                    return ['error' => "Product {$name} is out of stock", 'code' => 400];
                }
                $total += $product->price * $cartItem->quantity;
            }

            $fullAddress = "{$address->title}, {$address->address}, {$address->city}, {$address->postal_code}, {$address->country}";

            // Create Order Record
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'address' => $fullAddress,
                'total_price' => round($total / 100, 2),
            ]);

            // Move products from Cart to OrderItems and deduct stock
            foreach ($cartItems as $cartItem) {
                $product = $lockedProducts->get($cartItem->product_id);
                $product->decrement('stock', $cartItem->quantity);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $product->price,
                ]);
            }

            // Clear user's cart
            CartItem::where('user_id', $user->id)->delete();

            return ['order_id' => $order->id];
        });

        if (isset($result['error'])) {
            return $this->error($result['error'], $result['code']);
        }

        CatalogCache::flushProducts();

        return $this->success(['order_id' => $result['order_id']], 'Order placed successfully', 201);
    }
}
