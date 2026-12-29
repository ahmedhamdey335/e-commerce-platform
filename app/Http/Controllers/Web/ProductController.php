<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\CatalogCache;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a filtered, sortable, paginated listing of products.
     */
    public function index(Request $request)
    {
        $scalar = static fn (string $key): ?string => is_scalar($val = $request->query($key))
            ? trim((string) $val)
            : null;

        $sellerParam = $scalar('seller');
        $categoryParam = $scalar('category');
        $searchParam = $scalar('search');
        $minPriceParam = $scalar('min_price');
        $maxPriceParam = $scalar('max_price');
        $sortParam = $scalar('sort') ?: 'newest';
        $inStock = is_scalar($request->query('in_stock')) && $request->boolean('in_stock');

        $query = Product::with('categories');

        $seller = null;
        if ($sellerParam !== null && $sellerParam !== '' && ctype_digit($sellerParam)) {
            $sellerId = (int) $sellerParam;
            $seller = User::whereIn('role', ['seller', 'admin'])->find($sellerId);
            $query->where('user_id', $sellerId);
        }

        if ($categoryParam !== null && $categoryParam !== '') {
            $query->whereHas('categories', function ($q) use ($categoryParam) {
                $q->where('slug', $categoryParam);
            });
        }

        if ($searchParam !== null && $searchParam !== '') {
            $searchTerm = '%'.$searchParam.'%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                    ->orWhere('description', 'like', $searchTerm);
            });
        }

        if ($minPriceParam !== null && is_numeric($minPriceParam)) {
            $query->where('price', '>=', (int) round((float) $minPriceParam * 100));
        }

        if ($maxPriceParam !== null && is_numeric($maxPriceParam)) {
            $query->where('price', '<=', (int) round((float) $maxPriceParam * 100));
        }

        if ($inStock) {
            $query->where('stock', '>', 0);
        }

        match ($sortParam) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->orderByDesc('created_at'),
        };

        $filters = array_filter([
            'category' => $categoryParam !== '' ? $categoryParam : null,
            'seller' => ($sellerParam !== null && ctype_digit($sellerParam)) ? $sellerParam : null,
            'search' => $searchParam !== '' ? $searchParam : null,
            'min_price' => ($minPriceParam !== null && is_numeric($minPriceParam)) ? $minPriceParam : null,
            'max_price' => ($maxPriceParam !== null && is_numeric($maxPriceParam)) ? $maxPriceParam : null,
            'in_stock' => $inStock ? '1' : null,
            'sort' => in_array($sortParam, ['price_asc', 'price_desc', 'name_asc'], true) ? $sortParam : null,
        ], static fn ($value) => $value !== null);

        $products = $query->paginate(12)->appends($filters);
        $categories = CatalogCache::remember(CatalogCache::CATALOG_CATEGORIES, 300, function () {
            return Category::withCount('products')->orderBy('name')->get();
        });

        return view('products.index', compact('products', 'categories', 'seller', 'filters'));
    }

    /**
     * Display the specified product with eager-loaded related items.
     */
    public function show($id)
    {
        $product = Product::with(['categories', 'seller'])->findOrFail($id);

        $categoryIds = $product->categories->pluck('id');
        $relatedProducts = $categoryIds->isNotEmpty()
            ? Product::with('categories')
                ->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                })
                ->where('id', '!=', $product->id)
                ->where('stock', '>', 0)
                ->take(4)
                ->get()
            : collect();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
