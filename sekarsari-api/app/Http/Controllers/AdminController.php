<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroBanner;
use App\Models\Size;
use App\Models\Subcategory;
use App\Models\Product;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\ImageService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private CategoryService $categoryService,
        private ImageService $imageService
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

        $query = Product::with(['category', 'subcategory'])->orderBy('sort_order');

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
        $sizes = Size::with('category')->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.create', compact('categories', 'sizes'));
    }

    public function store(Request $request)
    {
        $this->handleBase64Image($request);

        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'name'           => 'required|string|max:255|unique:products,name',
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
            'show_in_promo'  => 'nullable',
            'size'             => 'nullable|string|max:255',
            'flower_type'      => 'nullable|string|max:1000',
            'additional_specs' => 'nullable|string|max:1000',
            'card_style'       => 'nullable|string|in:standard,arch',
        ], [
            'name.unique' => 'Nama produk sudah digunakan. Gunakan nama lain yang unik agar tidak duplikat di Google.',
        ]);

        $this->productService->createProduct($validated, $request->file('image'));

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan');
    }

    /* ---------------------------------------------
     * EDIT PRODUCT
     * --------------------------------------------- */
    public function edit(Product $product)
    {
        $categories = Category::with('subcategories')->orderBy('sort_order')->orderBy('name')->get();
        $sizes = Size::with('category')->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.edit', compact('product', 'categories', 'sizes'));
    }

    public function update(Request $request, Product $product)
    {
        $this->handleBase64Image($request);

        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'name'           => 'required|string|max:255|unique:products,name,' . $product->id,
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
            'show_in_promo'  => 'nullable',
            'size'             => 'nullable|string|max:255',
            'flower_type'      => 'nullable|string|max:1000',
            'additional_specs' => 'nullable|string|max:1000',
            'card_style'       => 'nullable|string|in:standard,arch',
        ], [
            'name.unique' => 'Nama produk sudah digunakan oleh produk lain. Gunakan nama yang unik.',
        ]);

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
        return view('admin.bulk-create', compact('categories'));
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'products' => ['required', 'array', 'max:50'],
            'products.*.category_id' => ['required', 'exists:categories,id'],
            'products.*.subcategory_id' => ['nullable', 'exists:subcategories,id'],
            'products.*.name' => ['required', 'string', 'max:255', 'distinct', 'unique:products,name'],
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
            'products.*.show_in_promo' => ['nullable'],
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
        $promoCategorySlots = self::promoCategorySlotLabels();
        $promoCategoryPhotos = $this->readPromoCategoryPhotos();

        return view('admin.categories', compact('categories', 'promoCategorySlots', 'promoCategoryPhotos'));
    }

    public static function promoCategorySlotLabels(): array
    {
        return [
            'papan-duka-cita' => 'Duka Cita (Bunga Papan)',
            'papan-wedding' => 'Wedding (Bunga Papan)',
            'papan-selamat-sukses' => 'Selamat & Sukses (Bunga Papan)',
            'standing-flower' => 'Standing Flower',
            'tabulampot' => 'Tabulampot',
            'anggrek-pot-fresh' => 'Anggrek Pot Fresh',
        ];
    }

    private function readPromoCategoryPhotos(): array
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if (!$disk->exists('promo-categories/config.json')) {
            return [];
        }
        $decoded = json_decode($disk->get('promo-categories/config.json'), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function writePromoCategoryPhotos(array $photos): void
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $disk->makeDirectory('promo-categories');
        $disk->put('promo-categories/config.json', json_encode($photos, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public function updatePromoCategoryPhotos(Request $request)
    {
        $slots = self::promoCategorySlotLabels();
        $request->validate([
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $photos = $this->readPromoCategoryPhotos();
        $updated = 0;

        foreach (array_keys($slots) as $slot) {
            if ($request->hasFile("photos.{$slot}")) {
                if (!empty($photos[$slot]) && str_starts_with($photos[$slot], 'promo-categories/')) {
                    $this->imageService->delete($photos[$slot]);
                }
                $photos[$slot] = $this->imageService->upload($request->file("photos.{$slot}"), 'promo-categories');
                $updated++;
            }
        }

        if ($updated > 0) {
            $this->writePromoCategoryPhotos($photos);
            return redirect()->route('admin.categories')->with('success', "Berhasil menyimpan {$updated} foto kategori halaman /promo.");
        }

        return redirect()->route('admin.categories')->with('success', 'Tidak ada foto baru yang dipilih.');
    }

    public function resetPromoCategoryPhoto(string $slot)
    {
        $slots = self::promoCategorySlotLabels();
        if (!array_key_exists($slot, $slots)) {
            abort(404);
        }

        $photos = $this->readPromoCategoryPhotos();
        if (!empty($photos[$slot]) && str_starts_with($photos[$slot], 'promo-categories/')) {
            $this->imageService->delete($photos[$slot]);
        }
        unset($photos[$slot]);
        $this->writePromoCategoryPhotos($photos);

        return redirect()->route('admin.categories')->with('success', "Foto {$slots[$slot]} direset ke otomatis.");
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'mobile_layout_type' => 'required|string|in:slider,grid',
            'card_style' => 'required|string|in:standard,arch',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = [
            'name' => $request->name,
            'mobile_layout_type' => $request->mobile_layout_type,
            'card_style' => $request->card_style,
        ];

        if ($request->hasFile('icon')) {
            $data['icon'] = $this->imageService->upload($request->file('icon'), 'categories');
        }

        $this->categoryService->createCategory($data);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dibuat');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'mobile_layout_type' => 'required|string|in:slider,grid',
            'card_style' => 'required|string|in:standard,arch',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = [
            'name' => $request->name,
            'mobile_layout_type' => $request->mobile_layout_type,
            'card_style' => $request->card_style,
        ];

        if ($request->hasFile('icon')) {
            if ($category->icon && str_starts_with($category->icon, 'categories/')) {
                $this->imageService->delete($category->icon);
            }
            $data['icon'] = $this->imageService->upload($request->file('icon'), 'categories');
        }

        $this->categoryService->updateCategory($category, $data);

        Product::where('category_id', $category->id)->update(['card_style' => $data['card_style']]);
        $this->cacheService->clearAll();

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->icon && str_starts_with($category->icon, 'categories/')) {
            $this->imageService->delete($category->icon);
        }
        $this->categoryService->deleteCategory($category);
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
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
     * SIZE CRUD
     * ============================================= */

    public function sizesPage()
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $sizes = Size::with('category')
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.sizes', compact('categories', 'sizes'));
    }

    public function storeSize(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'nullable|string|max:255',
            'length'      => 'nullable|string|max:50',
            'width'       => 'nullable|string|max:50',
            'unit'        => 'nullable|string|max:20',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $unit = trim($validated['unit'] ?? 'cm') ?: 'cm';
        $length = trim($validated['length'] ?? '');
        $width = trim($validated['width'] ?? '');
        $name = trim($validated['name'] ?? '');

        if ($name === '' && $length !== '' && $width !== '') {
            $name = "{$length} x {$width} {$unit}";
        } elseif ($name === '' && $length !== '') {
            $name = "{$length} {$unit}";
        }

        if ($name === '') {
            return back()->withInput()->withErrors(['name' => 'Nama ukuran atau dimensi panjang x lebar wajib diisi.']);
        }

        Size::create([
            'category_id' => $validated['category_id'],
            'name'        => $name,
            'length'      => $length ?: null,
            'width'       => $width ?: null,
            'unit'        => $unit,
            'sort_order'  => $request->integer('sort_order', 0),
        ]);

        return redirect()->route('admin.sizes')->with('success', "Ukuran \"{$name}\" berhasil ditambahkan");
    }

    public function updateSize(Request $request, Size $size)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'nullable|string|max:255',
            'length'      => 'nullable|string|max:50',
            'width'       => 'nullable|string|max:50',
            'unit'        => 'nullable|string|max:20',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $unit = trim($validated['unit'] ?? 'cm') ?: 'cm';
        $length = trim($validated['length'] ?? '');
        $width = trim($validated['width'] ?? '');
        $name = trim($validated['name'] ?? '');

        if ($name === '' && $length !== '' && $width !== '') {
            $name = "{$length} x {$width} {$unit}";
        } elseif ($name === '' && $length !== '') {
            $name = "{$length} {$unit}";
        }

        if ($name === '') {
            return back()->withInput()->withErrors(['name' => 'Nama ukuran atau dimensi panjang x lebar wajib diisi.']);
        }

        $size->update([
            'category_id' => $validated['category_id'],
            'name'        => $name,
            'length'      => $length ?: null,
            'width'       => $width ?: null,
            'unit'        => $unit,
            'sort_order'  => $request->integer('sort_order', 0),
        ]);

        return redirect()->route('admin.sizes')->with('success', "Ukuran \"{$name}\" berhasil diperbarui");
    }

    public function destroySize(Size $size)
    {
        $sizeName = $size->name;
        $size->delete();

        return redirect()->route('admin.sizes')->with('success', "Ukuran \"{$sizeName}\" berhasil dihapus");
    }

    /* =============================================
     * HERO BANNER CRUD
     * ============================================= */

    public function heroBannersPage()
    {
        $banners = HeroBanner::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.hero-banners', compact('banners'));
    }

    public function storeHeroBanner(Request $request)
    {
        $validated = $request->validate([
            'badge'                 => 'nullable|string|max:120',
            'headline'              => 'required|string|max:255',
            'description'           => 'nullable|string|max:1000',
            'desktop_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'mobile_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'alt'                   => 'nullable|string|max:255',
            'cta_primary_label'     => 'nullable|string|max:80',
            'cta_primary_href'      => 'nullable|string|max:500',
            'cta_secondary_label'   => 'nullable|string|max:80',
            'cta_secondary_href'    => 'nullable|string|max:500',
            'sort_order'            => 'nullable|integer|min:0',
        ]);

        $desktopPath = $request->hasFile('desktop_image')
            ? $this->imageService->upload($request->file('desktop_image'), 'hero-banners')
            : null;
        $mobilePath = $request->hasFile('mobile_image')
            ? $this->imageService->upload($request->file('mobile_image'), 'hero-banners')
            : $desktopPath;

        HeroBanner::create([
            'badge'                  => $validated['badge'] ?: null,
            'headline'               => $validated['headline'],
            'description'            => $validated['description'] ?: null,
            'desktop_image'          => $desktopPath,
            'mobile_image'           => $mobilePath,
            'alt'                    => $validated['alt'] ?: $validated['headline'],
            'cta_primary_label'      => $validated['cta_primary_label'] ?: null,
            'cta_primary_href'       => $validated['cta_primary_href'] ?: null,
            'cta_primary_external'   => $request->boolean('cta_primary_external'),
            'cta_secondary_label'    => $validated['cta_secondary_label'] ?: null,
            'cta_secondary_href'     => $validated['cta_secondary_href'] ?: null,
            'cta_secondary_external' => $request->boolean('cta_secondary_external'),
            'sort_order'             => $request->integer('sort_order', 0),
            'is_active'              => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.heroBanners')->with('success', 'Hero Banner berhasil ditambahkan');
    }

    public function updateHeroBanner(Request $request, HeroBanner $heroBanner)
    {
        $validated = $request->validate([
            'badge'                 => 'nullable|string|max:120',
            'headline'              => 'required|string|max:255',
            'description'           => 'nullable|string|max:1000',
            'desktop_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'mobile_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'alt'                   => 'nullable|string|max:255',
            'cta_primary_label'     => 'nullable|string|max:80',
            'cta_primary_href'      => 'nullable|string|max:500',
            'cta_secondary_label'   => 'nullable|string|max:80',
            'cta_secondary_href'    => 'nullable|string|max:500',
            'sort_order'            => 'nullable|integer|min:0',
        ]);

        $data = [
            'badge'                  => $validated['badge'] ?: null,
            'headline'               => $validated['headline'],
            'description'            => $validated['description'] ?: null,
            'alt'                    => $validated['alt'] ?: $validated['headline'],
            'cta_primary_label'      => $validated['cta_primary_label'] ?: null,
            'cta_primary_href'       => $validated['cta_primary_href'] ?: null,
            'cta_primary_external'   => $request->boolean('cta_primary_external'),
            'cta_secondary_label'    => $validated['cta_secondary_label'] ?: null,
            'cta_secondary_href'     => $validated['cta_secondary_href'] ?: null,
            'cta_secondary_external' => $request->boolean('cta_secondary_external'),
            'sort_order'             => $request->integer('sort_order', 0),
            'is_active'              => $request->boolean('is_active'),
        ];

        if ($request->hasFile('desktop_image')) {
            $this->imageService->delete($heroBanner->desktop_image);
            $data['desktop_image'] = $this->imageService->upload($request->file('desktop_image'), 'hero-banners');
        }
        if ($request->hasFile('mobile_image')) {
            $this->imageService->delete($heroBanner->mobile_image);
            $data['mobile_image'] = $this->imageService->upload($request->file('mobile_image'), 'hero-banners');
        }

        $heroBanner->update($data);

        return redirect()->route('admin.heroBanners')->with('success', 'Hero Banner berhasil diperbarui');
    }

    public function destroyHeroBanner(HeroBanner $heroBanner)
    {
        $this->imageService->delete($heroBanner->desktop_image);
        if ($heroBanner->mobile_image && $heroBanner->mobile_image !== $heroBanner->desktop_image) {
            $this->imageService->delete($heroBanner->mobile_image);
        }
        $heroBanner->delete();

        return redirect()->route('admin.heroBanners')->with('success', 'Hero Banner berhasil dihapus');
    }

}
