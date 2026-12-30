<?php

namespace App\Http\Controllers\Web\Seller;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\ProductController as WebProductController;
use App\Models\Order;
use App\Models\Product;
use App\Services\SellerAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(SellerAnalyticsService $analyticsService)
    {
        $data = $analyticsService->getDashboardData(Auth::user());

        $data['lowStockProducts'] = $data['lowStockProducts']
            ->map(fn (Product $p): array => WebProductController::serializeProduct($p))
            ->values()
            ->all();

        return Inertia::render('Seller/Dashboard', $data);
    }

    public function orders(Request $request)
    {
        $user = Auth::user();
        $rawStatus = $request->input('status', 'all');
        $status = is_scalar($rawStatus) ? (string) $rawStatus : 'all';

        $query = Order::whereHas('items.product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['items.product', 'user'])
            ->orderByDesc('created_at');

        if (in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(12)->withQueryString();

        return Inertia::render('Seller/Orders/Index', [
            'orders' => $orders,
            'status' => $status,
        ]);
    }
}
