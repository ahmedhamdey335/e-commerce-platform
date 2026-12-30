<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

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

        $appName = config('app.name', 'Commerce Marketplace');

        return Inertia::render('Home', [
            'featuredProducts' => $featuredProducts->map(fn (Product $p): array => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'description' => $p->description,
                'price' => $p->price,
                'price_dollars' => $p->price_in_dollars,
                'formatted_price' => $p->formatted_price,
                'stock' => $p->stock,
                'image' => $p->image,
                'image_url' => $p->image ? '/storage/'.ltrim($p->image, '/') : null,
                'categories' => $p->categories->map(fn (Category $c): array => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                ])->values()->all(),
            ])->values()->all(),
            'categories' => $categories->map(fn (Category $c): array => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'products_count' => (int) ($c->products_count ?? 0),
            ])->values()->all(),
            'seo' => [
                'title' => "Welcome to {$appName}",
                'description' => 'Shop curated products from verified sellers with fast checkout and real-time order tracking.',
                'type' => 'website',
            ],
        ]);
    }
}
