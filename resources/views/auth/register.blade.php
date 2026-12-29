@extends('layouts.app')

@section('title', 'Sign up - ' . config('app.name'))

@section('content')
<div class="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
        <div class="text-center mb-7">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Create an account</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">Join as a shopper or open your seller storefront.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <fieldset>
                <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account type</legend>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative flex flex-col cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 p-3.5 text-center">
                        <input type="radio" name="role" value="customer" class="sr-only peer" @checked(old('role', request('role', 'customer')) !== 'seller')>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">Customer</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Shop &amp; track orders</span>
                        <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-indigo-600 dark:peer-checked:border-indigo-400" aria-hidden="true"></span>
                    </label>
                    <label class="relative flex flex-col cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 p-3.5 text-center">
                        <input type="radio" name="role" value="seller" class="sr-only peer" @checked(old('role', request('role')) === 'seller')>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">Seller</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">List &amp; sell products</span>
                        <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-teal-600 dark:peer-checked:border-teal-400" aria-hidden="true"></span>
                    </label>
                </div>
            </fieldset>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name / Store Name</label>
                <input id="name" type="text" name="name" value="{{ is_string(old('name')) ? old('name') : '' }}" required autofocus autocomplete="name" enterkeyhint="next"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('name') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                <input id="email" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('email') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone Number (Optional)</label>
                <input id="phone" type="tel" name="phone" value="{{ is_string(old('phone')) ? old('phone') : '' }}" autocomplete="tel" enterkeyhint="next"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('phone') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                <p id="password-hint" class="text-xs text-gray-500 dark:text-gray-400 mb-1">Use at least 8 characters.</p>
                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" aria-describedby="password-hint" enterkeyhint="next"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('password') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" enterkeyhint="done"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
            </div>

            <x-ui.button type="submit" class="w-full justify-center py-3 rounded-xl mt-2">Create Account</x-ui.button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Sign in</a>
        </p>
    </div>
</div>
@endsection
