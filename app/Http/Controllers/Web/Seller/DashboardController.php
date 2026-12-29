<?php

namespace App\Http\Controllers\Web\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $productStats = Product::where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total_products')
            ->selectRaw('SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) as out_of_stock_count')
            ->selectRaw('SUM(CASE WHEN stock > 0 AND stock <= 5 THEN 1 ELSE 0 END) as low_stock_count')
            ->first();

        $totalProducts = (int) ($productStats->total_products ?? 0);
        $lowStockCount = (int) ($productStats->low_stock_count ?? 0);
        $outOfStockCount = (int) ($productStats->out_of_stock_count ?? 0);

        // SQL-aggregated seller order count and revenue in dollars (excludes cancelled orders)
        $orderStats = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.user_id', $user->id)
            ->selectRaw('COUNT(DISTINCT orders.id) as total_orders')
            ->selectRaw("COALESCE(SUM(CASE WHEN orders.status != 'cancelled' THEN order_items.price * order_items.quantity ELSE 0 END), 0) as revenue_cents")
            ->selectRaw("COALESCE(SUM(CASE WHEN orders.status != 'cancelled' THEN order_items.quantity ELSE 0 END), 0) as units_sold")
            ->first();

        $totalOrders = (int) ($orderStats->total_orders ?? 0);
        $totalRevenue = round(((int) ($orderStats->revenue_cents ?? 0)) / 100, 2);
        $unitsSold = (int) ($orderStats->units_sold ?? 0);

        $lowStockProducts = Product::where('user_id', $user->id)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $recentOrders = Order::whereHas('items.product', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with(['items.product', 'user'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'totalProducts',
            'lowStockCount',
            'outOfStockCount',
            'totalOrders',
            'totalRevenue',
            'unitsSold',
            'lowStockProducts',
            'recentOrders'
        ));
    }

    public function orders(Request $request)
    {
        $user = Auth::user();
        $status = $request->input('status', 'all');

        $query = Order::whereHas('items.product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['items.product', 'user'])
            ->orderByDesc('created_at');

        if (in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('seller.orders', compact('orders', 'status'));
    }
}
