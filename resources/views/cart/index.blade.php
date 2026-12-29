@extends('layouts.app')

@section('title', 'Shopping Cart - ' . config('app.name'))

@section('content')
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Shopping Cart</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Free standard shipping on orders ${{ number_format($totals['free_shipping_threshold'], 0) }}+.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($cartItems->count() > 0)
        @if($totals['amount_to_free_shipping'] > 0)
            <div class="mb-6 rounded-2xl border border-indigo-200 dark:border-indigo-900 bg-indigo-50/70 dark:bg-indigo-950/40 px-5 py-3 text-sm text-indigo-800 dark:text-indigo-200">
                Add <strong>${{ number_format($totals['amount_to_free_shipping'], 2) }}</strong> more to unlock <strong>free shipping</strong>!
            </div>
        @else
            <div class="mb-6 rounded-2xl border border-emerald-200 dark:border-emerald-900 bg-emerald-50/70 dark:bg-emerald-950/40 px-5 py-3 text-sm text-emerald-800 dark:text-emerald-200">
                Your order qualifies for <strong>FREE standard shipping</strong>.
            </div>
        @endif

        <div class="lg:grid lg:grid-cols-12 lg:gap-x-10 lg:items-start">
            <div class="lg:col-span-8">
                <div class="bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
                    <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($cartItems as $item)
                            <li class="flex flex-col sm:flex-row gap-4 py-6 px-4 sm:px-6">
                                <div class="shrink-0">
                                    <div class="w-24 h-24 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product->name }}" width="96" height="96" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex-1 flex flex-col justify-between min-w-0">
                                    <div class="flex justify-between gap-4">
                                        <div class="min-w-0">
                                            <h2 class="text-base font-semibold text-gray-900 dark:text-white truncate">
                                                <a href="{{ route('products.show', ['id' => $item->product->id]) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                                    {{ $item->product->name }}
                                                </a>
                                            </h2>
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                Sold by {{ $item->product->seller->name ?? 'Marketplace Seller' }} &bull; {{ $item->product->formatted_price }} each
                                            </p>
                                        </div>
                                        <p class="text-base font-bold text-indigo-600 dark:text-indigo-400 shrink-0">
                                            ${{ number_format(($item->product->price * $item->quantity) / 100, 2) }}
                                        </p>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between gap-4 flex-wrap">
                                        <form action="{{ route('cart.update', ['id' => $item->id]) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <label for="quantity-{{ $item->id }}" class="text-xs font-medium text-gray-600 dark:text-gray-400">Qty</label>
                                            <input type="number" id="quantity-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                                   class="w-20 px-2.5 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-center text-sm text-gray-900 dark:text-white">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-800 text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-gray-700 transition-colors">
                                                Update
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.destroy', ['id' => $item->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700 dark:text-rose-400 transition-colors">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="mt-8 lg:mt-0 lg:col-span-4">
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white pb-4 border-b border-gray-200 dark:border-gray-800">Order Summary</h2>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-600 dark:text-gray-400">Subtotal</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">${{ number_format($totals['subtotal'], 2) }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-600 dark:text-gray-400">Shipping</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $totals['shipping'] == 0 ? 'Free' : '$' . number_format($totals['shipping'], 2) }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-600 dark:text-gray-400">Estimated Tax (10%)</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">${{ number_format($totals['tax'], 2) }}</dd>
                        </div>
                        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between text-base font-bold">
                            <dt class="text-gray-900 dark:text-white">Order Total</dt>
                            <dd class="text-xl text-indigo-600 dark:text-indigo-400">${{ number_format($totals['total'], 2) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 space-y-3">
                        <a href="{{ route('checkout.index') }}"
                           class="w-full inline-flex justify-center items-center py-3.5 px-4 rounded-xl text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/25 transition-colors">
                            Proceed to Checkout
                        </a>
                        <a href="{{ route('products.index') }}"
                           class="w-full inline-flex justify-center items-center py-2.5 px-4 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <svg class="mx-auto h-16 w-16 text-gray-300 dark:text-gray-600 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Your cart is empty</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6 max-w-sm mx-auto">Browse our launch categories and add items to get started.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 rounded-xl text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
