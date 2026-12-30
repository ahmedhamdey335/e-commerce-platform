<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderCancellationService
{
    /**
     * Cancel a customer's pending order and restore product stock inside a locked transaction.
     */
    public function cancelPendingOrder(Order $order): bool
    {
        $cancelled = DB::transaction(function () use ($order): bool {
            $lockedOrder = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();
            if ($lockedOrder->status !== 'pending') {
                return false;
            }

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

            $lockedOrder->update(['status' => 'cancelled']);

            return true;
        });

        if ($cancelled) {
            CatalogCache::flushProducts();
        }

        return $cancelled;
    }
}
