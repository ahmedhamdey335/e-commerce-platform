@extends('layouts.admin')

@section('header', 'Product Catalog')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <search class="flex-1">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <label for="admin-prod-search" class="sr-only">Search products</label>
                <input id="admin-prod-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search products..."
                       class="flex-1 min-w-44 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                <label for="admin-cat-filter" class="sr-only">Filter by category</label>
                <select id="admin-cat-filter" name="category" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <label for="admin-seller-filter" class="sr-only">Filter by seller</label>
                <select id="admin-seller-filter" name="seller" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                    <option value="">All Sellers</option>
                    @foreach($sellers as $s)
                        <option value="{{ $s->id }}" @selected(request('seller') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-medium">Filter</button>
            </form>
        </search>

        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors shrink-0">
            + Add Product
        </a>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="table-region" tabindex="0" role="region" aria-label="Marketplace product catalog">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <caption class="sr-only">All marketplace products</caption>
                <thead class="bg-gray-50 dark:bg-gray-800/60">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Product</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Seller</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Categories</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Price</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Stock</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($products as $product)
                        <tr>
                            <th scope="row" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">{{ $product->name }}</th>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $product->seller?->name ?? 'Unassigned' }}</td>
                            <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400">{{ $product->categories->pluck('name')->join(', ') ?: 'Uncategorized' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">{{ $product->formatted_price }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->stock <= 0 ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300') }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                        Edit <span class="sr-only">{{ $product->name }}</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          data-confirm-title="Delete {{ $product->name }}?"
                                          data-confirm-message="This permanently removes the product from the marketplace."
                                          data-confirm-button="Delete Product">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-rose-600 dark:text-rose-400 hover:underline">
                                            Delete <span class="sr-only">{{ $product->name }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        {{ $products->links() }}
    </div>
</div>
@endsection
