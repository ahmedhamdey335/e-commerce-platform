<header class="bg-white/90 dark:bg-gray-950/90 backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center gap-4">
            <div class="flex items-center gap-6 min-w-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-500/20" aria-hidden="true">
                        C
                    </div>
                    <div class="space-y-0.5 text-left">
                        <span class="block text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-500 leading-tight">Commerce</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400 leading-tight">Marketplace</span>
                    </div>
                </a>

                <nav aria-label="Primary" class="hidden md:flex items-center gap-1">
                    <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('products.*') ? 'text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-500/15 underline decoration-2 underline-offset-4' : 'text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-900' }}">
                        Shop
                    </a>

                    @if(isset($layoutCategories) && $layoutCategories->isNotEmpty())
                        <div class="relative" data-dropdown-wrapper>
                            <button type="button"
                                    popovertarget="nav-categories-popover"
                                    popovertargetaction="toggle"
                                    aria-controls="nav-categories-popover"
                                    aria-expanded="false"
                                    data-dropdown-trigger
                                    class="nav-dropdown-trigger flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-900 transition-colors">
                                Categories
                                <svg class="nav-dropdown-chevron w-4 h-4 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div id="nav-categories-popover"
                                 popover="auto"
                                 data-dropdown-popover
                                 data-dropdown-align="start"
                                 class="nav-dropdown-popover w-64 rounded-2xl bg-white dark:bg-gray-900 shadow-2xl border border-gray-200 dark:border-gray-700 p-0">
                                <ul class="py-2">
                                    @foreach($layoutCategories->take(8) as $category)
                                        <li>
                                            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                               class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-700 dark:hover:bg-gray-800 dark:hover:text-indigo-300 transition-colors">
                                                {{ $category->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </nav>

                @php
                    $navCategory = is_scalar(request()->query('category')) ? trim((string) request()->query('category')) : '';
                    $navSearch = is_scalar(request()->query('search')) ? trim((string) request()->query('search')) : '';
                @endphp
                <search class="hidden lg:block">
                    <form action="{{ route('products.index') }}" method="GET" class="flex items-center bg-gray-100 dark:bg-gray-900 rounded-full px-3 py-1 border border-gray-200 dark:border-gray-700">
                        @if($navCategory !== '')
                            <input type="hidden" name="category" value="{{ $navCategory }}">
                        @endif
                        <label for="navbar-search" class="sr-only">Search products</label>
                        <input id="navbar-search" type="search" name="search" value="{{ $navSearch }}"
                               placeholder="Search products..." autocomplete="off" autocorrect="off" spellcheck="false" enterkeyhint="search"
                               class="bg-transparent border-none outline-none text-sm text-gray-900 dark:text-gray-100 placeholder:text-gray-500 dark:placeholder:text-gray-400 px-3 py-1.5 w-60" />
                        <button type="submit" class="text-indigo-600 dark:text-indigo-400 p-1.5 rounded-full hover:bg-indigo-50 dark:hover:bg-indigo-900/40 transition-colors" aria-label="Submit product search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>
                </search>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @include('partials.theme-toggle')

                @if(!auth()->check() || auth()->user()->isCustomer())
                    <a href="{{ route('cart.index') }}" class="relative p-2 rounded-full text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors" aria-label="Shopping cart{{ !empty($cartCount) ? ', ' . $cartCount . ' items' : '' }}">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        @if(!empty($cartCount) && $cartCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-[11px] font-bold leading-none text-white bg-rose-600 rounded-full">{{ $cartCount }}</span>
                        @endif
                    </a>
                @endif

                @auth
                    <div class="relative hidden sm:block" data-dropdown-wrapper>
                        <button type="button"
                                popovertarget="nav-account-popover"
                                popovertargetaction="toggle"
                                aria-controls="nav-account-popover"
                                aria-expanded="false"
                                data-dropdown-trigger
                                class="nav-dropdown-trigger flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <span class="w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-xs font-bold" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                            <svg class="nav-dropdown-chevron w-4 h-4 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div id="nav-account-popover"
                             popover="auto"
                             data-dropdown-popover
                             data-dropdown-align="end"
                             class="nav-dropdown-popover nav-dropdown-popover--end w-56 py-2 bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700">
                            <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800">
                                <p class="text-xs uppercase tracking-wider font-semibold text-indigo-600 dark:text-indigo-400">{{ auth()->user()->role }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Admin Dashboard</a>
                            @elseif(auth()->user()->isSeller())
                                <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Seller Dashboard</a>
                                <a href="{{ route('seller.products.create') }}" class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Add Product</a>
                            @else
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">My Orders</a>
                                <a href="{{ route('account.addresses.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Saved Addresses</a>
                            @endif
                            <a href="{{ route('account.profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Account Settings</a>
                            <div class="border-t border-gray-100 dark:border-gray-800 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors">Log out</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-600 text-white text-sm font-semibold shadow-sm hover:bg-indigo-700 transition-colors">Sign up</a>
                    </div>
                @endauth

                <!-- Mobile menu toggle -->
                <button type="button" data-mobile-menu-toggle aria-controls="mobile-nav-panel" aria-expanded="false"
                        class="md:hidden p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                        aria-label="Toggle navigation menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div id="mobile-nav-panel" hidden class="md:hidden border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 px-4 py-4 space-y-4">
        <search>
            <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
                <label for="mobile-search" class="sr-only">Search products</label>
                <input id="mobile-search" type="search" name="search" value="{{ $navSearch }}" placeholder="Search products..."
                       class="flex-1 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-900 dark:text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium">Search</button>
            </form>
        </search>

        <nav aria-label="Mobile Navigation" class="space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">Home</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800">Shop All Products</a>
            @if(isset($layoutCategories) && $layoutCategories->isNotEmpty())
                <div class="pt-2">
                    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Categories</p>
                    <div class="mt-1 grid grid-cols-2 gap-1">
                        @foreach($layoutCategories->take(6) as $category)
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="px-3 py-2 rounded-lg text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 truncate">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </nav>

        <div class="pt-3 border-t border-gray-200 dark:border-gray-800 flex flex-col gap-2">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-indigo-600 dark:text-indigo-400">Admin Dashboard</a>
                @elseif(auth()->user()->isSeller())
                    <a href="{{ route('seller.dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-teal-600 dark:text-teal-400">Seller Dashboard</a>
                @else
                    <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200">My Orders</a>
                    <a href="{{ route('account.addresses.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200">Saved Addresses</a>
                @endif
                <a href="{{ route('account.profile.edit') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200">Account Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-rose-600 dark:text-rose-400">Log out</button>
                </form>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-200">Log in</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold">Sign up</a>
                </div>
            @endauth
        </div>
    </div>
</header>
