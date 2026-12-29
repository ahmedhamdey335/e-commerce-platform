<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            var s = localStorage.getItem('color-scheme');
            if (s === 'light' || s === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = s;
            }
        } catch (e) {}
    </script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('code') @yield('title') - {{ config('app.name', 'Commerce Marketplace') }}</title>
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            :root { color-scheme: light dark; font-family: system-ui, -apple-system, sans-serif; }
            body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1.5rem; background: #f9fafb; color: #111827; }
            @media (prefers-color-scheme: dark) { body { background: #030712; color: #f3f4f6; } }
            .err-card { max-width: 32rem; width: 100%; padding: 2.5rem; border-radius: 1.25rem; border: 1px solid rgba(156,163,175,0.25); text-align: center; }
            .err-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center; margin-top: 1.75rem; }
            .err-btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 600; text-decoration: none; }
            .err-btn-primary { background: #4f46e5; color: #fff; }
            .err-btn-secondary { border: 1px solid rgba(156,163,175,0.4); color: inherit; }
        </style>
    @endif
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <header class="w-full border-b border-gray-200 dark:border-gray-800 bg-white/90 dark:bg-gray-950/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-indigo-500/20" aria-hidden="true">
                    C
                </div>
                <span class="text-base font-bold text-gray-900 dark:text-white">{{ config('app.name', 'Commerce Marketplace') }}</span>
            </a>
            <a href="{{ url('/products') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                Browse Catalog
            </a>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 flex items-center justify-center px-4 py-16 focus:outline-none">
        <div class="err-card max-w-lg w-full bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-xl shadow-gray-200/40 dark:shadow-none p-8 sm:p-10 text-center">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                Error @yield('code')
            </span>

            <h1 class="mt-5 text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                @yield('title')
            </h1>

            <p class="mt-3 text-base text-gray-600 dark:text-gray-400 leading-relaxed">
                @yield('message')
            </p>

            <div class="err-actions mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ url('/') }}"
                   class="err-btn err-btn-primary w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/20 transition-colors">
                    Back to Home
                </a>
                <a href="{{ url('/products') }}"
                   class="err-btn err-btn-secondary w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    Shop Products
                </a>
            </div>
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-800">
        &copy; {{ date('Y') }} {{ config('app.name', 'Commerce Marketplace') }}
    </footer>
</body>
</html>
