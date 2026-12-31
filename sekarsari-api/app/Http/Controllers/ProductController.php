<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\HeroBanner;
use App\Models\Product;
use App\Services\CacheService;
use App\Services\ProductService;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private CategoryService $categoryService,
        private CacheService $cacheService,
    ) {}

    /* ============================================================
     * GET ALL PRODUCTS (FILTER + SEARCH + PAGINATION)
     * ============================================================ */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9-]+$/'],
            'subcategory' => ['nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9-]+$/'],
            'search' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9-]+$/'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name_asc'],
            'promo' => ['nullable', 'in:0,1,true,false'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:40'],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        return response()->json(
            $this->productService->listProducts($filters)
        );
    }

    /* ============================================================
     * HOME API
     * ============================================================ */
    public function home()
    {
        return response()->json(
            $this->productService->getHomeData()
        );
    }

    /* ============================================================
     * CATEGORIES API (for navbar, dropdowns)
     * ============================================================ */
    public function categories()
    {
        return response()->json(
            $this->categoryService->getAllWithSubcategories()
        );
    }

    public function promoCategories()
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $photos = [];
        if ($disk->exists('promo-categories/config.json')) {
            $decoded = json_decode($disk->get('promo-categories/config.json'), true);
            if (is_array($decoded)) {
                $photos = $decoded;
            }
        }

        return response()->json([
            'photos' => $photos,
        ]);
    }

    public function promoProducts()
    {
        $promoProducts = Product::active()
            ->with(['category', 'subcategory'])
            ->where('show_in_promo', true)
            ->orderBy('best_seller', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $anggrekProducts = Product::active()
            ->with(['category', 'subcategory'])
            ->whereHas('category', function ($q) {
                $q->where('slug', 'like', '%anggrek%')
                  ->orWhere('name', 'like', '%anggrek%');
            })
            ->orderBy('show_in_promo', 'desc')
            ->orderBy('best_seller', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();

        return response()->json([
            'promo_products' => $promoProducts,
            'anggrek_products' => $anggrekProducts,
        ]);
    }

    public function heroBanners(Request $request)
    {
        $citySlug = trim((string) $request->query('city', ''));

        $cityBanners = collect();
        if ($citySlug !== '') {
            $cityBanners = HeroBanner::where('is_active', true)
                ->where('city_slug', $citySlug)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }

        if ($cityBanners->isNotEmpty()) {
            return response()->json(['banners' => $cityBanners]);
        }

        $globalBanners = HeroBanner::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('city_slug')->orWhere('city_slug', '');
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json(['banners' => $globalBanners]);
    }

    public function cities()
    {
        return response()->json(
            $this->productService->getCities(request()->boolean('popular'))
        );
    }

    public function city(string $slug, Request $request)
    {
        abort_unless(preg_match('/^[A-Za-z0-9-]+$/', $slug), 404);

        $filters = $request->validate([
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'search' => ['nullable', 'string', 'max:80'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name_asc'],
        ]);

        $page = max(1, (int) $request->get('page', 1));
        $data = $this->productService->getCityPage($slug, $page, $filters);

        if (!($data['found'] ?? false)) {
            return response()->json($data, 404);
        }

        if ($page === 1 && empty($filters['search'])) {
            City::where('slug', $slug)->where('is_active', true)->increment('clicks_count');
            $this->cacheService->clearCityCaches();
        }

        return response()->json($data);
    }

    /* ============================================================
     * CATEGORY PAGE API
     * ============================================================ */
    public function category($slug, Request $request)
    {
        abort_unless(preg_match('/^[A-Za-z0-9-]+$/', (string) $slug), 404);

        $filters = $request->validate([
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'sub' => ['nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9-]+$/'],
            'search' => ['nullable', 'string', 'max:80'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name_asc'],
            'city' => ['nullable', 'string', 'max:80', 'regex:/^[A-Za-z0-9-]+$/'],
        ]);

        $page = max(1, (int) $request->get('page', 1));
        $sub  = $filters['sub'] ?? null;

        $data = $this->productService->getCategoryPage($slug, $page, $sub, $filters);

        if (!($data['found'] ?? false)) {
            return response()->json($data, 404);
        }

        return response()->json($data);
    }

    /* ============================================================
     * SHOW PRODUCT
     * ============================================================ */
    public function show($id)
    {
        return response()->json(
            $this->productService->show($id)
        );
    }

    /* ============================================================
     * BEST SELLER API
     * ============================================================ */
    public function bestSeller()
    {
        return response()->json(
            $this->productService->getBestSellers()
        );
    }

    /* ============================================================
     * UNIFIED SEARCH (Categories, Subcategories, Products)
     * ============================================================ */
    public function search(Request $request)
    {
        $queryStr = str_replace(
            ['%', '_'], ['\\%', '\\_'],
            mb_substr(trim(strip_tags((string) $request->query('q', ''))), 0, 80)
        );

        if (mb_strlen($queryStr) < 2) {
            return response()->json([
                'categories' => [],
                'products' => [],
            ]);
        }

        // Search categories
        $categories = \App\Models\Category::where('name', 'LIKE', "%{$queryStr}%")
            ->orderBy('sort_order')
            ->limit(5)
            ->get(['id', 'name', 'slug'])
            ->map(function ($cat) {
                return [
                    'id'   => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'type' => 'category',
                ];
            });

        // Search subcategories
        $subcategories = \App\Models\Subcategory::with('category')
            ->where('name', 'LIKE', "%{$queryStr}%")
            ->orderBy('sort_order')
            ->limit(5)
            ->get()
            ->map(function ($sub) {
                return [
                    'id'            => $sub->id,
                    'name'          => $sub->name . ' (' . ($sub->category->name ?? '') . ')',
                    'slug'          => $sub->slug,
                    'category_slug' => $sub->category->slug ?? '',
                    'type'          => 'subcategory',
                ];
            });

        // Merge categories and subcategories, then limit to 5
        $mergedCategories = $categories->concat($subcategories)->take(5);

        // Search products
        $products = \App\Models\Product::active()
            ->where(function ($q) use ($queryStr) {
                $q->where('name', 'LIKE', "%{$queryStr}%")
                  ->orWhere('product_code', 'LIKE', "%{$queryStr}%")
                  ->orWhere('short_description', 'LIKE', "%{$queryStr}%");
            })
            ->limit(8)
            ->get(['id', 'name', 'slug', 'price', 'original_price', 'promo_price', 'image']);

        return response()->json([
            'categories' => $mergedCategories,
            'products'   => $products,
        ]);
    }
}
