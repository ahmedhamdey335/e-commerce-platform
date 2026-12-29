<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Policies\AddressPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Services\CatalogCache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Address::class, AddressPolicy::class);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        View::composer('layouts.app', function ($view) {
            $layoutCategories = CatalogCache::remember(CatalogCache::LAYOUT_CATEGORIES, 300, function () {
                return Category::orderBy('name')->get(['id', 'name', 'slug']);
            });

            $user = Auth::user();
            $cartCount = ($user && $user->isCustomer())
                ? (int) CartItem::where('user_id', $user->id)->sum('quantity')
                : 0;

            $view->with(compact('layoutCategories', 'cartCount'));
        });
    }
}
