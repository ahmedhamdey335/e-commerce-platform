<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $query = Order::with(['user', 'items.product'])->orderByDesc('created_at');

        if (in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $numericId = ltrim($term, '#');
            $query->where(function ($q) use ($term, $numericId) {
                if (ctype_digit($numericId)) {
                    $q->where('id', (int) $numericId);
                }
                $q->orWhereHas('user', function ($uq) use ($term) {
                    $uq->where('name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%');
                });
            });
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('admin.orders', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product.seller']);

        return view('admin.order-show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $this->authorize('update', $order);

        $newStatus = $request->validated()['status'];

        $result = DB::transaction(function () use ($order, $newStatus) {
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

            return ['restored_stock' => $restoredStock];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        if (! empty($result['restored_stock'])) {
            CatalogCache::flushProducts();
        }

        return back()->with('success', "Order #{$order->id} status updated to ".ucfirst($newStatus).'.');
    }
}
