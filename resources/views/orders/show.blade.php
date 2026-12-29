@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - ' . config('app.name'))

@section('content')
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('orders.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">My Orders</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-gray-900 dark:text-gray-100 font-medium" aria-current="page">Order #{{ $order->id }}</li>
            </ol>
        </nav>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Order #{{ $order->id }}</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-4 py-1.5 rounded-full text-sm font-semibold
                    @if($order->status === 'delivered') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300
                    @elseif($order->status === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300
                    @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300
                    @elseif($order->status === 'cancelled') bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300
                    @else bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300
                    @endif">
                    {{ ucfirst($order->status) }}
                </span>

                @if($order->status === 'pending')
                    <form action="{{ route('orders.cancel', ['id' => $order->id]) }}" method="POST"
                          data-confirm-title="Cancel Order #{{ $order->id }}?"
                          data-confirm-message="This will cancel your pending order and release the reserved items back to inventory."
                          data-confirm-button="Yes, Cancel Order">
                        @csrf
                        <button type="submit" class="px-4 py-1.5 rounded-xl border border-rose-300 dark:border-rose-800 text-sm font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors">
                            Cancel Order
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="lg:grid lg:grid-cols-12 lg:gap-x-8">
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Items Ordered</h2>
                </div>
                <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($order->items as $item)
                        <li class="flex gap-4 py-5 px-6">
                            <div class="shrink-0 w-16 h-16 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800">
                                @if($item->product && $item->product->image)
                                    <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product->name }}" width="64" height="64" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 flex justify-between gap-4">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                        @if($item->product)
                                            <a href="{{ route('products.show', ['id' => $item->product->id]) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">{{ $item->product->name }}</a>
                                        @else
                                            <span class="text-gray-500">Product unavailable</span>
                                        @endif
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Qty: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-base font-bold text-indigo-600 dark:text-indigo-400">${{ number_format($item->line_total_in_dollars, 2) }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">${{ number_format($item->price_in_dollars, 2) }} each</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-3">Shipping Address</h2>
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $order->address }}</p>
            </div>
        </div>

        <div class="mt-8 lg:mt-0 lg:col-span-4">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-6 sticky top-24">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white pb-4 border-b border-gray-200 dark:border-gray-800">Order Summary</h2>
                @php
                    $itemsSubtotalDollars = round($order->items->sum(fn ($i) => $i->price * $i->quantity) / 100, 2);
                    $shippingAndTax = max(0, round($order->total_price - $itemsSubtotalDollars, 2));
                @endphp
                <dl class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-400">
                    <div class="flex justify-between">
                        <dt>Items Subtotal</dt>
                        <dd class="font-medium text-gray-900 dark:text-white">${{ number_format($itemsSubtotalDollars, 2) }}</dd>
                    </div>
                    @if($shippingAndTax > 0)
                        <div class="flex justify-between">
                            <dt>Shipping &amp; Tax</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">${{ number_format($shippingAndTax, 2) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-800 pt-4 text-base font-bold">
                        <dt class="text-gray-900 dark:text-white">Total Paid</dt>
                        <dd class="text-xl text-indigo-600 dark:text-indigo-400">{{ $order->formatted_total }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('orders.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 dark:border-gray-700 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                        &larr; Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
