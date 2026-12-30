<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    /**
     * Transition an order's status inside a locked transaction while enforcing terminal state rules.
     *
     * @return array{order?: Order, restored_stock?: bool, error?: string}
     */
    public function updateStatus(Order $order, string $newStatus): array
    {
        $result = DB::transaction(function () use ($order, $newStatus): array {
            $lockedOrder = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->status;

            if ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
                return ['error' => 'Cancelled orders cannot be reopened after inventory has been restored.'];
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

        if (! empty($result['restored_stock'])) {
            CatalogCache::flushProducts();
        }

        return $result;
    }
}
