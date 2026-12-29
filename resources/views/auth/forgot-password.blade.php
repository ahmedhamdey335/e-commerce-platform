@extends('layouts.app')

@section('title', 'Forgot Password - ' . config('app.name'))

@section('content')
<div class="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
        <div class="text-center mb-8">
            <h1 id="forgot-password-heading" class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Forgot password?</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Enter your account email and we will send you a link to choose a new password.
            </p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" aria-labelledby="forgot-password-heading" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Email address <span aria-hidden="true">*</span>
                </label>
                <input id="email" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required autofocus
                       autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="send"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                @error('email')
                    <p id="email-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <x-ui.button type="submit" class="w-full justify-center py-3 rounded-xl">
                Send password reset link
            </x-ui.button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
            Remembered your password?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Back to sign in</a>
        </p>
    </div>
</div>
@endsection
