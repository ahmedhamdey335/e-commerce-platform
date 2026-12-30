<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $rawStatus = $request->input('status', 'all');
        $status = is_scalar($rawStatus) ? (string) $rawStatus : 'all';
        $query = Order::with(['user', 'items.product'])->orderByDesc('created_at');

        if (in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        $rawSearch = $request->input('search', '');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';
        if ($search !== '') {
            $numericId = ltrim($search, '#');
            $query->where(function ($q) use ($search, $numericId) {
                if (ctype_digit($numericId)) {
                    $q->where('id', (int) $numericId);
                }
                $q->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            });
        }

        $orders = $query->paginate(12)->withQueryString();

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product.seller']);

        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order, OrderStatusService $statusService)
    {
        $this->authorize('update', $order);

        $newStatus = $request->validated()['status'];
        $result = $statusService->updateStatus($order, $newStatus);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', "Order #{$order->id} status updated to ".ucfirst($newStatus).'.');
    }
}
