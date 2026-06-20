<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Subcategory;
use App\Models\Product;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private CategoryService $categoryService,
        private ImageService $imageService,
        private \App\Services\CacheService $cacheService,
    ) {}

    /**
     * Fallback for mobile browsers where DataTransfer for file inputs fails.
     * Extracts base64 cropped image and places it as an UploadedFile in the request.
     */
    private function handleBase64Image(Request $request)
    {
        if (!$request->filled('cropped_image_base64')) {
            return;
        }

        $base64 = (string) $request->input('cropped_image_base64');

        // Validate data URI format and allowed MIME types
        if (!preg_match('#^data:(image/(?:jpeg|png|webp));base64,([A-Za-z0-9+/=\r\n]+)$#', $base64, $matches)) {
            return;
        }

        $cleanBase64 = preg_replace('/\s+/', '', $matches[2]);
        $fileData = base64_decode($cleanBase64, true);

        if ($fileData === false || strlen($fileData) > 8 * 1024 * 1024) {
            return;
        }

        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $ext = $extensions[$matches[1]] ?? 'jpg';

        $tempPath = sys_get_temp_dir() . '/' . uniqid('crop_', true) . '.' . $ext;
        file_put_contents($tempPath, $fileData);

        $uploadedFile = new \Illuminate\Http\UploadedFile($tempPath, 'image.' . $ext, $matches[1], null, true);
        $request->files->set('image', $uploadedFile);
    }

    /* ---------------------------------------------
     * DASHBOARD
     * --------------------------------------------- */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $query = Product::with(['category', 'subcategory', 'cities'])->orderBy('sort_order');

        if (!empty($filters['search'])) {
            $search = str_replace(['%', '_'], ['\\%', '\\_'], $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('product_code', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        $products   = $query->paginate(20);
        $categories = $this->categoryService->getAll();

        return view('admin.dashboard', compact('products', 'categories'));
    }

    /* ---------------------------------------------
     * CREATE PRODUCT
     * --------------------------------------------- */
    public function create()
    {
        $categories = Category::with('subcategories')->orderBy('sort_order')->orderBy('name')->get();
        $cities = City::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.create', compact('categories', 'cities'));
    }

    public function store(Request $request)
    {
        $this->handleBase64Image($request);

        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'name'           => 'required|max:255',
            'slug'           => 'nullable|string|max:255',
            'price'          => 'required|numeric',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'description'    => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'seo_title'      => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'image_alt'      => 'nullable|string|max:255',
            'status'         => 'nullable|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'best_seller'    => 'nullable',
            'city_ids'       => 'nullable|array',
            'city_ids.*'     => 'exists:cities,id',
            'size'             => 'nullable|string|max:255',
            'flower_type'      => 'nullable|string|max:1000',
            'additional_specs' => 'nullable|string|max:1000',
            'card_style'       => 'nullable|string|in:standard,arch',
        ]);

        $validated['city_ids'] = $request->input('city_ids', []);
        $this->productService->createProduct($validated, $request->file('image'));

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan');
    }

    /* ---------------------------------------------
     * EDIT PRODUCT
     * --------------------------------------------- */
    public function edit(Product $product)
    {
        $categories = Category::with('subcategories')->orderBy('sort_order')->orderBy('name')->get();
        $cities = City::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.edit', compact('product', 'categories', 'cities'));
    }

    public function update(Request $request, Product $product)
    {
        $this->handleBase64Image($request);

        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'name'           => 'required|max:255',
            'slug'           => 'nullable|string|max:255',
            'price'          => 'required|numeric',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'description'    => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'seo_title'      => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'image_alt'      => 'nullable|string|max:255',
            'status'         => 'nullable|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'best_seller'    => 'nullable',
            'city_ids'       => 'nullable|array',
            'city_ids.*'     => 'exists:cities,id',
            'size'             => 'nullable|string|max:255',
            'flower_type'      => 'nullable|string|max:1000',
            'additional_specs' => 'nullable|string|max:1000',
            'card_style'       => 'nullable|string|in:standard,arch',
        ]);

        $validated['city_ids'] = $request->input('city_ids', []);
        $this->productService->updateProduct($product, $validated, $request->file('image'));

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui');
    }

    /* ---------------------------------------------
     * DELETE PRODUCT
     * --------------------------------------------- */
    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus');
    }

    /* ---------------------------------------------
     * BEST SELLER TOGGLE
     * --------------------------------------------- */
    public function toggleBestSeller(Product $product)
    {
        $product = $this->productService->toggleBestSeller($product);

        return response()->json([
            'status'      => 'ok',
            'message'     => $product->best_seller ? 'Ditambahkan ke Best Seller' : 'Dihapus dari Best Seller',
            'best_seller' => $product->best_seller,
        ]);
    }

    /* ---------------------------------------------
     * QUICK EDIT DISCOUNT
     * --------------------------------------------- */
    public function updateDiscount(Request $request, Product $product)
    {
        $validated = $request->validate([
            'original_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'promo_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ]);

        $product->original_price = $validated['original_price'] ?? null;
        $product->promo_price    = $validated['promo_price'] ?? null;
        $product->price          = $validated['price'] ?? $product->price;
        $product->save();

        event(new \App\Events\ProductChanged($product));

        return response()->json([
            'status'  => 'ok',
            'message' => 'Harga berhasil diperbarui!',
            'product' => $product,
        ]);
    }

    /* ---------------------------------------------
     * GENERATE DISCOUNT
     * --------------------------------------------- */
    public function generateDiscount(Product $product)
    {
        $this->productService->generateDiscount($product);

        return response()->json([
            'status'  => 'ok',
            'message' => 'Harga coret berhasil dibuat!',
            'product' => $product->fresh(),
        ]);
    }

    public function generateAllDiscount(Request $request)
    {
        $reset = $request->boolean('reset');

        if ($reset) {
            $this->productService->resetAllDiscount();
        }

        $options = $reset ? ['force' => true] : [];
        $count = $this->productService->generateAllDiscount($options);

        return response()->json([
            'status'  => 'ok',
            'message' => $reset
                ? "Reset & generate harga coret untuk {$count} produk berhasil!"
                : "Harga coret untuk {$count} produk berhasil dibuat!",
        ]);
    }

    /* ---------------------------------------------
     * RESET ALL DISCOUNT
     * --------------------------------------------- */
    public function resetAllDiscount()
    {
        $this->productService->resetAllDiscount();

        return response()->json([
            'status'  => 'ok',
            'message' => 'Semua harga coret berhasil direset!',
        ]);
    }

    /* ---------------------------------------------
     * DUPLICATE PRODUCT
     * --------------------------------------------- */
    public function duplicate(Product $product)
    {
        $clone = $this->productService->duplicateProduct($product);

        return response()->json([
            'status'  => 'ok',
            'message' => 'Produk berhasil diduplikasi',
            'product' => $clone,
        ]);
    }

    /* ---------------------------------------------
     * REORDER
     * --------------------------------------------- */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array', 'max:500'],
            'order.*.id' => ['required', 'integer', 'exists:products,id'],
            'order.*.position' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $this->productService->reorder($validated['order']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Urutan berhasil disimpan',
        ]);
    }

    /* ---------------------------------------------
     * BULK CREATE
     * --------------------------------------------- */
    public function bulkCreate()
    {
        $categories = Category::with('subcategories')->orderBy('sort_order')->orderBy('name')->get();
        $cities = City::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.bulk-create', compact('categories', 'cities'));
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'products' => ['required', 'array', 'max:50'],
            'products.*.category_id' => ['required', 'exists:categories,id'],
            'products.*.subcategory_id' => ['nullable', 'exists:subcategories,id'],
            'products.*.name' => ['required', 'string', 'max:255'],
            'products.*.slug' => ['nullable', 'string', 'max:255'],
            'products.*.price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'products.*.original_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'products.*.promo_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'products.*.description' => ['nullable', 'string', 'max:10000'],
            'products.*.short_description' => ['nullable', 'string', 'max:500'],
            'products.*.seo_title' => ['nullable', 'string', 'max:255'],
            'products.*.seo_description' => ['nullable', 'string', 'max:500'],
            'products.*.image_alt' => ['nullable', 'string', 'max:255'],
            'products.*.status' => ['nullable', 'in:active,inactive'],
            'products.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'products.*.best_seller' => ['nullable'],
            'products.*.city_ids' => ['nullable', 'array'],
            'products.*.city_ids.*' => ['exists:cities,id'],
        ]);

        $count = 0;
        foreach ($validated['products'] as $productData) {
            $this->productService->createProduct($productData, $productData['image'] ?? null);
            $count++;
        }

        return redirect()->route('admin.dashboard')->with('success', "{$count} produk berhasil ditambahkan");
    }

    /* =============================================
     * CATEGORY CRUD
     * ============================================= */

    public function categories()
    {
        $categories = Category::with('subcategories')->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'mobile_layout_type' => 'required|string|in:slider,grid',
        ]);

        $this->categoryService->createCategory([
            'name' => $request->name,
            'mobile_layout_type' => $request->mobile_layout_type,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dibuat');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'mobile_layout_type' => 'required|string|in:slider,grid',
        ]);

        $this->categoryService->updateCategory($category, [
            'name' => $request->name,
            'mobile_layout_type' => $request->mobile_layout_type,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroyCategory(Category $category)
    {
        $this->categoryService->deleteCategory($category);
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
    }

    /* =============================================
     * CITY CRUD
     * ============================================= */

    public function citiesPage()
    {
        $cities = City::withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.cities', compact('cities'));
    }

    public function storeCity(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:cities,name',
            'code_prefix' => 'nullable|string|max:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'province_id' => 'nullable|string|max:10',
            'province_name' => 'nullable|string|max:255',
        ]);

        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $suffix = 1;

        while (City::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        // Auto-generate code_prefix dari 3 huruf pertama nama kota jika tidak diisi
        $codePrefix = $request->input('code_prefix');
        if (empty($codePrefix)) {
            $codePrefix = strtoupper(Str::substr(preg_replace('/[^a-zA-Z]/', '', $request->name), 0, 3));
        } else {
            $codePrefix = strtoupper($codePrefix);
        }

        $imagePath = $request->hasFile('image')
            ? $this->imageService->upload($request->file('image'), 'cities')
            : null;

        City::create([
            'name' => $request->name,
            'slug' => $slug,
            'code_prefix' => $codePrefix,
            'province_id' => $request->input('province_id'),
            'province_name' => $request->input('province_name'),
            'image' => $imagePath,
            'sort_order' => $request->integer('sort_order', 0),
            'is_active' => true,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        $this->cacheService->clearCityCaches();

        return redirect()->route('admin.cities')->with('success', 'Kota berhasil ditambahkan');
    }

    public function updateCity(Request $request, City $city)
    {
        $request->validate([
            'sort_order' => 'nullable|integer|min:0',
            'code_prefix' => 'nullable|string|max:5',
            'province_id' => 'nullable|string|max:10',
            'province_name' => 'nullable|string|max:255',
        ]);

        $updateData = [
            'province_id' => $request->input('province_id'),
            'province_name' => $request->input('province_name'),
            'sort_order' => $request->integer('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
            'is_popular' => $request->boolean('is_popular'),
        ];

        if ($request->has('code_prefix')) {
            $updateData['code_prefix'] = strtoupper($request->input('code_prefix'));
        }

        $city->update($updateData);

        $this->cacheService->clearCityCaches();

        return redirect()->route('admin.cities')->with('success', "Kota {$city->name} berhasil diperbarui");
    }

    public function destroyCity(City $city)
    {
        $this->imageService->delete($city->image);
        $city->delete();
        $this->cacheService->clearCityCaches();

        return redirect()->route('admin.cities')->with('success', 'Kota berhasil dihapus');
    }

    /* =============================================
     * SUBCATEGORY CRUD
     * ============================================= */

    public function storeSubcategory(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
        ]);

        $name = $request->name;
        $slug = \Illuminate\Support\Str::slug($name);
        $codePrefix = strtoupper(\Illuminate\Support\Str::substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 3));

        $this->categoryService->createSubcategory([
            'category_id' => $request->category_id,
            'name'        => $name,
            'slug'        => $slug,
            'code_prefix' => $codePrefix,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Subkategori berhasil ditambahkan');
    }

    public function updateSubcategory(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
        ]);

        $name = $request->name;
        $slug = \Illuminate\Support\Str::slug($name);
        $codePrefix = strtoupper(\Illuminate\Support\Str::substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 3));

        $this->categoryService->updateSubcategory($subcategory, [
            'name'        => $name,
            'slug'        => $slug,
            'code_prefix' => $codePrefix,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Subkategori berhasil diperbarui');
    }

    public function destroySubcategory(Subcategory $subcategory)
    {
        $this->categoryService->deleteSubcategory($subcategory);
        return redirect()->route('admin.categories')->with('success', 'Subkategori berhasil dihapus');
    }

    /* =============================================
     * REGENERATE ALL PRODUCT CODES
     * ============================================= */

    public function regenerateCodes()
    {
        $count = $this->productService->regenerateAllCodes();

        return response()->json([
            'status'  => 'ok',
            'message' => "Berhasil regenerate kode untuk {$count} produk!",
        ]);
    }
}
