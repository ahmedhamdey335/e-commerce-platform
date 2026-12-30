<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductCatalogService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display a filtered, sortable, paginated listing of products.
     */
    public function index(Request $request, ProductCatalogService $catalogService)
    {
        $data = $catalogService->paginateForStorefront($request);

        $products = $data['products']->through(fn (Product $p): array => self::serializeProduct($p));

        return Inertia::render('Products/Index', [
            'products' => $products,
            'categories' => $data['categories']->map(fn (Category $c): array => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'products_count' => (int) ($c->products_count ?? 0),
            ])->values()->all(),
            'seller' => $data['seller'] ? [
                'id' => $data['seller']->id,
                'name' => $data['seller']->name,
            ] : null,
            'filters' => $data['filters'],
            'seo' => [
                'title' => $data['seller']
                    ? "Products by {$data['seller']->name}"
                    : 'Shop Catalog',
                'description' => 'Browse our curated multi-vendor catalog with real-time stock tracking.',
                'type' => 'website',
            ],
        ]);
    }

    /**
     * Display the specified product with eager-loaded related items and Product JSON-LD SEO metadata.
     */
    public function show($id, ProductCatalogService $catalogService)
    {
        $product = Product::with(['categories', 'seller'])->findOrFail($id);
        $relatedProducts = $catalogService->getRelatedProducts($product);
        $imageUrl = $product->image ? url('/storage/'.ltrim($product->image, '/')) : null;

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => Str::limit(strip_tags($product->description ?? $product->name), 300),
            'sku' => $product->slug,
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'price' => number_format($product->price / 100, 2, '.', ''),
                'availability' => $product->stock > 0
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'url' => url()->current(),
            ],
        ];
        if ($imageUrl) {
            $jsonLd['image'] = [$imageUrl];
        }

        return Inertia::render('Products/Show', [
            'product' => [
                ...self::serializeProduct($product),
                'seller' => $product->seller ? [
                    'id' => $product->seller->id,
                    'name' => $product->seller->name,
                    'email' => $product->seller->email,
                    'role' => $product->seller->role,
                ] : null,
            ],
            'relatedProducts' => $relatedProducts->map(fn (Product $p): array => self::serializeProduct($p))->values()->all(),
            'seo' => [
                'title' => $product->name.' - '.config('app.name', 'Commerce Marketplace'),
                'description' => Str::limit(strip_tags($product->description ?? $product->name), 155),
                'type' => 'product',
                'image' => $imageUrl,
                'jsonLd' => $jsonLd,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function serializeProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'price_dollars' => $product->price_in_dollars,
            'formatted_price' => $product->formatted_price,
            'stock' => $product->stock,
            'image' => $product->image,
            'image_url' => $product->image ? '/storage/'.ltrim($product->image, '/') : null,
            'user_id' => $product->user_id,
            'categories' => $product->relationLoaded('categories')
                ? $product->categories->map(fn (Category $c): array => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                ])->values()->all()
                : [],
        ];
    }
}
