@extends('layouts.app')

@section('title', 'Saved Addresses - ' . config('app.name'))

@section('content')
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Saved Addresses</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your shipping addresses for faster checkout.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Add New Address -->
        <section class="lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
            <h2 id="add-address-heading" class="text-lg font-bold text-gray-900 dark:text-white mb-5">Add Shipping Address</h2>
            <form action="{{ route('account.addresses.store') }}" method="POST" aria-labelledby="add-address-heading" class="space-y-4">
                @csrf
                <div>
                    <label for="addr-title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Label <span aria-hidden="true">*</span></label>
                    <input id="addr-title" type="text" name="title" value="{{ old('title') }}" required placeholder="Home, Office, etc."
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
                <div>
                    <label for="addr-street" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Street Address <span aria-hidden="true">*</span></label>
                    <input id="addr-street" type="text" name="address" value="{{ old('address') }}" required autocomplete="shipping street-address"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="addr-city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">City <span aria-hidden="true">*</span></label>
                        <input id="addr-city" type="text" name="city" value="{{ old('city') }}" required autocomplete="shipping address-level2"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="addr-postal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Postal Code</label>
                        <input id="addr-postal" type="text" name="postal_code" value="{{ old('postal_code') }}" autocomplete="shipping postal-code"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    </div>
                </div>
                <div>
                    <label for="addr-country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country <span aria-hidden="true">*</span></label>
                    <input id="addr-country" type="text" name="country" value="{{ old('country', 'US') }}" required autocomplete="shipping country-name"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                    Save Address
                </button>
            </form>
        </section>

        <!-- Saved Address List -->
        <section class="lg:col-span-7 space-y-4">
            @forelse($addresses as $address)
                <article class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                {{ $address->title }}
                            </span>
                            <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">{{ $address->address }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $address->city }}{{ $address->postal_code ? ', ' . $address->postal_code : '' }} &bull; {{ $address->country }}
                            </p>
                        </div>

                        <form action="{{ route('account.addresses.destroy', $address) }}" method="POST"
                              data-confirm-title="Delete address?"
                              data-confirm-message="Remove '{{ $address->title }}' from your saved shipping addresses?"
                              data-confirm-button="Delete Address">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-300 dark:border-rose-800 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors">
                                Delete
                            </button>
                        </form>
                    </div>

                    <details class="border-t border-gray-100 dark:border-gray-800 pt-3">
                        <summary class="cursor-pointer text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline select-none">
                            Edit address
                        </summary>
                        <form action="{{ route('account.addresses.update', $address) }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            @method('PUT')
                            <div>
                                <label for="edit-title-{{ $address->id }}" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Label <span aria-hidden="true">*</span></label>
                                <input id="edit-title-{{ $address->id }}" type="text" name="title" value="{{ $address->title }}" required
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label for="edit-street-{{ $address->id }}" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Street Address <span aria-hidden="true">*</span></label>
                                <input id="edit-street-{{ $address->id }}" type="text" name="address" value="{{ $address->address }}" required autocomplete="shipping street-address"
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label for="edit-city-{{ $address->id }}" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">City <span aria-hidden="true">*</span></label>
                                    <input id="edit-city-{{ $address->id }}" type="text" name="city" value="{{ $address->city }}" required autocomplete="shipping address-level2"
                                           class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label for="edit-postal-{{ $address->id }}" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Postal Code</label>
                                    <input id="edit-postal-{{ $address->id }}" type="text" name="postal_code" value="{{ $address->postal_code }}" autocomplete="shipping postal-code"
                                           class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label for="edit-country-{{ $address->id }}" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Country <span aria-hidden="true">*</span></label>
                                    <input id="edit-country-{{ $address->id }}" type="text" name="country" value="{{ $address->country }}" required autocomplete="shipping country-name"
                                           class="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </details>
                </article>
            @empty
                <div class="text-center py-16 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">No saved addresses yet</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Add a shipping address using the form to speed up checkout.</p>
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection
