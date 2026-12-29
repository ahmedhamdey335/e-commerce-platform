@extends('layouts.admin')

@section('header', 'Order #' . $order->id)

@section('content')
<div class="space-y-6 max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back to All Orders</a>

        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <label for="order-detail-status" class="text-sm font-medium text-gray-700 dark:text-gray-300">Status:</label>
            <select id="order-detail-status" name="status"
                    class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm font-semibold text-gray-900 dark:text-white">
                @foreach(\App\Models\Order::STATUSES as $st)
                    <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">Update Status</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Customer</h2>
            <p class="text-base font-bold text-gray-900 dark:text-white">{{ $order->user?->name ?? 'Guest' }}</p>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->user?->email ?? '' }}</p>
            @if($order->user?->phone)
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->user->phone }}</p>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Shipping Destination</h2>
            <p class="text-sm text-gray-800 dark:text-gray-200">{{ $order->address }}</p>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Placed {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
            <h2 class="text-base font-bold text-gray-900 dark:text-white">Line Items</h2>
            <span class="text-lg font-extrabold text-indigo-600 dark:text-indigo-400">{{ $order->formatted_total }}</span>
        </div>

        <div class="table-region" tabindex="0" role="region" aria-label="Order line items">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <caption class="sr-only">Products included in order #{{ $order->id }}</caption>
                <thead class="bg-gray-50 dark:bg-gray-800/60">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Product</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Seller</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Unit Price</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Qty</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Line Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($order->items as $item)
                        <tr>
                            <th scope="row" class="px-6 py-4 text-left text-sm font-medium text-gray-900 dark:text-white">{{ $item->product?->name ?? 'Removed Product' }}</th>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $item->product?->seller?->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">${{ number_format($item->price_in_dollars, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold text-gray-900 dark:text-white">${{ number_format($item->line_total_in_dollars, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
