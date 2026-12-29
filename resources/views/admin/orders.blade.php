@extends('layouts.admin')

@section('header', 'Orders')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <search class="flex-1">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <label for="admin-order-search" class="sr-only">Search orders</label>
                <input id="admin-order-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search by #ID or customer..."
                       class="flex-1 min-w-48 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                <label for="admin-order-status" class="sr-only">Filter by status</label>
                <select id="admin-order-status" name="status" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                    <option value="all" @selected(($status ?? 'all') === 'all')>All Statuses</option>
                    @foreach(\App\Models\Order::STATUSES as $st)
                        <option value="{{ $st }}" @selected(($status ?? 'all') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-medium">Filter</button>
            </form>
        </search>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $orders->total() }} total orders</p>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="table-region" tabindex="0" role="region" aria-label="Platform orders management">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <caption class="sr-only">All marketplace orders with status controls</caption>
                <thead class="bg-gray-50 dark:bg-gray-800/60">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Order</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Customer</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Items</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Total</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Update Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($orders as $order)
                        <tr>
                            <th scope="row" class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white text-left">
                                #{{ $order->id }}
                                <span class="block text-xs font-normal text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</span>
                            </th>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <p class="font-medium text-gray-900 dark:text-white">{{ $order->user?->name ?? 'Guest' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $order->user?->email ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $order->items->sum('quantity') }} items</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">{{ $order->formatted_total }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="status-{{ $order->id }}" class="sr-only">Order #{{ $order->id }} status</label>
                                    <select id="status-{{ $order->id }}" name="status"
                                            class="px-2.5 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-xs font-semibold text-gray-900 dark:text-white">
                                        @foreach(\App\Models\Order::STATUSES as $st)
                                            <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors">
                                        Save
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                    Inspect &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        {{ $orders->links() }}
    </div>
</div>
@endsection
