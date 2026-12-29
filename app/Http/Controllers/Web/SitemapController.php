<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate a dynamic XML sitemap covering public storefront routes, categories, and products.
     * Caches host-agnostic route entries so internal probes or alternate Host headers cannot poison cached URLs.
     */
    public function __invoke(Request $request): Response
    {
        $entries = CatalogCache::remember(CatalogCache::SITEMAP_XML, 300, function (): array {
            $now = now()->toAtomString();
            $items = [
                [
                    'path' => '/',
                    'lastmod' => $now,
                    'changefreq' => 'daily',
                    'priority' => '1.0',
                ],
                [
                    'path' => '/products',
                    'lastmod' => $now,
                    'changefreq' => 'daily',
                    'priority' => '0.9',
                ],
            ];

            $categories = Category::orderBy('name')->get(['slug', 'updated_at']);
            foreach ($categories as $category) {
                $items[] = [
                    'path' => '/products?category='.rawurlencode($category->slug),
                    'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            $products = Product::orderByDesc('updated_at')->get(['id', 'updated_at']);
            foreach ($products as $product) {
                $items[] = [
                    'path' => '/products/'.$product->id,
                    'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }

            return $items;
        });

        $baseUrl = rtrim($request->getSchemeAndHttpHost(), '/');
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($entries as $entry) {
            $locUrl = $entry['path'] === '/' ? $baseUrl : $baseUrl.$entry['path'];
            $loc = htmlspecialchars($locUrl, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lines[] = '    <url>';
            $lines[] = "        <loc>{$loc}</loc>";
            $lines[] = "        <lastmod>{$lastmod}</lastmod>";
            $lines[] = "        <changefreq>{$entry['changefreq']}</changefreq>";
            $lines[] = "        <priority>{$entry['priority']}</priority>";
            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
