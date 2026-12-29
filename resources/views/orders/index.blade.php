@extends('layouts.app')

@section('title', 'My Orders - ' . config('app.name'))

@section('content')
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">My Orders</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Track fulfillment progress and review your order history.</p>
        </div>

        <nav aria-label="Filter orders by status" class="flex flex-wrap gap-2">
            @foreach(['all' => 'All', 'active' => 'Active', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('orders.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   @if(($filter ?? 'all') === $key) aria-current="page" @endif
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-colors {{ ($filter ?? 'all') === $key ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
                <article class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-6">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Order</p>
                                <p class="font-bold text-gray-900 dark:text-white">#{{ $order->id }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Placed on</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Total</p>
                                <p class="font-bold text-indigo-600 dark:text-indigo-400">{{ $order->formatted_total }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($order->status === 'delivered') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300
                                @elseif($order->status === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300
                                @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300
                                @elseif($order->status === 'cancelled') bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300
                                @else bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                            <a href="{{ route('orders.show', ['id' => $order->id]) }}" class="text-sm font-semibold text-indigo-600 hover:underline dark:text-indigo-400">
                                View details &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="px-6 py-4 flex items-center gap-4 flex-wrap">
                        @foreach($order->items->take(4) as $item)
                            <div class="flex items-center gap-2.5 text-sm">
                                <span class="font-medium text-gray-900 dark:text-white">{{ $item->product->name ?? 'Product' }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">&times; {{ $item->quantity }}</span>
                            </div>
                        @endforeach
                        @if($order->items->count() > 4)
                            <span class="text-xs text-gray-500 dark:text-gray-400">+{{ $order->items->count() - 4 }} more</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-20 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No orders found</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Explore our catalog to place your first order.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
