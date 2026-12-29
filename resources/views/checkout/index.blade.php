@extends('layouts.app')

@section('title', 'Checkout - ' . config('app.name'))

@section('content')
<div class="bg-gray-50 dark:bg-gray-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Checkout</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Confirm your shipping address and review your order total.</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="lg:grid lg:grid-cols-12 lg:gap-x-10 lg:items-start">
            @csrf

            <!-- Shipping & Payment -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-800 rounded-2xl p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Shipping Address</h2>
                        <a href="{{ route('account.addresses.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Manage saved addresses</a>
                    </div>

                    @php
                        $usingNewAddress = $addresses->isEmpty()
                            || (old('_token') !== null && !old('address_id'));
                    @endphp
                    @if($addresses->count() > 0)
                        <fieldset class="mb-6">
                            <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Choose a saved address</legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach($addresses as $index => $address)
                                    <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800/60 p-4 shadow-xs">
                                        <input type="radio" name="address_id" value="{{ $address->id }}" class="sr-only peer" @checked(!$usingNewAddress && old('address_id', $index === 0 ? $address->id : null) == $address->id)>
                                        <span class="flex flex-col flex-1">
                                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $address->title }}</span>
                                            <span class="mt-1 text-xs text-gray-600 dark:text-gray-400">{{ $address->address }}, {{ $address->city }}<br>{{ $address->postal_code ? $address->postal_code . ', ' : '' }}{{ $address->country }}</span>
                                        </span>
                                        <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-indigo-600 dark:peer-checked:border-indigo-400" aria-hidden="true"></span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-4 flex items-center gap-2">
                                <input type="radio" name="address_id" value="" id="new_address_radio" class="h-4 w-4" @checked($usingNewAddress)>
                                <label for="new_address_radio" class="text-sm font-medium text-gray-700 dark:text-gray-300">Ship to a new address</label>
                            </div>
                        </fieldset>
                    @endif

                    <div id="new_address_form" class="{{ !$usingNewAddress ? 'hidden' : '' }} space-y-4">
                        <div>
                            <label for="address_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address Label (Optional)</label>
                            <input type="text" id="address_title" name="address_title" value="{{ old('address_title') }}" placeholder="e.g., Home, Work"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label for="new_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Street Address</label>
                            <input type="text" id="new_address" name="new_address" value="{{ old('new_address') }}" autocomplete="shipping street-address" enterkeyhint="next"
                                   @if($addresses->isEmpty()) required @endif
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">City</label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" autocomplete="shipping address-level2" enterkeyhint="next"
                                       @if($addresses->isEmpty()) required @endif
                                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Postal / ZIP Code (Optional)</label>
                                <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" autocomplete="shipping postal-code" enterkeyhint="next"
                                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            </div>
                        </div>

                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                            <input type="text" id="country" name="country" value="{{ old('country', 'US') }}" autocomplete="shipping country-name" enterkeyhint="done"
                                   @if($addresses->isEmpty()) required @endif
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <input id="save_address" type="checkbox" name="save_address" value="1" @checked(old('save_address', true)) class="h-4 w-4 rounded">
                            <label for="save_address" class="text-sm text-gray-700 dark:text-gray-300">Save this address to my address book</label>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-800 rounded-2xl p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Payment Method</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Pay securely upon delivery.</p>
                    <div class="flex items-center justify-between p-4 rounded-xl border-2 border-indigo-600 dark:border-indigo-400 bg-indigo-50/60 dark:bg-indigo-950/30">
                        <div class="flex items-center gap-3">
                            <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span class="text-sm font-semibold text-indigo-950 dark:text-indigo-200">Cash on Delivery (COD)</span>
                        </div>
                        <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300">Selected</span>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="mt-8 lg:mt-0 lg:col-span-5">
                <div class="bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-800 rounded-2xl p-6 sm:p-8 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white pb-4 border-b border-gray-200 dark:border-gray-800">Order Summary</h2>

                    <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-800 my-4">
                        @foreach($cartItems as $item)
                            <li class="flex items-center justify-between gap-4 py-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium text-gray-900 dark:text-white truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Qty {{ $item->quantity }} &times; {{ $item->product->formatted_price }}</p>
                                </div>
                                <p class="font-semibold text-gray-900 dark:text-white shrink-0">
                                    ${{ number_format(($item->product->price * $item->quantity) / 100, 2) }}
                                </p>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="space-y-3 text-sm text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-gray-800 pt-4 mb-6">
                        <div class="flex justify-between">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">${{ number_format($totals['subtotal'], 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Shipping</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $totals['shipping'] == 0 ? 'Free' : '$' . number_format($totals['shipping'], 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Estimated Tax (10%)</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">${{ number_format($totals['tax'], 2) }}</dd>
                        </div>
                        <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-800 pt-4 text-base font-bold">
                            <dt class="text-gray-900 dark:text-white">Total</dt>
                            <dd class="text-xl text-indigo-600 dark:text-indigo-400">${{ number_format($totals['total'], 2) }}</dd>
                        </div>
                    </dl>

                    <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/25 transition-colors">
                        Place Order &mdash; ${{ number_format($totals['total'], 2) }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('input[name="address_id"]');
        const newAddressForm = document.getElementById('new_address_form');
        if (!newAddressForm || radios.length === 0) return;

        const requiredFields = ['new_address', 'city', 'country']
            .map(id => document.getElementById(id))
            .filter(Boolean);

        const sync = () => {
            const selected = document.querySelector('input[name="address_id"]:checked');
            const useNew = !selected || selected.value === '';
            newAddressForm.classList.toggle('hidden', !useNew);
            requiredFields.forEach(field => field.required = useNew);
        };

        radios.forEach(radio => radio.addEventListener('change', sync));
        sync();
    });
</script>
@endsection
