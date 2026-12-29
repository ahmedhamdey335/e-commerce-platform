@extends('layouts.seller')

@section('header', 'Order Fulfillment')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-gray-900 dark:text-white">Orders containing your inventory</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $orders->total() }} matching orders</p>
        </div>

        <nav aria-label="Filter orders by status" class="flex flex-wrap gap-2">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('seller.orders.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   @if(($status ?? 'all') === $key) aria-current="page" @endif
                   class="px-3 py-1.5 rounded-full text-xs font-semibold transition-colors {{ ($status ?? 'all') === $key ? 'bg-teal-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        @if($orders->count() > 0)
            <div class="table-region" tabindex="0" role="region" aria-label="Seller order fulfillment table">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <caption class="sr-only">Customer orders containing your products</caption>
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Order</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Customer &amp; Destination</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Your Items</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Your Subtotal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($orders as $order)
                            @php
                                $sellerItems = $order->items->filter(fn ($item) => $item->product?->user_id === auth()->id());
                                $sellerTotalDollars = $sellerItems->sum(fn ($item) => $item->price * $item->quantity) / 100;
                            @endphp
                            <tr>
                                <th scope="row" class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white text-left">#{{ $order->id }}</th>
                                <td class="px-6 py-4 text-sm">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $order->user->name ?? 'Customer' }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 max-w-xs truncate">{{ $order->address }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-700 dark:text-gray-300 space-y-1">
                                    @foreach($sellerItems as $item)
                                        <p>{{ $item->product->name ?? 'Product' }} <span class="font-semibold">&times; {{ $item->quantity }}</span></p>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">${{ number_format($sellerTotalDollars, 2) }}</td>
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
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                {{ $orders->links() }}
            </div>
        @else
            <div class="px-6 py-14 text-center text-sm text-gray-500 dark:text-gray-400">
                No orders found for this filter.
            </div>
        @endif
    </div>
</div>
@endsection
