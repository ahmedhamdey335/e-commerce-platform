@extends('layouts.app')

@section('title', $product->name . ' - ' . config('app.name'))
@section('meta_description', Str::limit(strip_tags($product->description ?? $product->name), 155))
@section('og_type', 'product')
@if($product->image)
    @section('og_image', asset('storage/'.$product->image))
@endif

@push('structured_data')
@php
    $productJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => Str::limit(strip_tags($product->description ?? $product->name), 300),
        'sku' => 'PROD-' . $product->id,
        'image' => $product->image ? [asset('storage/' . $product->image)] : null,
        'category' => $product->categories->first()?->name,
        'brand' => [
            '@type' => 'Brand',
            'name' => $product->seller->name ?? config('app.name', 'Commerce Marketplace'),
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', ['id' => $product->id]),
            'priceCurrency' => 'USD',
            'price' => number_format($product->price / 100, 2, '.', ''),
            'availability' => $product->stock > 0
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ],
    ], static fn ($value) => $value !== null);
@endphp
<script type="application/ld+json">{!! json_encode($productJsonLd, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
<div class="bg-white dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-600 dark:text-gray-400 mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Home</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('products.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Products</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-gray-900 dark:text-gray-100 font-medium truncate" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
            <!-- Product Image (LCP Candidate) -->
            <div class="lg:max-w-lg lg:self-start">
                <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex items-center justify-center">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             alt="{{ $product->name }}"
                             width="800"
                             height="600"
                             fetchpriority="high"
                             decoding="async"
                             class="w-full h-full object-center object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center text-gray-400 p-10 text-center">
                            <svg class="w-24 h-24 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span class="mt-3 text-sm font-medium">{{ $product->categories->first()?->name ?? 'Marketplace Product' }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Details -->
            <div class="mt-8 lg:mt-0">
                <a href="{{ route('products.index', request()->only('category', 'search')) }}"
                   class="inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline mb-4">
                    &larr; Back to catalog
                </a>

                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ $product->name }}</h1>

                <div class="mt-4 flex items-center justify-between flex-wrap gap-3">
                    <p class="text-3xl text-indigo-600 dark:text-indigo-400 font-extrabold">{{ $product->formatted_price }}</p>

                    @if($product->stock > 0)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                            <span class="w-2 h-2 mr-2 bg-emerald-500 rounded-full" aria-hidden="true"></span>
                            In Stock ({{ $product->stock }} available)
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300">
                            <span class="w-2 h-2 mr-2 bg-rose-500 rounded-full" aria-hidden="true"></span>
                            Out of Stock
                        </span>
                    @endif
                </div>

                @if($product->categories->isNotEmpty())
                    <div class="mt-6 border-t border-gray-200 dark:border-gray-800 pt-5">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Categories</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->categories as $category)
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                   class="inline-flex items-center px-3 py-1 rounded-full border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-800 transition-colors">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-6 border-t border-gray-200 dark:border-gray-800 pt-5">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-2">Description</h2>
                    <div class="text-sm leading-relaxed text-gray-600 dark:text-gray-300 space-y-2">
                        {!! nl2br(e($product->description ?? 'No description provided.')) !!}
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-200 dark:border-gray-800 pt-5">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Sold by</h2>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-teal-100 dark:bg-teal-900/40 flex items-center justify-center text-teal-700 dark:text-teal-300 font-bold" aria-hidden="true">
                                {{ strtoupper(substr($product->seller->name ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $product->seller->name ?? 'Verified Marketplace Seller' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Verified Seller</p>
                            </div>
                        </div>
                        @if($product->seller)
                            <a href="{{ route('products.index', ['seller' => $product->seller->id]) }}"
                               class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                View seller store &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <div class="mt-8">
                    @if(!auth()->check() || auth()->user()->isCustomer())
                        <form action="{{ route('cart.store') }}" method="POST" class="flex gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="w-24">
                                <label for="quantity" class="sr-only">Quantity</label>
                                <select id="quantity" name="quantity"
                                        class="w-full h-12 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-3"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                    @for($i = 1; $i <= min(10, max(1, $product->stock)); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <button type="submit"
                                    class="flex-1 bg-indigo-600 rounded-xl py-3 px-8 text-base font-semibold text-white hover:bg-indigo-700 shadow-lg shadow-indigo-500/25 transition-colors disabled:bg-gray-400 disabled:shadow-none disabled:cursor-not-allowed"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                {{ $product->stock > 0 ? 'Add to Cart' : 'Currently Out of Stock' }}
                            </button>
                        </form>
                    @else
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/60 p-4 text-sm text-gray-600 dark:text-gray-300">
                            You are signed in as a <strong class="capitalize">{{ auth()->user()->role }}</strong>. Sign in with a customer account to place orders.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($relatedProducts->isNotEmpty())
<section class="bg-gray-50 dark:bg-gray-950 py-14 border-t border-gray-200 dark:border-gray-800 cv-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-8">You may also like</h2>
        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($relatedProducts as $related)
                <x-product-card :product="$related" />
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
