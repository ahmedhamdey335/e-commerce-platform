<?php

namespace App\Services;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    /**
     * Place an order from the customer's cart inside a locked DB transaction.
     *
     * @param  array<string, mixed>|null  $newAddressPayload
     *
     * @throws \RuntimeException when the cart is empty or any product lacks sufficient stock
     */
    public function placeOrder(User $user, string $shippingAddress, ?array $newAddressPayload = null): Order
    {
        $order = DB::transaction(function () use ($user, $shippingAddress, $newAddressPayload): Order {
            $cartItems = CartItem::where('user_id', $user->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \RuntimeException('Your cart is empty.');
            }

            $productIds = $cartItems->pluck('product_id')->unique()->sort()->values();
            $lockedProducts = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cartItems as $item) {
                $product = $lockedProducts->get($item->product_id);
                if (! $product || $item->quantity > $product->stock) {
                    $name = $product?->name ?? 'Item';
                    throw new \RuntimeException("Product '{$name}' does not have enough stock.");
                }
                $item->setRelation('product', $product);
            }

            if ($newAddressPayload !== null) {
                Address::create($newAddressPayload);
            }

            $totals = PricingService::calculateCartTotals($cartItems);

            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totals['total'],
                'status' => 'pending',
                'address' => $shippingAddress,
            ]);

            foreach ($cartItems as $item) {
                $product = $lockedProducts->get($item->product_id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', $user->id)->delete();

            return $order;
        });

        CatalogCache::flushProducts();

        return $order;
    }
}
