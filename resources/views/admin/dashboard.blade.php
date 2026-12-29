@extends('layouts.admin')

@section('header', 'Dashboard Overview')

@section('content')
<div class="space-y-6">
    <!-- Top KPI Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Gross Revenue</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">${{ number_format($totalRevenue, 2) }}</p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Excluding cancelled orders</p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Orders</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ number_format($totalOrders) }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-400 font-medium">{{ $pendingOrders }} pending fulfillment</p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Catalog Products</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ number_format($totalProducts) }}</p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $lowStockProducts }} low or out of stock</p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Platform Users</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ number_format($totalUsers) }}</p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $customerCount }} customers &bull; {{ $sellerCount }} sellers &bull; {{ $adminCount }} admins</p>
        </div>
    </div>

    <!-- Breakdown Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">Top Categories</h2>
                <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Manage &rarr;</a>
            </div>
            <ul class="space-y-3">
                @forelse($topCategories as $cat)
                    <li class="flex items-center justify-between text-sm">
                        <span class="font-medium text-gray-800 dark:text-gray-200">{{ $cat->name }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                            {{ $cat->products_count }} products
                        </span>
                    </li>
                @empty
                    <li class="text-sm text-gray-500 dark:text-gray-400">No categories yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="lg:col-span-7 bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">View all &rarr;</a>
            </div>

            <div class="table-region" tabindex="0" role="region" aria-label="Recent platform orders">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <caption class="sr-only">Most recent orders across the marketplace</caption>
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Order</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($recentOrders as $order)
                            <tr>
                                <th scope="row" class="px-6 py-3.5 whitespace-nowrap text-sm font-semibold text-left">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">#{{ $order->id }}</a>
                                </th>
                                <td class="px-6 py-3.5 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $order->user->name ?? 'Customer' }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">{{ $order->formatted_total }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full
                                        @if($order->status === 'delivered') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300
                                        @elseif($order->status === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300
                                        @elseif($order->status === 'cancelled') bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300
                                        @else bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
