@extends('layouts.seller')

@section('header', 'Seller Overview')

@section('content')
<div class="space-y-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Net Revenue</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">${{ number_format($totalRevenue, 2) }}</p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ number_format($unitsSold) }} units sold (excl. cancelled)</p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Orders</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ number_format($totalOrders) }}</p>
            <a href="{{ route('seller.orders.index') }}" class="mt-2 inline-block text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline">Manage fulfillment &rarr;</a>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Active Products</p>
            <p class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ number_format($totalProducts) }}</p>
            <a href="{{ route('seller.products.create') }}" class="mt-2 inline-block text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline">+ Add product</a>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Inventory Alerts</p>
            <p class="text-3xl font-extrabold {{ ($lowStockCount + $outOfStockCount) > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }} mt-2">
                {{ $lowStockCount + $outOfStockCount }}
            </p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $lowStockCount }} low stock &bull; {{ $outOfStockCount }} sold out</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Recent Orders -->
        <div class="xl:col-span-8 bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">Recent Orders</h2>
                <a href="{{ route('seller.orders.index') }}" class="text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline">View all</a>
            </div>

            <div class="table-region" tabindex="0" role="region" aria-label="Recent seller orders">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <caption class="sr-only">Recent orders containing your products</caption>
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Order</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Your Total</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($recentOrders as $order)
                            @php
                                $mySubtotal = $order->items
                                    ->filter(fn ($i) => $i->product?->user_id === auth()->id())
                                    ->sum(fn ($i) => $i->price * $i->quantity) / 100;
                            @endphp
                            <tr>
                                <th scope="row" class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white text-left">#{{ $order->id }}</th>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $order->user->name ?? 'Customer' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">${{ number_format($mySubtotal, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full
                                        @if($order->status === 'delivered') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300
                                        @elseif($order->status === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300
                                        @elseif($order->status === 'cancelled') bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300
                                        @else bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No orders containing your products yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Watchlist -->
        <div class="xl:col-span-4 bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">Low Stock Watchlist</h2>
                <a href="{{ route('seller.products.index', ['stock' => 'low']) }}" class="text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline">Review</a>
            </div>
            <ul class="divide-y divide-gray-200 dark:divide-gray-800">
                @forelse($lowStockProducts as $item)
                    <li class="px-6 py-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $item->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->formatted_price }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $item->stock <= 0 ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                {{ $item->stock }} left
                            </span>
                            <a href="{{ route('seller.products.edit', $item) }}" class="text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline">Restock</a>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">All products have healthy inventory!</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
