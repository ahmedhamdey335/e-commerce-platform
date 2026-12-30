<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\SellerOrderResource;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;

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
    public function updateStatus(UpdateOrderStatusRequest $request, Order $order, OrderStatusService $statusService)
    {
        $this->authorize('update', $order);

        $result = $statusService->updateStatus($order, $request->validated()['status']);

        if (isset($result['error'])) {
            return $this->error($result['error'], 422);
        }

        return $this->success(new OrderResource($result['order']->fresh()), 'Order status updated successfully');
    }

    /**
     * Checkout
     *
     * Places a new order from the authenticated customer's cart and selected address. Requires customer role.
     */
    public function checkout(CheckoutRequest $request, CheckoutService $checkoutService)
    {
        $this->authorize('create', Order::class);

        $validated = $request->validated();
        $user = $request->user();

        // Ensure the address belongs to the user
        $address = $user->addresses()->where('id', $validated['address_id'])->first();
        if (! $address) {
            return $this->error('Invalid address', 400);
        }

        $fullAddress = "{$address->title}, {$address->address}, {$address->city}, {$address->postal_code}, {$address->country}";

        try {
            $order = $checkoutService->placeOrder($user, $fullAddress);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage(), 400);
        }

        return $this->success(['order_id' => $order->id], 'Order placed successfully', 201);
    }
}
