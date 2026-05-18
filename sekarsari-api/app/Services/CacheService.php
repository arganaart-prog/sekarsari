<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    private const TTL = 300; // 5 minutes
    private const PREFIX = 'sekarsari:';

    /* ===============================================
     * HOME PAGE
     * =============================================== */
    public function rememberHome(callable $callback): mixed
    {
        return Cache::remember(self::PREFIX . 'home_v5', self::TTL, $callback);
    }

    public function rememberHomeCity(string $citySlug, callable $callback): mixed
    {
        return Cache::remember(self::PREFIX . "home_city_{$citySlug}_v5", self::TTL, $callback);
    }

    /* ===============================================
     * CATEGORY PAGE
     * =============================================== */
    public function rememberCategory(string $slug, int $page, ?string $sub, array $filters, callable $callback): mixed
    {
        $filterKey = md5(json_encode($filters));
        $key = self::PREFIX . "category_{$slug}_p{$page}" . ($sub ? "_sub_{$sub}" : '') . "_f{$filterKey}_v2";
        return Cache::remember($key, self::TTL, $callback);
    }

    /* ===============================================
     * BEST SELLERS
     * =============================================== */
    public function rememberBestSellers(callable $callback): mixed
    {
        return Cache::remember(self::PREFIX . 'best_sellers', self::TTL, $callback);
    }

    /* ===============================================
     * CATEGORIES LIST (for navbar, etc.)
     * =============================================== */
    public function rememberCategories(callable $callback): mixed
    {
        return Cache::remember(self::PREFIX . 'categories_all', self::TTL, $callback);
    }

    public function rememberCities(bool $popularOnly, callable $callback): mixed
    {
        $suffix = $popularOnly ? 'popular' : 'all';
        return Cache::remember(self::PREFIX . "cities_{$suffix}", self::TTL, $callback);
    }

    public function rememberCityDetail(string $slug, int $page, array $filters, callable $callback): mixed
    {
        $filterKey = md5(json_encode($filters));
        return Cache::remember(self::PREFIX . "city_{$slug}_p{$page}_f{$filterKey}", self::TTL, $callback);
    }

    /* ===============================================
     * CLEAR METHODS — targeted, not flush()
     * =============================================== */
    public function clearProductCaches(): void
    {
        // Clear known product-related keys
        Cache::forget(self::PREFIX . 'home_v5');
        Cache::forget(self::PREFIX . 'best_sellers');

        // Clear category page caches (pattern)
        // File cache driver doesn't support tags, so we clear specific known keys
        // For a production app with Redis, we'd use Cache::tags(['products'])->flush()
        $this->clearCategoryPageCaches();
    }

    public function clearCategoryCaches(): void
    {
        Cache::forget(self::PREFIX . 'categories_all');
        Cache::forget(self::PREFIX . 'home_v5');
        $this->clearCategoryPageCaches();
    }

    public function clearAllProductRelated(): void
    {
        $this->clearProductCaches();
        $this->clearCategoryCaches();
        $this->clearCityCaches();
    }

    public function clearCityCaches(): void
    {
        Cache::forget(self::PREFIX . 'cities_popular');
        Cache::forget(self::PREFIX . 'cities_all');

        $knownSlugs = \App\Models\City::pluck('slug')->toArray();

        foreach ($knownSlugs as $slug) {
            Cache::forget(self::PREFIX . "home_city_{$slug}_v5");
            for ($page = 1; $page <= 10; $page++) {
                Cache::forget(self::PREFIX . "city_{$slug}_p{$page}");
            }
        }
    }

    private function clearCategoryPageCaches(): void
    {
        // For file cache, we use a registry of known cache keys
        $knownSlugs = \App\Models\Category::pluck('slug')->toArray();

        foreach ($knownSlugs as $slug) {
            for ($page = 1; $page <= 10; $page++) {
                Cache::forget(self::PREFIX . "category_{$slug}_p{$page}");

                // Also clear subcategory variants
                $subcategories = \App\Models\Subcategory::whereHas('category', fn($q) => $q->where('slug', $slug))
                    ->pluck('slug')
                    ->toArray();

                foreach ($subcategories as $sub) {
                    Cache::forget(self::PREFIX . "category_{$slug}_p{$page}_sub_{$sub}");
                }
            }
        }
    }
}
