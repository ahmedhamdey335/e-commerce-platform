@extends('layouts.seller')

@section('header', 'My Products')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <search class="flex-1">
            <form action="{{ route('seller.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <label for="seller-prod-search" class="sr-only">Search your products</label>
                <input id="seller-prod-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search your catalog..."
                       class="flex-1 min-w-48 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                <label for="seller-stock-filter" class="sr-only">Filter by stock</label>
                <select id="seller-stock-filter" name="stock" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                    <option value="">All Stock</option>
                    <option value="in" @selected(request('stock') === 'in')>In Stock</option>
                    <option value="low" @selected(request('stock') === 'low')>Low Stock (&le;5)</option>
                    <option value="out" @selected(request('stock') === 'out')>Out of Stock</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-medium hover:bg-gray-800 transition-colors">Filter</button>
            </form>
        </search>

        <a href="{{ route('seller.products.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Product
        </a>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        @if($products->count() > 0)
            <div class="table-region" tabindex="0" role="region" aria-label="Your products table">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <caption class="sr-only">Products managed by {{ auth()->user()->name }}</caption>
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Product</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Price</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Stock</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Categories</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($products as $product)
                            <tr>
                                <th scope="row" class="px-6 py-4 text-left">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-800 overflow-hidden shrink-0 flex items-center justify-center">
                                            @if($product->image)
                                                <img src="{{ asset('storage/'.$product->image) }}" alt="" width="40" height="40" loading="lazy" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xs font-bold text-gray-400">{{ strtoupper(substr($product->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('products.show', $product->id) }}" class="text-sm font-semibold text-gray-900 dark:text-white hover:text-teal-600 dark:hover:text-teal-400 truncate block max-w-xs">{{ $product->name }}</a>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Added {{ $product->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </th>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">{{ $product->formatted_price }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->stock <= 0 ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($product->categories as $category)
                                            <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-800 px-2 py-0.5 text-xs font-medium text-gray-700 dark:text-gray-300">{{ $category->name }}</span>
                                        @empty
                                            <span class="text-xs text-gray-400">Uncategorized</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('seller.products.edit', $product) }}" class="font-semibold text-teal-600 hover:text-teal-700 dark:text-teal-400">
                                            Edit <span class="sr-only">{{ $product->name }}</span>
                                        </a>
                                        <form action="{{ route('seller.products.destroy', $product) }}" method="POST"
                                              data-confirm-title="Delete {{ $product->name }}?"
                                              data-confirm-message="This permanently removes the listing from the marketplace."
                                              data-confirm-button="Delete Product">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-rose-600 hover:text-rose-700 dark:text-rose-400">
                                                Delete <span class="sr-only">{{ $product->name }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                {{ $products->links() }}
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <p class="text-base font-semibold text-gray-900 dark:text-white">No products found</p>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create your first product listing to start selling.</p>
                <a href="{{ route('seller.products.create') }}" class="mt-5 inline-flex items-center px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition-colors">
                    Create Product
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
