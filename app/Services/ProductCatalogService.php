<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class ProductCatalogService
{
    /**
     * Query filtered, sortable, paginated storefront products alongside cached categories.
     *
     * @return array{
     *     products: LengthAwarePaginator,
     *     categories: Collection<int, Category>,
     *     seller: User|null,
     *     filters: array<string, string|bool|null>
     * }
     */
    public function paginateForStorefront(Request $request, int $perPage = 12): array
    {
        $query = Product::with('categories');

        $seller = null;
        $rawSeller = $request->input('seller');
        $sellerId = null;
        if (is_scalar($rawSeller) && ctype_digit((string) $rawSeller)) {
            $sellerId = (int) $rawSeller;
            $seller = User::whereIn('role', ['seller', 'admin'])->find($sellerId);
            $query->where('user_id', $sellerId);
        }

        $rawCategory = $request->input('category');
        $categorySlug = is_scalar($rawCategory) ? trim((string) $rawCategory) : '';
        if ($categorySlug !== '') {
            $query->whereHas('categories', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $rawSearch = $request->input('search');
        $search = is_scalar($rawSearch) ? trim((string) $rawSearch) : '';
        if ($search !== '') {
            $searchTerm = '%'.$search.'%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                    ->orWhere('description', 'like', $searchTerm);
            });
        }

        $rawMinPrice = $request->input('min_price');
        $minPrice = (is_scalar($rawMinPrice) && is_numeric($rawMinPrice)) ? (string) $rawMinPrice : '';
        if ($minPrice !== '') {
            $query->where('price', '>=', (int) round((float) $minPrice * 100));
        }

        $rawMaxPrice = $request->input('max_price');
        $maxPrice = (is_scalar($rawMaxPrice) && is_numeric($rawMaxPrice)) ? (string) $rawMaxPrice : '';
        if ($maxPrice !== '') {
            $query->where('price', '<=', (int) round((float) $maxPrice * 100));
        }

        $rawInStock = $request->input('in_stock');
        $inStock = is_scalar($rawInStock) && filter_var($rawInStock, FILTER_VALIDATE_BOOLEAN);
        if ($inStock) {
            $query->where('stock', '>', 0);
        }

        $rawSort = $request->input('sort', 'newest');
        $sort = is_scalar($rawSort) ? (string) $rawSort : 'newest';
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->orderByDesc('created_at'),
        };

        $products = $query->paginate($perPage)->withQueryString();
        $categories = CatalogCache::remember(CatalogCache::CATALOG_CATEGORIES, 300, function () {
            return Category::withCount('products')->orderBy('name')->get();
        });

        return [
            'products' => $products,
            'categories' => $categories,
            'seller' => $seller,
            'filters' => [
                'search' => $search,
                'category' => $categorySlug,
                'seller' => $sellerId !== null ? (string) $sellerId : '',
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'in_stock' => $inStock,
                'sort' => in_array($sort, ['newest', 'price_asc', 'price_desc', 'name_asc'], true) ? $sort : 'newest',
            ],
        ];
    }

    /**
     * Load in-stock related products sharing categories with the given product.
     *
     * @return Collection<int, Product>
     */
    public function getRelatedProducts(Product $product, int $limit = 4): Collection
    {
        $categoryIds = $product->categories->pluck('id');

        if ($categoryIds->isEmpty()) {
            return new Collection;
        }

        return Product::with('categories')
            ->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            })
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->take($limit)
            ->get();
    }
}
