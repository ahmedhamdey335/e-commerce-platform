@extends('layouts.app')

@section('title', ($seller ? $seller->name . ' - ' : '') . 'Products - ' . config('app.name'))

@section('content')
@php
    $activeCategory = $filters['category'] ?? null;
    $activeSeller = $filters['seller'] ?? null;
    $activeSearch = $filters['search'] ?? null;
    $activeMinPrice = $filters['min_price'] ?? null;
    $activeMaxPrice = $filters['max_price'] ?? null;
    $activeInStock = !empty($filters['in_stock']);
    $activeSort = $filters['sort'] ?? 'newest';
@endphp
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $seller ? 'Products by ' . $seller->name : 'Shop Catalog' }}</h1>
            <p class="mt-1.5 text-gray-600 dark:text-gray-400">
                {{ $products->total() }} {{ Str::plural('product', $products->total()) }} available
                @if($activeCategory) in <span class="font-medium text-indigo-600 dark:text-indigo-400">{{ $categories->firstWhere('slug', $activeCategory)?->name ?? $activeCategory }}</span> @endif
                @if($activeSearch) matching &ldquo;{{ $activeSearch }}&rdquo; @endif
            </p>
        </div>

        <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-2">
            @foreach(['category', 'seller', 'search', 'min_price', 'max_price', 'in_stock'] as $param)
                @if(!empty($filters[$param]))
                    <input type="hidden" name="{{ $param }}" value="{{ $filters[$param] }}">
                @endif
            @endforeach
            <label for="sort-select" class="text-sm font-medium text-gray-600 dark:text-gray-400 whitespace-nowrap">Sort by</label>
            <select id="sort-select" name="sort"
                    class="rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white px-3 py-2">
                <option value="newest" @selected($activeSort === 'newest')>Newest arrivals</option>
                <option value="price_asc" @selected($activeSort === 'price_asc')>Price: Low to High</option>
                <option value="price_desc" @selected($activeSort === 'price_desc')>Price: High to Low</option>
                <option value="name_asc" @selected($activeSort === 'name_asc')>Name: A to Z</option>
            </select>
            <button type="submit" class="px-3 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors">Apply</button>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar / Filters -->
        <aside class="w-full md:w-64 shrink-0">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-5 sticky top-24 space-y-6">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-gray-900 dark:text-white mb-3">Categories</h2>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('products.index', collect($filters)->except('category')->all()) }}"
                               @if(!$activeCategory) aria-current="page" @endif
                               class="flex items-center justify-between px-3 py-2 text-sm rounded-xl transition-colors {{ !$activeCategory ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 font-semibold' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                                <span>All Categories</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.index', array_merge($filters, ['category' => $category->slug])) }}"
                                   @if($activeCategory === $category->slug) aria-current="page" @endif
                                   class="flex items-center justify-between px-3 py-2 text-sm rounded-xl transition-colors {{ $activeCategory === $category->slug ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 font-semibold' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                                    <span class="truncate">{{ $category->name }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $category->products_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <search>
                    <form action="{{ route('products.index') }}" method="GET" class="space-y-4 pt-5 border-t border-gray-200 dark:border-gray-800">
                        @if($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                        @endif
                        @if($activeSeller)
                            <input type="hidden" name="seller" value="{{ $activeSeller }}">
                        @endif
                        @if(!empty($filters['sort']))
                            <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                        @endif

                        <div>
                            <label for="filter-search" class="block text-sm font-semibold text-gray-900 dark:text-white mb-1.5">Search</label>
                            <input id="filter-search" type="search" name="search" value="{{ $activeSearch }}" placeholder="Keywords..."
                                   class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                        </div>

                        <fieldset class="space-y-2">
                            <legend class="text-sm font-semibold text-gray-900 dark:text-white">Price Range (USD)</legend>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="min_price" class="sr-only">Minimum price</label>
                                    <input id="min_price" type="number" name="min_price" value="{{ $activeMinPrice }}" min="0" step="1" placeholder="Min $"
                                           class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label for="max_price" class="sr-only">Maximum price</label>
                                    <input id="max_price" type="number" name="max_price" value="{{ $activeMaxPrice }}" min="0" step="1" placeholder="Max $"
                                           class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                                </div>
                            </div>
                        </fieldset>

                        <div class="flex items-center gap-2">
                            <input id="in_stock" type="checkbox" name="in_stock" value="1" @checked($activeInStock)
                                   class="h-4 w-4 rounded border-gray-300 dark:border-gray-600">
                            <label for="in_stock" class="text-sm text-gray-700 dark:text-gray-300">In stock only</label>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">Filter</button>
                            @if(!empty($filters))
                                <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Reset</a>
                            @endif
                        </div>
                    </form>
                </search>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="flex-1 min-w-0">
            @if($products->count() > 0)
                <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($products as $index => $product)
                        <x-product-card :product="$product" :eager="$index < 3" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-20 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h2 class="mt-3 text-base font-semibold text-gray-900 dark:text-white">No products found</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Try adjusting your search query or clearing active filters.</p>
                    <div class="mt-6">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                            Clear all filters
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
