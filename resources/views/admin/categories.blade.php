@extends('layouts.admin')

@section('header', 'Categories')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <!-- Create Category Form -->
    <section class="xl:col-span-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
        <h2 id="create-cat-heading" class="text-base font-bold text-gray-900 dark:text-white mb-4">Add Category</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" aria-labelledby="create-cat-heading" class="space-y-4">
            @csrf
            <div>
                <label for="cat-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category Name <span aria-hidden="true">*</span></label>
                <input id="cat-name" type="text" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="e.g. Smart Home"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cat-desc" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea id="cat-desc" name="description" rows="3" placeholder="Brief storefront description..."
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                Create Category
            </button>
        </form>
    </section>

    <!-- Category Table -->
    <section class="xl:col-span-8 space-y-4">
        <search class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 shadow-sm">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="flex gap-2">
                <label for="cat-search" class="sr-only">Search categories</label>
                <input id="cat-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search categories..."
                       class="flex-1 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-medium">Search</button>
            </form>
        </search>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="table-region" tabindex="0" role="region" aria-label="Categories list">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <caption class="sr-only">Marketplace categories</caption>
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Category</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Slug</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Products</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($categories as $category)
                            <tr>
                                <th scope="row" class="px-6 py-4 text-left">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $category->name }}</p>
                                    @if($category->description)
                                        <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-1 max-w-xs">{{ $category->description }}</p>
                                    @endif
                                </th>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-gray-500 dark:text-gray-400">{{ $category->slug }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $category->products_count }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                            Edit <span class="sr-only">{{ $category->name }}</span>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                              data-confirm-title="Delete {{ $category->name }}?"
                                              data-confirm-message="Deleting this category will detach it from {{ $category->products_count }} product(s)."
                                              data-confirm-button="Delete Category">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-rose-600 dark:text-rose-400 hover:underline">
                                                Delete <span class="sr-only">{{ $category->name }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end">
            {{ $categories->links() }}
        </div>
    </section>
</div>
@endsection
