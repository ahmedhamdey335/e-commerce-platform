<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CatalogCache
{
    public const LAYOUT_CATEGORIES = 'catalog.layout_categories';

    public const HOME_CATEGORIES = 'catalog.home_categories';

    public const CATALOG_CATEGORIES = 'catalog.categories_with_counts';

    public const HOME_FEATURED_PRODUCTS = 'catalog.home_featured_products';

    public const SITEMAP_XML = 'catalog.sitemap_xml';

    /**
     * Read from cache with graceful fallback to direct execution if the cache store is unreachable.
     *
     * @template T
     *
     * @param  callable(): T  $resolver
     * @return T
     */
    public static function remember(string $key, int $ttlSeconds, callable $resolver): mixed
    {
        try {
            return Cache::remember($key, $ttlSeconds, $resolver);
        } catch (\Throwable $e) {
            Log::warning('Catalog cache read failed; falling back to direct database query.', [
                'key' => $key,
                'error' => $e->getMessage(),
            ]);

            return $resolver();
        }
    }

    /**
     * Flush specified catalog cache keys without blocking persistence on cache outages.
     *
     * @param  array<int, string>  $keys
     */
    public static function forget(array $keys): void
    {
        foreach ($keys as $key) {
            try {
                Cache::forget($key);
            } catch (\Throwable $e) {
                Log::warning('Catalog cache invalidation failed.', [
                    'key' => $key,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public static function flushProducts(): void
    {
        self::forget([
            self::HOME_FEATURED_PRODUCTS,
            self::HOME_CATEGORIES,
            self::CATALOG_CATEGORIES,
            self::SITEMAP_XML,
        ]);
    }

    public static function flushCategories(): void
    {
        self::forget([
            self::LAYOUT_CATEGORIES,
            self::HOME_CATEGORIES,
            self::CATALOG_CATEGORIES,
            self::SITEMAP_XML,
        ]);
    }
}
