<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private CategoryService $categoryService,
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
     * STORE PRODUCT (API)
     * ============================================================ */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'name'           => 'required|string|max:255',
            'slug'           => 'nullable|string|max:255',
            'price'          => 'required|numeric',
            'description'    => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'seo_title'      => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'image_alt'      => 'nullable|string|max:255',
            'status'         => 'nullable|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'best_seller'    => 'nullable|boolean',
            'size'           => 'nullable|string|max:255',
            'card_style'     => 'nullable|string|in:standard,arch',
            'city_ids'       => 'nullable|array',
            'city_ids.*'     => 'exists:cities,id',
        ]);

        $validated['city_ids'] = $request->input('city_ids', []);

        $product = $this->productService->createProduct(
            $validated,
            $request->file('image')
        );

        return response()->json($product);
    }

    /* ============================================================
     * UPDATE PRODUCT (API)
     * ============================================================ */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'    => 'sometimes|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'name'           => 'sometimes|string|max:255',
            'slug'           => 'nullable|string|max:255',
            'price'          => 'sometimes|numeric',
            'description'    => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'seo_title'      => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'image_alt'      => 'nullable|string|max:255',
            'status'         => 'nullable|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'best_seller'    => 'nullable|boolean',
            'size'           => 'nullable|string|max:255',
            'card_style'     => 'nullable|string|in:standard,arch',
            'city_ids'       => 'nullable|array',
            'city_ids.*'     => 'exists:cities,id',
        ]);

        if ($request->has('city_ids')) {
            $validated['city_ids'] = $request->input('city_ids', []);
        }

        $product = $this->productService->updateProduct(
            $product,
            $validated,
            $request->file('image')
        );

        return response()->json($product);
    }

    /* ============================================================
     * DELETE PRODUCT (API)
     * ============================================================ */
    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        return response()->json(['message' => 'Product deleted']);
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
     * DUPLICATE PRODUCT (API)
     * ============================================================ */
    public function duplicate(Product $product)
    {
        $clone = $this->productService->duplicateProduct($product);

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil diduplikasi',
            'product' => $clone,
        ]);
    }

    /* ============================================================
     * UNIFIED SEARCH (Categories, Subcategories, Products)
     * ============================================================ */
    public function search(Request $request)
    {
        $queryStr = trim((string) $request->query('q', ''));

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
