@extends('layouts.app')

@section('title', 'Welcome to ' . config('app.name'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-white dark:bg-gray-900 overflow-hidden border-b border-gray-200/70 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    Multi-Vendor Marketplace &bull; Free Shipping $100+
                </span>
                <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white sm:text-5xl lg:text-6xl leading-tight">
                    Curated everyday gear,
                    <span class="text-indigo-600 dark:text-indigo-400">direct from verified sellers</span>
                </h1>
                <p class="mt-5 text-base text-gray-600 dark:text-gray-400 sm:text-lg lg:text-xl max-w-2xl mx-auto lg:mx-0">
                    Shop electronics, desk setups, modern home goods, apparel, fitness, and personal care with real-time stock protection and transparent order tracking.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/25 transition-colors">
                        Shop All Products
                    </a>
                    <a href="#launch-categories"
                       class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl text-base font-semibold text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-950/60 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 transition-colors">
                        Explore Categories
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl p-6 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/50 dark:to-purple-950/50 border border-indigo-100 dark:border-indigo-900/50">
                        <p class="text-3xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $categories->count() }}</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">Launch Categories</p>
                        <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">Tech, Home, Fashion, Fitness &amp; Care</p>
                    </div>
                    <div class="rounded-2xl p-6 bg-gradient-to-br from-teal-50 to-emerald-50 dark:from-teal-950/50 dark:to-emerald-950/50 border border-teal-100 dark:border-teal-900/50">
                        <p class="text-3xl font-extrabold text-teal-600 dark:text-teal-400">3</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">Role Portals</p>
                        <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">Customer, Seller &amp; Admin workflows</p>
                    </div>
                    <div class="col-span-2 rounded-2xl p-6 bg-gray-50 dark:bg-gray-800/70 border border-gray-200 dark:border-gray-700 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-gray-900 dark:text-white">Sell on {{ config('app.name', 'Commerce') }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Manage inventory, track orders, and grow your storefront.</p>
                        </div>
                        <a href="{{ route('register', ['role' => 'seller']) }}" class="shrink-0 px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold transition-colors">
                            Start Selling
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Launch Categories Section -->
@if($categories->isNotEmpty())
<section id="launch-categories" class="py-16 bg-gray-50 dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">Shop by Category</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Start exploring our curated launch departments.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                Browse full catalog &rarr;
            </a>
        </div>

        <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="group rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 hover:border-indigo-400 dark:hover:border-indigo-500 hover:shadow-lg transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $category->name }}
                            </h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 shrink-0">
                                {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                            </span>
                        </div>
                        @if($category->description)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $category->description }}</p>
                        @endif
                    </div>
                    <span class="mt-4 inline-flex items-center text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                        Explore department &rarr;
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products Section -->
<section class="py-16 bg-white dark:bg-gray-900 border-t border-gray-200/70 dark:border-gray-800 cv-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Latest Arrivals</h2>
            <p class="mt-3 text-base sm:text-lg text-gray-600 dark:text-gray-400">
                Fresh additions from our marketplace sellers, ready to ship today.
            </p>
        </div>

        @if($featuredProducts->isNotEmpty())
            <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts as $index => $product)
                    <x-product-card :product="$product" :eager="$index < 4" />
                @endforeach
            </div>
        @else
            <div class="text-center py-16 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-400">No products available yet. Check back soon!</p>
            </div>
        @endif

        <div class="mt-12 text-center">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-700 shadow-sm text-base font-semibold rounded-xl text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                View all products
            </a>
        </div>
    </div>
</section>
@endsection
