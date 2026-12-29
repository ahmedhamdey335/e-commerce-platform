<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the storefront home page (or redirect sellers/admins to their control room unless browsing storefront).
     */
    public function index(Request $request)
    {
        if (Auth::check() && ! $request->boolean('storefront')) {
            $user = Auth::user();
            if ($user->isSeller()) {
                return redirect()->route('seller.dashboard');
            }
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
        }

        $featuredProducts = CatalogCache::remember(CatalogCache::HOME_FEATURED_PRODUCTS, 300, function () {
            return Product::with('categories')
                ->where('stock', '>', 0)
                ->orderByDesc('created_at')
                ->take(8)
                ->get();
        });

        $categories = CatalogCache::remember(CatalogCache::HOME_CATEGORIES, 300, function () {
            return Category::withCount('products')
                ->orderByDesc('products_count')
                ->orderBy('name')
                ->take(6)
                ->get();
        });

        return view('welcome', compact('featuredProducts', 'categories'));
    }
}
