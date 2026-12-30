<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminAnalyticsService
{
    /**
     * Gather SQL-aggregated platform KPIs, order breakdowns, top categories, and recent orders.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $roleCounts = User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role');

        $totalUsers = (int) $roleCounts->sum();
        $customerCount = (int) ($roleCounts['customer'] ?? 0);
        $sellerCount = (int) ($roleCounts['seller'] ?? 0);
        $adminCount = (int) ($roleCounts['admin'] ?? 0);

        $productStats = Product::selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN stock <= 5 THEN 1 ELSE 0 END) as low_stock')
            ->first();

        $totalProducts = (int) ($productStats->total ?? 0);
        $lowStockProducts = (int) ($productStats->low_stock ?? 0);

        $orderStatusCounts = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $totalOrders = (int) $orderStatusCounts->sum();
        $pendingOrders = (int) ($orderStatusCounts['pending'] ?? 0);
        $totalRevenue = round((float) Order::where('status', '!=', 'cancelled')->sum('total_price'), 2);

        $topCategories = Category::withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->take(6)
            ->get();

        $recentOrders = Order::with('user')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return compact(
            'totalUsers',
            'customerCount',
            'sellerCount',
            'adminCount',
            'totalProducts',
            'lowStockProducts',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'orderStatusCounts',
            'topCategories',
            'recentOrders'
        );
    }
}
