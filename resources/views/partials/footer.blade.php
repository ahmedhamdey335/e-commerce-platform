<footer class="bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2 space-y-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold" aria-hidden="true">C</div>
                    <span class="text-base font-bold text-gray-900 dark:text-white">{{ config('app.name', 'Commerce Marketplace') }}</span>
                </a>
                <p class="text-sm text-gray-600 dark:text-gray-400 max-w-md">
                    A multi-vendor e-commerce platform connecting shoppers with verified independent sellers, backed by real-time inventory protection and transparent order tracking.
                </p>
            </div>
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-white mb-3">Shop</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">Home</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">All Products</a></li>
                    <li><a href="{{ route('products.index', ['in_stock' => 1]) }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">In Stock Now</a></li>
                    <li><a href="{{ route('sitemap') }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">Sitemap</a></li>
                </ul>
            </div>
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-white mb-3">Portals</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">Customer Sign In</a></li>
                    <li><a href="{{ route('seller.login') }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">Seller Portal</a></li>
                    <li><a href="{{ route('admin.login') }}" class="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">Admin Control Room</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-xs text-gray-500 dark:text-gray-400">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Commerce') }}. All rights reserved.</p>
            <p>Free shipping on orders $100+ &bull; Transactional stock protection</p>
        </div>
    </div>
</footer>
