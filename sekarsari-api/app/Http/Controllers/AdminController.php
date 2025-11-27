<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /* ---------------------------------------------
     * DASHBOARD
     * --------------------------------------------- */
    public function index(Request $request)
    {
        $query = Product::with('category')->orderBy('sort_order');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('product_code', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(20);
        $categories = Category::orderBy('name')->get();

        return view('admin.dashboard', compact('products', 'categories'));
    }

    /* ---------------------------------------------
     * CREATE PRODUCT
     * --------------------------------------------- */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory' => 'nullable|string',
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'original_price' => 'nullable|numeric',
            'promo_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // GENERATE AUTO PRODUCT CODE (NO DUPLICATE FOREVER)
        $validated['product_code'] = $this->generateProductCode(
            $validated['subcategory'],
            $validated['category_id']
        );

        // Best seller
        $validated['best_seller'] = $request->best_seller ? 1 : 0;

        Product::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan');
    }

    /* ---------------------------------------------
     * EDIT PRODUCT
     * --------------------------------------------- */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory' => 'nullable|string',
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'original_price' => 'nullable|numeric',
            'promo_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            if ($product->image && Storage::exists('public/'.$product->image)) {
                Storage::delete('public/'.$product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Best seller toggle
        $validated['best_seller'] = $request->best_seller ? 1 : 0;

        $product->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui');
    }

    /* ---------------------------------------------
     * DELETE PRODUCT
     * --------------------------------------------- */
    public function destroy(Product $product)
    {
        if ($product->image && Storage::exists('public/'.$product->image)) {
            Storage::delete('public/'.$product->image);
        }

        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus');
    }

    /* ---------------------------------------------
     * GENERATE PRODUCT CODE — FINAL NO DUPLICATE VERSION
     * --------------------------------------------- */
    private function generateProductCode($subcategory, $category_id)
    {
        // Prefix rules
        $prefix = match ($subcategory) {
            'duka'            => 'PP-DK',
            'wedding'         => 'PP-WD',
            'ulang-tahun'     => 'PP-UT',
            'congratulations' => 'PP-CG',
            default           => 'PRD'    // for non-bunga-papan
        };

        // Ambil produk terakhir berdasarkan prefix
        $lastProduct = Product::where('product_code', 'LIKE', $prefix . '-%')
            ->orderBy('product_code', 'desc')
            ->first();

        if ($lastProduct) {
            // Ambil angka terakhir
            $lastNumber = intval(substr($lastProduct->product_code, strrpos($lastProduct->product_code, '-') + 1));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /* ---------------------------------------------
     * BEST SELLER TOGGLE
     * --------------------------------------------- */
    public function toggleBestSeller(Product $product)
    {
        $product->best_seller = !$product->best_seller;
        $product->save();

        return response()->json([
            'status' => 'ok',
            'message' =>
                $product->best_seller
                ? 'Ditambahkan ke Best Seller'
                : 'Dihapus dari Best Seller',
            'best_seller' => $product->best_seller
        ]);
    }

    /* ---------------------------------------------
     * QUICK EDIT DISCOUNT
     * --------------------------------------------- */
    public function updateDiscount(Request $request, Product $product)
    {
        $product->original_price = $request->original_price ?: null;
        $product->promo_price = $request->promo_price ?: null;
        $product->price = $request->price ?: $product->price;

        $product->save();

        return response()->json([
            'status' => 'ok',
            'message' => 'Harga berhasil diperbarui!',
            'product' => $product
        ]);
    }

    /* ---------------------------------------------
     * RESET ALL DISCOUNT
     * --------------------------------------------- */
    public function resetAllDiscount()
    {
        Product::query()->update([
            'original_price' => null,
            'promo_price' => null
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Semua harga coret berhasil direset!'
        ]);
    }

    /* ---------------------------------------------
     * DUPLICATE PRODUCT (FULL FIX)
     * --------------------------------------------- */
    public function duplicate(Product $product)
    {
        $clone = $product->replicate();
        $clone->created_at = now();
        $clone->updated_at = now();

        // Get prefix from original product
        $parts = explode('-', $product->product_code);
        $prefix = $parts[0] . '-' . $parts[1];

        // Ambil kode terbesar existing
        $last = Product::where('product_code', 'LIKE', $prefix . '-%')
            ->orderBy('product_code', 'desc')
            ->first();

        $newNumber = $last
            ? intval(substr($last->product_code, strrpos($last->product_code, '-') + 1)) + 1
            : 1;

        $clone->product_code = $prefix . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        // Duplicate image
        if ($product->image && Storage::exists('public/'.$product->image)) {
            $original = storage_path('app/public/'.$product->image);
            $ext = pathinfo($product->image, PATHINFO_EXTENSION);

            $newName = 'products/' . Str::random(12) . '.' . $ext;
            $newPath = storage_path('app/public/' . $newName);

            if (@copy($original, $newPath)) {
                $clone->image = $newName;
            }
        }

        $clone->save();

        return response()->json([
            'status' => 'ok',
            'message' => 'Produk berhasil diduplikasi',
            'product' => $clone
        ]);
    }

    /* ---------------------------------------------
     * REORDER
     * --------------------------------------------- */
    public function reorder(Request $request)
    {
        foreach ($request->order as $item) {
            Product::where('id', $item['id'])
                ->update(['sort_order' => $item['position']]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Urutan berhasil disimpan'
        ]);
    }

    /* ---------------------------------------------
     * CATEGORY CRUD
     * --------------------------------------------- */
    public function categories()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        Category::create(['name' => $request->name]);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dibuat');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
    }
}
