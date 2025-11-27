<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // ============================================================
    // GET ALL PRODUCTS (FILTER + SEARCH + PAGINATION)
    // ============================================================
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->category}%");
            });
        }

        if ($request->subcategory) {
            $query->where('subcategory', $request->subcategory);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('product_code', 'LIKE', "%{$search}%");
            });
        }

        if ($request->limit && !$request->page) {
            return response()->json(
                $query->orderBy('created_at', 'desc')->limit((int) $request->limit)->get()
            );
        }

        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate(20)
        );
    }

    // ============================================================
    // HOME API — FIXED
    // ============================================================
    public function home()
    {
        return Cache::remember('api_home_v3', 300, function () {

            $categories = Category::orderBy('name')->get();

            $result = [
                'categories' => $categories->map(fn ($c) => [
                    'id'   => $c->id,
                    'name' => $c->name,
                ]),
                'products' => [],
            ];

            foreach ($categories as $cat) {
                $lowerName = Str::lower($cat->name);

                // ============================
                // KHUSUS BUNGA PAPAN
                // ============================
                if (Str::contains($lowerName, 'papan')) {

                    $allPapan = Product::with('category')
                        ->where('category_id', $cat->id)
                        ->orderBy('created_at', 'desc')
                        ->get();

                    $subcategories = [
                        'wedding'         => [],
                        'duka'            => [],
                        'congratulations' => [],
                        'ulang-tahun'     => [],
                    ];

                    foreach ($allPapan as $p) {

                        // FIX SUBKATEGORI
                        $sub = strtolower(trim($p->subcategory ?? ''));

                        if (isset($subcategories[$sub]) && count($subcategories[$sub]) < 10) {
                            $subcategories[$sub][] = $p;
                        }
                    }

                    $result['products'][$cat->id] = [
                        'type'          => 'papan',
                        'name'          => $cat->name,
                        'subcategories' => $subcategories,
                    ];

                // ============================
                // KATEGORI BIASA
                // ============================
                } else {

                    $items = Product::where('category_id', $cat->id)
                        ->with('category')
                        ->orderBy('created_at', 'desc')
                        ->limit(10)
                        ->get();

                    $result['products'][$cat->id] = [
                        'type'  => 'regular',
                        'name'  => $cat->name,
                        'items' => $items,
                    ];
                }
            }

            return $result;
        });
    }

    // ============================================================
    // CATEGORY PAGE API
    // ============================================================
    public function category($slug, Request $request)
    {
        $frontendSlug = Str::lower($slug);

        if (Str::contains($frontendSlug, 'papan')) {
            $apiToken = 'papan';
        } elseif (Str::contains($frontendSlug, 'bucket')) {
            $apiToken = 'bucket';
        } else {
            $apiToken = str_replace('-', ' ', $frontendSlug);
        }

        $page = max(1, (int) $request->get('page', 1));
        $sub  = $request->get('sub', null);

        $cacheKey = "category_{$apiToken}_page_{$page}" . ($sub ? "_sub_{$sub}" : '') . "_v1";

        return Cache::remember($cacheKey, 300, function () use ($apiToken, $page, $sub) {

            $category = Category::where('name', 'LIKE', "%{$apiToken}%")->first();

            if (!$category) {
                return response()->json(['message' => 'Category not found'], 404);
            }

            $lower = Str::lower($category->name);

            if ($lower === 'bunga papan' || Str::contains($lower, 'papan')) {

                $q = Product::with('category')
                    ->where('category_id', $category->id);

                if ($sub) {
                    $q->where('subcategory', strtolower(trim($sub)));
                }

                return response()->json([
                    'found'     => true,
                    'type'      => 'papan',
                    'id'        => $category->id,
                    'name'      => $category->name,
                    'subfilter' => $sub,
                    'products'  => $q->orderBy('created_at', 'desc')->paginate(20),
                ]);
            }

            return response()->json([
                'found'    => true,
                'type'     => 'regular',
                'id'       => $category->id,
                'name'     => $category->name,
                'products' => Product::where('category_id', $category->id)
                    ->with('category')
                    ->orderBy('created_at', 'desc')
                    ->paginate(20),
            ]);
        });
    }

    // ============================================================
    // STORE PRODUCT
    // ============================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'subcategory'    => 'nullable|string',
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|max:2048',
            'original_price' => 'nullable|numeric',
            'promo_price'    => 'nullable|numeric',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // NORMALISASI SUBKATEGORI
        if (isset($validated['subcategory'])) {
            $validated['subcategory'] = strtolower(trim($validated['subcategory']));
        }

        $validated['product_code'] = $this->generateProductCode($validated['subcategory'] ?? null);

        $validated['best_seller'] = $request->best_seller ? 1 : 0;

        $product = Product::create($validated);

        Cache::flush();

        return response()->json($product->load('category'));
    }

    // ============================================================
    // GENERATE PRODUCT CODE (NO DUPLICATE)
    // ============================================================
    private function generateProductCode($subcategory)
    {
        $subcategory = strtolower(trim($subcategory ?? ''));

        $prefix = match ($subcategory) {
            'duka'            => 'PP-DK',
            'wedding'         => 'PP-WD',
            'ulang-tahun'     => 'PP-UT',
            'congratulations' => 'PP-CG',
            default           => 'PRD',
        };

        $lastCode = Product::where('subcategory', $subcategory)
            ->where('product_code', 'LIKE', $prefix . '-%')
            ->orderBy('product_code', 'desc')
            ->value('product_code');

        if (!$lastCode) {
            return $prefix . '-0001';
        }

        $num = (int) substr($lastCode, strrpos($lastCode, '-') + 1);
        $newNum = $num + 1;

        return $prefix . '-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }

    // ============================================================
    // SHOW PRODUCT
    // ============================================================
    public function show($id)
    {
        return response()->json(
            Product::with('category')->findOrFail($id)
        );
    }

    // ============================================================
    // UPDATE PRODUCT
    // ============================================================
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'    => 'sometimes|exists:categories,id',
            'subcategory'    => 'nullable|string',
            'name'           => 'sometimes|string|max:255',
            'price'          => 'sometimes|numeric',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|max:2048',
            'original_price' => ' nullable|numeric',
            'promo_price'    => 'nullable|numeric',
            'best_seller'    => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::exists('public/' . $product->image)) {
                Storage::delete('public/' . $product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if (isset($validated['subcategory'])) {
            $validated['subcategory'] = strtolower(trim($validated['subcategory']));
        }

        if ($request->has('best_seller')) {
            $validated['best_seller'] = $request->best_seller ? 1 : 0;
        }

        $product->update($validated);

        Cache::flush();

        return response()->json($product->load('category'));
    }

    // ============================================================
    // DELETE PRODUCT
    // ============================================================
    public function destroy(Product $product)
    {
        if ($product->image && Storage::exists('public/' . $product->image)) {
            Storage::delete('public/' . $product->image);
        }

        $product->delete();

        Cache::flush();

        return response()->json(['message' => 'Product deleted']);
    }

    // ============================================================
    // BEST SELLER API
    // ============================================================
    public function bestSeller()
    {
        $products = Product::where('best_seller', true)
            ->with('category')
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        return response()->json([
            'status'   => 'success',
            'count'    => $products->count(),
            'products' => $products,
        ]);
    }

    // ============================================================
    // DUPLICATE PRODUCT
    // ============================================================
    public function duplicate(Product $product)
    {
        $clone = $product->replicate();

        $clone->created_at = now();
        $clone->updated_at = now();

        $clone->product_code = $this->generateProductCode($product->subcategory);

        $clone->best_seller = 0;

        if ($product->image && Storage::exists('public/' . $product->image)) {
            $originalPath = storage_path('app/public/' . $product->image);
            $ext = pathinfo($product->image, PATHINFO_EXTENSION);

            $newName = 'products/' . Str::random(12) . '.' . $ext;
            $newPath = storage_path('app/public/' . $newName);

            if (@copy($originalPath, $newPath)) {
                $clone->image = $newName;
            }
        }

        $clone->save();

        Cache::flush();

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil diduplikasi',
            'product' => $clone->load('category'),
        ]);
    }
}
