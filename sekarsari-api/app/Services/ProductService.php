<?php

namespace App\Services;

use App\Models\Category;
use App\Models\City;
use App\Models\Product;
use App\Models\Subcategory;
use App\Events\ProductChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private CacheService $cacheService,
        private ImageService $imageService,
    ) {}

    /* ===============================================
     * LIST / SEARCH / FILTER
     * =============================================== */

    public function listProducts(array $filters)
    {
        $filters = $this->normalizeCatalogFilters($filters);
        $query = Product::active()->with(['category', 'subcategory', 'cities']);

        if (!empty($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        if (!empty($filters['subcategory'])) {
            $query->whereHas('subcategory', function ($q) use ($filters) {
                $q->where('slug', $filters['subcategory']);
            });
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('short_description', 'LIKE', "%{$search}%")
                  ->orWhere('seo_description', 'LIKE', "%{$search}%")
                  ->orWhere('product_code', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['promo'])) {
            $query->where('show_in_promo', true);
        }

        if (!empty($filters['limit']) && empty($filters['page'])) {
            $limit = max(1, min(40, (int) $filters['limit']));

            return $query->orderBy('created_at', 'desc')
                         ->limit($limit)
                         ->get();
        }

        $this->applyProductFilters($query, $filters);

        return $query->paginate(20);
    }

    /* ===============================================
     * HOME PAGE DATA
     * =============================================== */

    public function getHomeData()
    {
        return $this->cacheService->rememberHome(function () {

            $categories = Category::with('subcategories')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $result = [
                'categories' => $categories->map(fn($c) => [
                    'id'            => $c->id,
                    'name'          => $c->name,
                    'slug'          => $c->slug,
                    'icon'          => $c->icon,
                    'mobile_layout_type' => $c->mobile_layout_type ?? 'slider',
                    'subcategories' => $c->subcategories->map(fn($s) => [
                        'id'   => $s->id,
                        'name' => $s->name,
                        'slug' => $s->slug,
                    ]),
                ]),
                'products' => [],
            ];

            foreach ($categories as $cat) {
                // Sorting logic: Popularity first, then latest
                $queryBase = Product::active()->with(['category', 'subcategory', 'cities'])
                    ->where('category_id', $cat->id)
                    ->orderBy('views_count', 'desc')
                    ->orderBy('created_at', 'desc');

                $hasSubs = $cat->subcategories->isNotEmpty();
                $homeItemsLimit = str_contains(strtolower($cat->name), 'bunga papan') ? 12 : 10;

                if ($hasSubs) {
                    $allProducts = $queryBase->get();
                    $grouped = [];

                    foreach ($cat->subcategories as $sub) {
                        $grouped[] = [
                            'id'   => $sub->id,
                            'name' => $sub->name,
                            'slug' => $sub->slug,
                            'items' => $allProducts
                                ->where('subcategory_id', $sub->id)
                                ->take($homeItemsLimit)
                                ->values()
                                ->toArray()
                        ];
                    }

                    $result['products'][] = [
                        'id'            => $cat->id,
                        'type'          => 'subcategorized',
                        'name'          => $cat->name,
                        'slug'          => $cat->slug,
                        'mobile_layout_type' => $cat->mobile_layout_type ?? 'slider',
                        'subcategories' => $grouped,
                    ];
                } else {
                    $items = $queryBase->limit(10)->get()->toArray();

                    $result['products'][] = [
                        'id'    => $cat->id,
                        'type'  => 'regular',
                        'name'  => $cat->name,
                        'slug'  => $cat->slug,
                        'mobile_layout_type' => $cat->mobile_layout_type ?? 'slider',
                        'items' => $items,
                    ];
                }
            }

            return $result;
        });
    }

    public function getHomeDataByCity(string $citySlug)
    {
        return $this->cacheService->rememberHomeCity($citySlug, function () use ($citySlug) {
            $categories = Category::with('subcategories')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $result = [
                'categories' => $categories->map(fn($c) => [
                    'id'            => $c->id,
                    'name'          => $c->name,
                    'slug'          => $c->slug,
                    'icon'          => $c->icon,
                    'mobile_layout_type' => $c->mobile_layout_type ?? 'slider',
                    'subcategories' => $c->subcategories->map(fn($s) => [
                        'id'   => $s->id,
                        'name' => $s->name,
                        'slug' => $s->slug,
                    ]),
                ]),
                'products' => [],
            ];

            foreach ($categories as $cat) {
                // Sorting logic: Popularity first, then latest
                $queryBase = Product::active()->with(['category', 'subcategory', 'cities'])
                    ->where('category_id', $cat->id)
                    ->whereHas('cities', function($q) use ($citySlug) {
                        $q->where('slug', $citySlug);
                    })
                    ->orderBy('views_count', 'desc')
                    ->orderBy('created_at', 'desc');

                $hasSubs = $cat->subcategories->isNotEmpty();
                $homeItemsLimit = str_contains(strtolower($cat->name), 'bunga papan') ? 12 : 10;

                if ($hasSubs) {
                    $allProducts = $queryBase->get();
                    $grouped = [];

                    foreach ($cat->subcategories as $sub) {
                        $grouped[] = [
                            'id'   => $sub->id,
                            'name' => $sub->name,
                            'slug' => $sub->slug,
                            'items' => $allProducts
                                ->where('subcategory_id', $sub->id)
                                ->take($homeItemsLimit)
                                ->values()
                                ->toArray()
                        ];
                    }

                    $result['products'][] = [
                        'id'            => $cat->id,
                        'type'          => 'subcategorized',
                        'name'          => $cat->name,
                        'slug'          => $cat->slug,
                        'mobile_layout_type' => $cat->mobile_layout_type ?? 'slider',
                        'subcategories' => $grouped,
                    ];
                } else {
                    $items = $queryBase->limit(10)->get()->toArray();

                    $result['products'][] = [
                        'id'    => $cat->id,
                        'type'  => 'regular',
                        'name'  => $cat->name,
                        'slug'  => $cat->slug,
                        'mobile_layout_type' => $cat->mobile_layout_type ?? 'slider',
                        'items' => $items,
                    ];
                }
            }

            return $result;
        });
    }

    /* ===============================================
     * CATEGORY PAGE
     * =============================================== */

    public function getCategoryPage(string $slug, int $page = 1, ?string $sub = null, array $filters = [])
    {
        $filters = $this->normalizeCatalogFilters($filters);

        return $this->cacheService->rememberCategory($slug, $page, $sub, $filters, function () use ($slug, $sub, $filters) {

            $category = Category::where('slug', $slug)->first();

            if (!$category) {
                return ['found' => false, 'message' => 'Category not found'];
            }

            $hasSubs = $category->subcategories()->exists();
            $categorySectionLimit = str_contains(strtolower($category->name), 'bunga papan')
                || str_contains(strtolower($category->slug), 'papan')
                ? 12
                : 8;
            
            $sections = [];
            if (!$sub && $hasSubs && empty($filters['search'])) {
                foreach ($category->subcategories as $subcategory) {
                    $subQuery = Product::active()->with(['category', 'subcategory', 'cities'])
                        ->where('subcategory_id', $subcategory->id);
                    
                    $this->applyProductFilters($subQuery, $filters);
                    
                    $items = $subQuery->take($categorySectionLimit)->get()->toArray();
                    
                    if (!empty($items)) {
                        $sections[] = [
                            'id' => $subcategory->id,
                            'name' => $subcategory->name,
                            'slug' => $subcategory->slug,
                            'items' => $items
                        ];
                    }
                }
            }

            $query = Product::active()->with(['category', 'subcategory', 'cities'])
                ->where('category_id', $category->id);

            if ($sub && $hasSubs) {
                $foundSub = Subcategory::where('category_id', $category->id)
                    ->where('slug', $sub)
                    ->first();

                if ($foundSub) {
                    $query->where('subcategory_id', $foundSub->id);
                }
            }

            $this->applyProductFilters($query, $filters);

            // Generate dynamic FAQs based on city
            $cityName = $filters['city'] ? (City::where('slug', $filters['city'])->value('name') ?: ucfirst($filters['city'])) : 'Malang Raya';
            $faqs = [
                [
                    'q' => "Apakah bisa kirim {$category->name} di {$cityName} hari ini?",
                    'a' => "Ya, kami melayani pengiriman sameday untuk {$category->name} di {$cityName}. Pesanan sebelum jam 14:00 akan dikirim di hari yang sama."
                ],
                [
                    'q' => "Berapa biaya ongkos kirim ke {$cityName}?",
                    'a' => "Biaya ongkos kirim ke {$cityName} bervariasi tergantung jarak. Kami sering mengadakan promo gratis ongkir untuk area pusat kota."
                ],
                [
                    'q' => "Apakah saya akan menerima foto hasil rangkaian sebelum dikirim?",
                    'a' => "Tentu! Kami akan mengirimkan foto real-pict produk Anda sebelum kurir kami berangkat ke lokasi di {$cityName}."
                ]
            ];

            // Get some recommended products (excluding current category)
            $recQuery = Product::active()->with(['category', 'cities'])
                ->where('category_id', '!=', $category->id);
            
            if ($filters['city']) {
                $recQuery->whereHas('cities', function($q) use ($filters) {
                    $q->where('slug', $filters['city']);
                });
            }

            $recommended = $recQuery->inRandomOrder()
                ->take(4)
                ->get();

            return [
                'found'          => true,
                'type'           => $hasSubs ? 'subcategorized' : 'regular',
                'id'             => $category->id,
                'name'           => $category->name,
                'slug'           => $category->slug,
                'subfilter'      => $sub,
                'subcategories'  => $hasSubs
                    ? $category->subcategories->map(fn($s) => ['slug' => $s->slug, 'name' => $s->name])
                    : [],
                'sections'       => $sections,
                'faqs'           => $faqs,
                'recommended'    => $recommended,
                'filters'        => $filters,
                'products'       => $query->paginate(40),
            ];
        });
    }

    /* ===============================================
     * BEST SELLERS
     * =============================================== */

    public function getBestSellers()
    {
        return $this->cacheService->rememberBestSellers(function () {
            $products = Product::active()
                ->where('best_seller', true)
                ->with(['category', 'subcategory', 'cities'])
                ->orderBy('id', 'desc')
                ->take(8)
                ->get();

            return [
                'status'   => 'success',
                'count'    => $products->count(),
                'products' => $products,
            ];
        });
    }

    /* ===============================================
     * CITIES
     * =============================================== */

    public function getCities(bool $popularOnly = false)
    {
        return $this->cacheService->rememberCities($popularOnly, function () use ($popularOnly) {
            $query = City::where('is_active', true)
                ->withCount('products')
                ->orderByDesc('clicks_count')
                ->orderByDesc('is_popular')
                ->orderBy('name');

            if ($popularOnly) {
                $query->where('is_popular', true)->limit(6);
            }

            return [
                'cities' => $query->get(),
            ];
        });
    }

    public function getCityPage(string $slug, int $page = 1, array $filters = [])
    {
        $filters = $this->normalizeCatalogFilters($filters);

        return $this->cacheService->rememberCityDetail($slug, $page, $filters, function () use ($slug, $filters) {
            $city = City::where('slug', $slug)
                ->where('is_active', true)
                ->withCount('products')
                ->first();

            if (!$city) {
                return ['found' => false, 'message' => 'City not found'];
            }

            $query = Product::active()->with(['category', 'subcategory', 'cities'])
                ->whereHas('cities', function ($q) use ($city) {
                    $q->where('cities.id', $city->id);
                });

            $this->applyProductFilters($query, $filters);

            // FAQ khusus kota
            $faqs = [
                [
                    'q' => "Apakah Sekarsari Florist bisa kirim ke {$city->name}?",
                    'a' => "Ya, kami melayani pengiriman rangkaian bunga premium ke seluruh wilayah {$city->name} dan sekitarnya."
                ],
                [
                    'q' => "Berapa lama waktu pengiriman di {$city->name}?",
                    'a' => "Untuk area {$city->name}, kami melayani pengiriman sameday (3-5 jam) serta pengiriman terjadwal sesuai keinginan Anda."
                ],
                [
                    'q' => "Bagaimana cara memesan bunga di Sekarsari {$city->name}?",
                    'a' => "Anda bisa memesan langsung melalui website ini atau menghubungi WhatsApp admin kami yang stand-by 24 jam."
                ]
            ];

            // Recommended (produk dari kategori lain tapi tetap di kota tersebut)
            $recommended = Product::active()->with(['category', 'cities'])
                ->whereHas('cities', function ($q) use ($city) {
                    $q->where('cities.id', $city->id);
                })
                ->inRandomOrder()
                ->take(4)
                ->get();

            return [
                'found'        => true,
                'city'         => $city,
                'home_catalog' => $this->getHomeDataByCity($city->slug)['products'],
                'best_sellers' => Product::active()
                    ->where('best_seller', true)
                    ->whereHas('cities', fn($q) => $q->where('cities.id', $city->id))
                    ->take(8)
                    ->get(),
                'products'     => $query->paginate(40),
                'faqs'         => $faqs,
                'recommended'  => $recommended,
                'filters'      => $filters,
            ];
        });
    }

    private function normalizeCatalogFilters(array $filters): array
    {
        $sort = $filters['sort'] ?? 'latest';
        $allowedSorts = ['latest', 'price_asc', 'price_desc', 'name_asc'];
        $slugPattern = '/^[A-Za-z0-9-]+$/';

        $slugValue = function (string $key) use ($filters, $slugPattern): string {
            $value = trim((string) ($filters[$key] ?? ''));

            return preg_match($slugPattern, $value) ? $value : '';
        };

        return [
            'category' => $slugValue('category'),
            'subcategory' => $slugValue('subcategory'),
            'search' => str_replace(['%', '_'], ['\\%', '\\_'], mb_substr(trim(strip_tags((string) ($filters['search'] ?? ''))), 0, 80)),
            'sort' => in_array($sort, $allowedSorts, true) ? $sort : 'latest',
            'city' => $slugValue('city'),
            'promo' => filter_var($filters['promo'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'limit' => isset($filters['limit']) ? max(1, min(40, (int) $filters['limit'])) : null,
            'page' => isset($filters['page']) ? max(1, min(1000, (int) $filters['page'])) : null,
        ];
    }

    private function applyProductFilters($query, array $filters): void
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('short_description', 'LIKE', "%{$search}%")
                  ->orWhere('seo_description', 'LIKE', "%{$search}%")
                  ->orWhere('product_code', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['city'])) {
            $citySlug = $filters['city'];
            $query->whereHas('cities', function ($q) use ($citySlug) {
                $q->where('cities.slug', $citySlug);
            });
        }

        match ($filters['sort'] ?? 'latest') {
            'price_asc' => $query->orderByRaw('COALESCE(promo_price, price) ASC')->orderBy('id', 'desc'),
            'price_desc' => $query->orderByRaw('COALESCE(promo_price, price) DESC')->orderBy('id', 'desc'),
            'name_asc' => $query->orderBy('name')->orderBy('id', 'desc'),
            default => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };
    }

    /* ===============================================
     * SHOW
     * =============================================== */

    public function show(int $id)
    {
        $product = Product::active()->with(['category', 'subcategory', 'cities'])->findOrFail($id);
        
        // Non-blocking increment
        $product->increment('views_count');

        // Fetch Related Products
        $related = Product::active()->with(['category', 'cities'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->take(4)
            ->get();
        
        return [
            'product' => $product,
            'related' => $related
        ];
    }

    /* ===============================================
     * CREATE
     * =============================================== */

    public function createProduct(array $data, $imageFile = null): Product
    {
        $cityIds = $data['city_ids'] ?? [];
        unset($data['city_ids']);

        if ($imageFile) {
            $data['image'] = $this->imageService->upload($imageFile);
        }

        $data['product_code'] = $this->generateProductCode(
            (int) $data['category_id'],
            isset($data['subcategory_id']) ? (int) $data['subcategory_id'] : null
        );
        $data['best_seller']   = !empty($data['best_seller']) ? 1 : 0;
        $data['show_in_promo'] = !empty($data['show_in_promo']) ? 1 : 0;
        $data['card_style']    = Category::where('id', $data['category_id'])->value('card_style') ?: 'standard';
        $data = $this->prepareSeoFields($data);

        $this->syncProductAutoIncrement();
        $product = Product::create($data);
        $product->cities()->sync($cityIds);

        event(new ProductChanged($product));

        return $product->load(['category', 'subcategory', 'cities']);
    }

    /* ===============================================
     * UPDATE
     * =============================================== */

    public function updateProduct(Product $product, array $data, $imageFile = null): Product
    {
        $syncCities = array_key_exists('city_ids', $data);
        $cityIds = $data['city_ids'] ?? [];
        unset($data['city_ids']);
        $oldImage = null;

        if ($imageFile) {
            $oldImage = $product->image;
            $data['image'] = $this->imageService->upload($imageFile);
        }

        if (array_key_exists('best_seller', $data)) {
            $data['best_seller'] = !empty($data['best_seller']) ? 1 : 0;
        }
        if (array_key_exists('show_in_promo', $data)) {
            $data['show_in_promo'] = !empty($data['show_in_promo']) ? 1 : 0;
        } elseif (!array_key_exists('show_in_promo', $data) && request()->has('_token') && !request()->isMethod('PATCH')) {
            $data['show_in_promo'] = 0;
        }

        if (!empty($data['category_id'])) {
            $data['card_style'] = Category::where('id', $data['category_id'])->value('card_style') ?: 'standard';
        }

        $data = $this->prepareSeoFields($data, $product);

        $product->update($data);
        if ($syncCities) {
            $product->cities()->sync($cityIds);
        }

        if ($oldImage && $oldImage !== $product->image) {
            $this->imageService->delete($oldImage);
        }

        event(new ProductChanged($product));

        return $product->load(['category', 'subcategory', 'cities']);
    }

    /* ===============================================
     * DELETE
     * =============================================== */

    public function deleteProduct(Product $product): void
    {
        $this->imageService->delete($product->image);
        $product->delete();
        $this->syncProductAutoIncrement();

        event(new ProductChanged($product));
    }

    /* ===============================================
     * DUPLICATE
     * =============================================== */

    public function duplicateProduct(Product $product): Product
    {
        $clone = $product->replicate();
        $clone->created_at   = now();
        $clone->updated_at   = now();
        $cloneCityIds = $product->cities()->pluck('cities.id')->all();
        $clone->product_code = $this->generateProductCode($product->category_id, $product->subcategory_id);
        $clone->best_seller  = false;
        $clone->status       = 'active';
        $clone->image        = $this->imageService->duplicate($product->image);
        $clone->slug         = $this->uniqueSlug($product->name, null);

        $this->syncProductAutoIncrement();
        $clone->save();
        $clone->cities()->sync($product->cities()->pluck('cities.id')->all());

        event(new ProductChanged($clone));

        return $clone->load(['category', 'subcategory', 'cities']);
    }

    private function syncProductAutoIncrement(): void
    {
        if (DB::getDriverName() === 'mysql' && DB::transactionLevel() === 0) {
            $maxId = (int) (Product::max('id') ?? 0);
            $nextId = $maxId + 1;
            DB::statement("ALTER TABLE products AUTO_INCREMENT = {$nextId}");
        }
    }

    /* ===============================================
     * TOGGLE BEST SELLER
     * =============================================== */

    public function toggleBestSeller(Product $product): Product
    {
        $product->best_seller = !$product->best_seller;
        $product->save();

        event(new ProductChanged($product));

        return $product;
    }

    private function prepareSeoFields(array $data, ?Product $product = null): array
    {
        $name = trim((string) ($data['name'] ?? $product?->name ?? 'Produk Bunga Sekarsari Florist Malang'));
        $description = $this->plainText($data['description'] ?? $product?->description ?? '');

        if (array_key_exists('slug', $data) || !$product || empty($product->slug)) {
            $data['slug'] = $this->uniqueSlug($data['slug'] ?? $name, $product?->id);
        }

        if (empty($data['short_description'])) {
            $data['short_description'] = Str::limit($description, 160, '');
        }

        if (empty($data['seo_title'])) {
            $data['seo_title'] = Str::limit($name . ' | Sekarsari Florist Malang', 60, '');
        }

        if (empty($data['seo_description'])) {
            $fallback = "Pesan {$name} di Sekarsari Florist Malang. Pengiriman di Malang Raya. Hubungi admin untuk cek jadwal dan ongkir.";
            $data['seo_description'] = Str::limit($description ?: $fallback, 155, '');
        }

        if (empty($data['image_alt'])) {
            $data['image_alt'] = "{$name} Sekarsari Florist Malang";
        }

        $data['status'] = in_array(($data['status'] ?? $product?->status ?? 'active'), ['active', 'inactive'], true)
            ? ($data['status'] ?? $product?->status ?? 'active')
            : 'active';

        return $data;
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value) ?: 'produk-sekarsari';
        $slug = $baseSlug;
        $suffix = 1;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        return $slug;
    }

    private function plainText(?string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value)));
    }

    /* ===============================================
     * GENERATE PRODUCT CODE
     * =============================================== */

    public function generateProductCode(?int $categoryId, ?int $subcategoryId = null): string
    {
        $subcategory = $subcategoryId
            ? Subcategory::with('category')->find($subcategoryId)
            : null;
        $category = $categoryId
            ? Category::find($categoryId)
            : $subcategory?->category;

        if ($subcategory && $category && (int) $subcategory->category_id !== (int) $category->id) {
            $subcategory = null;
        }

        $fullPrefix = $this->buildProductCodePrefix($category, $subcategory);
        $highestSequence = Product::where('product_code', 'LIKE', $fullPrefix . '-%')
            ->pluck('product_code')
            ->reduce(function (int $highest, string $code) use ($fullPrefix): int {
                if (preg_match('/^' . preg_quote($fullPrefix, '/') . '-([0-9]+)$/', $code, $matches)) {
                    return max($highest, (int) $matches[1]);
                }

                return $highest;
            }, 0);

        return $fullPrefix . '-' . str_pad((string) ($highestSequence + 1), 4, '0', STR_PAD_LEFT);
    }

    private function buildProductCodePrefix(?Category $category, ?Subcategory $subcategory): string
    {
        if (!$category) {
            return 'PRD';
        }

        $categorySlug = Str::slug($category->name);
        $subcategorySlug = $subcategory ? Str::slug($subcategory->slug ?: $subcategory->name) : '';

        if ($subcategory && str_contains($categorySlug, 'bunga-papan')) {
            $bungaPapanPrefixes = [
                'duka' => 'BPC',
                'duka-cita' => 'BPC',
                'wedding' => 'BPW',
                'pernikahan' => 'BPW',
                'congratulations' => 'BPG',
                'ulang-tahun' => 'BPU',
            ];

            if (isset($bungaPapanPrefixes[$subcategorySlug])) {
                return $bungaPapanPrefixes[$subcategorySlug];
            }

            $legacyPrefixes = [
                'PP-DK' => 'BPC',
                'PP-WD' => 'BPW',
                'PP-CG' => 'BPG',
                'PP-UT' => 'BPU',
            ];
            $legacyPrefix = strtoupper((string) $subcategory->code_prefix);

            if (isset($legacyPrefixes[$legacyPrefix])) {
                return $legacyPrefixes[$legacyPrefix];
            }
        }

        $categoryPrefix = $this->nameCode($category->name, 3);
        $subcategoryPrefix = $subcategory ? $this->nameCode($subcategory->name, 2) : '';
        $prefix = $categoryPrefix . $subcategoryPrefix;

        return $prefix !== '' ? $prefix : 'PRD';
    }

    private function nameCode(string $name, int $maxLength): string
    {
        $normalized = trim(preg_replace('/[^A-Za-z0-9 ]/', ' ', Str::ascii($name)) ?? '');
        $words = preg_split('/\s+/', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) === 1) {
            return strtoupper(substr($words[0], 0, $maxLength));
        }

        return strtoupper(substr(implode('', array_map(
            static fn (string $word): string => substr($word, 0, 1),
            $words
        )), 0, $maxLength));
    }

    /* ===============================================
     * GENERATE DISCOUNT (harga coret)
     * =============================================== */

    public function generateDiscount(Product $product, array $options = []): Product
    {
        $percent = $options['percent'] ?? null;
        $min     = $options['min_percent'] ?? 10;
        $max     = $options['max_percent'] ?? 30;
        $force   = $options['force'] ?? false;

        if ($force || !$product->original_price) {
            $product->original_price = $product->original_price ?: $product->price;
        }

        if (!$percent) {
            $percent = rand($min, $max);
        }

        $base  = $product->original_price ?: $product->price;
        $promo = round($base * (1 - ($percent / 100)));

        if ($promo >= $base) {
            $promo = $base - 1;
        }

        if ($force || !$product->promo_price) {
            $product->promo_price = $promo;
        }

        $product->save();

        event(new ProductChanged($product));

        return $product;
    }

    /* ===============================================
     * REORDER
     * =============================================== */

    public function reorder(array $order): void
    {
        foreach ($order as $item) {
            Product::where('id', (int) $item['id'])
                ->update(['sort_order' => (int) $item['position']]);
        }

        event(new ProductChanged(new Product()));
    }

    /* ===============================================
     * BULK DISCOUNT
     * =============================================== */

    public function generateAllDiscount(array $options = []): int
    {
        $products = Product::all();
        $count    = 0;

        foreach ($products as $product) {
            $this->generateDiscount($product, $options);
            $count++;
        }

        return $count;
    }

    public function resetAllDiscount(): void
    {
        Product::query()->update([
            'original_price' => null,
            'promo_price'    => null,
        ]);

        event(new ProductChanged(new Product()));
    }
}
