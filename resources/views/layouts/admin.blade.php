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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <title>@yield('header', 'Admin Dashboard') - {{ config('app.name', 'Commerce Marketplace') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" media="print" data-async-stylesheet>
    <noscript><link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap"></noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 min-h-screen flex">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 hidden lg:hidden" aria-hidden="true"></div>

    <!-- Sidebar -->
    <aside id="dashboard-sidebar"
           class="w-64 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 flex flex-col fixed inset-y-0 left-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-200 dark:border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold">A</div>
                <span class="text-lg font-bold tracking-tight text-gray-900 dark:text-white">AdminPanel</span>
            </a>
        </div>

        @php
            $adminActive = request()->routeIs('admin.dashboard');
            $adminProductsActive = request()->routeIs('admin.products.*');
            $adminCategoriesActive = request()->routeIs('admin.categories.*');
            $adminOrdersActive = request()->routeIs('admin.orders.*');
            $adminUsersActive = request()->routeIs('admin.users.*');
            $adminProfileActive = request()->routeIs('account.profile.*');
        @endphp
        <nav aria-label="Admin Navigation" class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('admin.dashboard') }}" @if($adminActive) aria-current="page" @endif
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors {{ $adminActive ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}" @if($adminProductsActive) aria-current="page" @endif
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors {{ $adminProductsActive ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>

            <a href="{{ route('admin.categories.index') }}" @if($adminCategoriesActive) aria-current="page" @endif
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors {{ $adminCategoriesActive ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Categories
            </a>

            <a href="{{ route('admin.orders.index') }}" @if($adminOrdersActive) aria-current="page" @endif
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors {{ $adminOrdersActive ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Orders
            </a>

            <a href="{{ route('admin.users.index') }}" @if($adminUsersActive) aria-current="page" @endif
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors {{ $adminUsersActive ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600' : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Users
            </a>

            <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-800 space-y-1">
                <a href="{{ route('home', ['storefront' => 1]) }}"
                   class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl text-gray-600 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    View Storefront
                </a>
                <a href="{{ route('account.profile.edit') }}" @if($adminProfileActive) aria-current="page" @endif
                   class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors {{ $adminProfileActive ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Account Settings
                </a>
            </div>
        </nav>

        <div class="p-4 border-t border-gray-200 dark:border-gray-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-rose-600 hover:bg-rose-50 dark:text-gray-400 dark:hover:bg-rose-950/40 transition-colors" aria-label="Log out">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen min-w-0">
        <header class="h-16 bg-white/85 dark:bg-gray-900/85 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" data-sidebar-toggle aria-controls="dashboard-sidebar" aria-expanded="false"
                        class="lg:hidden p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                        aria-label="Open navigation menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white truncate">
                    @yield('header', 'Admin Control Room')
                </h1>
            </div>
            <div class="flex items-center gap-2">
                @include('partials.theme-toggle')
            </div>
        </header>

        <main id="main-content" tabindex="-1" class="p-4 sm:p-6 flex-1 focus:outline-none">
            @include('partials.flash-messages')
            @yield('content')
        </main>
    </div>

    @include('partials.confirm-dialog')
</body>
</html>
