<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display the authenticated customer's order history.
     */
    public function index(Request $request)
    {
        $query = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at');

        $filter = $request->input('status', 'all');
        if ($filter === 'active') {
            $query->whereIn('status', ['pending', 'processing', 'shipped']);
        } elseif (in_array($filter, Order::STATUSES, true)) {
            $query->where('status', $filter);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders', 'filter'));
    }

    /**
     * Display a single order's details.
     */
    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Allow a customer to cancel their own pending order and restore inventory.
     */
    public function cancel($id)
    {
        $order = Order::with('items')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        $cancelled = DB::transaction(function () use ($order) {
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

        if (! $cancelled) {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Only pending orders can be cancelled.');
        }

        CatalogCache::flushProducts();

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order #'.$order->id.' has been cancelled and stock restored.');
    }
}
