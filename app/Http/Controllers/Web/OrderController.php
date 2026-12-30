<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderCancellationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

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

        $rawFilter = $request->input('status', 'all');
        $filter = is_scalar($rawFilter) ? (string) $rawFilter : 'all';
        if ($filter === 'active') {
            $query->whereIn('status', ['pending', 'processing', 'shipped']);
        } elseif (in_array($filter, Order::STATUSES, true)) {
            $query->where('status', $filter);
        }

        $orders = $query->paginate(10)->withQueryString();

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'filter' => $filter,
        ]);
    }

    /**
     * Display a single order's details.
     */
    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Allow a customer to cancel their own pending order and restore inventory.
     */
    public function cancel($id, OrderCancellationService $cancellationService)
    {
        $order = Order::with('items')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        $cancelled = $cancellationService->cancelPendingOrder($order);

        if (! $cancelled) {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Only pending orders can be cancelled.');
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order #'.$order->id.' has been cancelled and stock restored.');
    }
}
