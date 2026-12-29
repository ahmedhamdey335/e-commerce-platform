@extends('layouts.admin')

@section('header', $product ? 'Edit Product' : 'Create Product')

@section('content')
<div class="max-w-3xl">
    <div class="mb-5">
        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back to Product Catalog</a>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-6 sm:p-8">
        <form action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($product)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Product Name <span aria-hidden="true">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $product?->name) }}" required maxlength="255"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Price (USD) <span aria-hidden="true">*</span></label>
                    <input id="price" type="number" name="price" value="{{ old('price', $product ? number_format($product->price_in_dollars, 2, '.', '') : '') }}" required min="0" step="0.01"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    @error('price') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Stock <span aria-hidden="true">*</span></label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', $product?->stock ?? 10) }}" required min="0" step="1"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    @error('stock') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="user_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Assigned Seller</label>
                    <select id="user_id" name="user_id"
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}" @selected(old('user_id', $product?->user_id ?? auth()->id()) == $seller->id)>
                                {{ $seller->name }} ({{ $seller->role }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">{{ old('description', $product?->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <fieldset>
                <legend class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Categories</legend>
                @php
                    $selectedIds = old('categories', $product ? $product->categories->pluck('id')->all() : []);
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($categories as $category)
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 dark:border-gray-700 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedIds)) class="h-4 w-4 rounded">
                            <span class="text-sm text-gray-800 dark:text-gray-200">{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categories') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </fieldset>

            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Product Image (JPEG, PNG, WebP &mdash; max 2MB)</label>
                @if($product?->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="120" height="90" class="rounded-xl border border-gray-200 dark:border-gray-700 object-cover">
                    </div>
                @endif
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"
                       class="w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900/40 dark:file:text-indigo-300">
                @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                    {{ $product ? 'Save Changes' : 'Create Product' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
