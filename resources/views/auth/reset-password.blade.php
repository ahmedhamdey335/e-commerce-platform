@extends('layouts.app')

@section('title', 'Reset Password - ' . config('app.name'))

@section('content')
<div class="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
        <div class="text-center mb-8">
            <h1 id="reset-password-heading" class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Choose a new password</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Enter your email and a new password to complete your reset.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" aria-labelledby="reset-password-heading" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Email address <span aria-hidden="true">*</span>
                </label>
                <input id="email" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : $email }}" required autofocus
                       autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('email')
                    <p id="email-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    New password <span aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <input id="password" type="password" name="password" required minlength="8"
                           autocomplete="new-password" enterkeyhint="next"
                           aria-describedby="password-help @error('password') password-error @enderror"
                           @error('password') aria-invalid="true" @enderror
                           class="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <button type="button" data-password-toggle aria-controls="password" aria-pressed="false"
                            class="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors">
                        Show
                    </button>
                </div>
                <p id="password-help" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Must be at least 8 characters.</p>
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Confirm new password <span aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                           autocomplete="new-password" enterkeyhint="done"
                           class="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <button type="button" data-password-toggle aria-controls="password_confirmation" aria-pressed="false"
                            class="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors">
                        Show
                    </button>
                </div>
            </div>

            <x-ui.button type="submit" class="w-full justify-center py-3 rounded-xl">
                Reset password
            </x-ui.button>
        </form>
    </div>
</div>
@endsection
