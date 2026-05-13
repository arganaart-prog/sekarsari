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
        return response()->json(
            $this->productService->listProducts($request->all())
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
        $page = max(1, (int) $request->get('page', 1));
        $data = $this->productService->getCityPage($slug, $page, $request->only(['search', 'sort']));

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
        $page = max(1, (int) $request->get('page', 1));
        $sub  = $request->get('sub', null);

        $data = $this->productService->getCategoryPage($slug, $page, $sub, $request->only(['search', 'sort', 'city']));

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
            'image'          => 'nullable|image|max:2048',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'best_seller'    => 'nullable|boolean',
            'size'           => 'nullable|string|max:255',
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
            'image'          => 'nullable|image|max:2048',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'best_seller'    => 'nullable|boolean',
            'size'           => 'nullable|string|max:255',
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
}
