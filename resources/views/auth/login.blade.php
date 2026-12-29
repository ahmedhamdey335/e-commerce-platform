@extends('layouts.app')

@section('title', 'Log in - ' . config('app.name'))

@section('content')
@php
    $loginType = $loginType ?? 'customer';
    $titleMap = [
        'customer' => 'Welcome back',
        'seller' => 'Seller sign in',
        'admin' => 'Admin sign in',
    ];
    $subtitleMap = [
        'customer' => 'Sign in to manage your cart, saved addresses, and orders.',
        'seller' => 'Access SellerHub to manage listings and customer fulfillment.',
        'admin' => 'Sign in to the Admin Control Room to govern the marketplace.',
    ];
@endphp

<div class="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">{{ $titleMap[$loginType] }}</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $subtitleMap[$loginType] }}</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="login_type" value="{{ $loginType }}">

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email address</label>
                <input id="email" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required autofocus autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('email')
                    <p id="email-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="current-password" enterkeyhint="done"
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                           class="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <button type="button" data-password-toggle aria-controls="password" aria-pressed="false"
                            class="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors">
                        Show
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded">
                    <label for="remember_me" class="text-sm text-gray-700 dark:text-gray-300">Keep me signed in</label>
                </div>
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                    Forgot password?
                </a>
            </div>

            <x-ui.button type="submit" class="w-full justify-center py-3 rounded-xl">Sign in</x-ui.button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Create account</a>
        </p>

        <div class="mt-6 rounded-2xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 p-4 text-sm">
            <p class="font-semibold text-gray-900 dark:text-white mb-2">Switch sign-in portal</p>
            <div class="flex flex-wrap gap-3 text-xs font-semibold">
                <a href="{{ route('login') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Customer</a>
                <span aria-hidden="true" class="text-gray-400">&bull;</span>
                <a href="{{ route('seller.login') }}" class="text-teal-600 dark:text-teal-400 hover:underline">Seller Portal</a>
                <span aria-hidden="true" class="text-gray-400">&bull;</span>
                <a href="{{ route('admin.login') }}" class="text-purple-600 dark:text-purple-400 hover:underline">Admin Control Room</a>
            </div>
        </div>
    </div>
</div>
@endsection
