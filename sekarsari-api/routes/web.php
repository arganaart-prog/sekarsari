<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StorageController;

/*
|--------------------------------------------------------------------------
| STORAGE FILE SERVER (fix php artisan serve + Windows symlink)
|--------------------------------------------------------------------------
| PHP built-in server tidak bisa serve file melalui symlink di Windows.
| Route ini serve file dari storage/app/public secara langsung.
*/
Route::get('/storage/{path}', [StorageController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.local');

/*
|--------------------------------------------------------------------------
| PUBLIC / ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('admin.login'));

/*
|--------------------------------------------------------------------------
| LOGIN ALIAS
|--------------------------------------------------------------------------
*/
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->middleware('throttle:admin-login')->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    /* DASHBOARD */
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | PRODUCT CRUD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/products/create', [AdminController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products/store', [AdminController::class, 'store'])->name('admin.products.store');

    Route::get('/admin/products/{product}/edit', [AdminController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}/update', [AdminController::class, 'update'])->name('admin.products.update');

    Route::delete('/admin/products/{product}/delete', [AdminController::class, 'destroy'])->name('admin.products.destroy');

    /*
    |--------------------------------------------------------------------------
    | BULK CREATE
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/products/bulk-create', [AdminController::class, 'bulkCreate'])->name('admin.products.bulk');
    Route::post('/admin/products/bulk-store', [AdminController::class, 'bulkStore'])->name('admin.products.bulkStore');

    /*
    |--------------------------------------------------------------------------
    | DUPLICATE PRODUCT
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/products/{product}/duplicate', [AdminController::class, 'duplicate'])->name('admin.products.duplicate');

    /*
    |--------------------------------------------------------------------------
    | BEST SELLER TOGGLE (FIXED: now inside auth middleware)
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/products/{product}/toggle-best-seller', [AdminController::class, 'toggleBestSeller'])->name('admin.products.toggleBestSeller');

    /*
    |--------------------------------------------------------------------------
    | DRAG & SORT ORDER
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/products/reorder', [AdminController::class, 'reorder'])->name('admin.products.reorder');

    /*
    |--------------------------------------------------------------------------
    | CATEGORY CRUD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/admin/categories/store', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::put('/admin/categories/{category}/update', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}/delete', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');

    /*
    |--------------------------------------------------------------------------
    | CITY CRUD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/cities', [AdminController::class, 'citiesPage'])->name('admin.cities');
    Route::post('/admin/cities/store', [AdminController::class, 'storeCity'])->name('admin.cities.store');
    Route::put('/admin/cities/{city}/update', [AdminController::class, 'updateCity'])->name('admin.cities.update');
    Route::delete('/admin/cities/{city}/delete', [AdminController::class, 'destroyCity'])->name('admin.cities.destroy');

    /*
    |--------------------------------------------------------------------------
    | SIZE CRUD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/sizes', [AdminController::class, 'sizesPage'])->name('admin.sizes');
    Route::post('/admin/sizes/store', [AdminController::class, 'storeSize'])->name('admin.sizes.store');
    Route::put('/admin/sizes/{size}/update', [AdminController::class, 'updateSize'])->name('admin.sizes.update');
    Route::delete('/admin/sizes/{size}/delete', [AdminController::class, 'destroySize'])->name('admin.sizes.destroy');

    /*
    |--------------------------------------------------------------------------
    | HERO BANNER CRUD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/hero-banners', [AdminController::class, 'heroBannersPage'])->name('admin.heroBanners');
    Route::post('/admin/hero-banners/store', [AdminController::class, 'storeHeroBanner'])->name('admin.heroBanners.store');
    Route::put('/admin/hero-banners/{heroBanner}/update', [AdminController::class, 'updateHeroBanner'])->name('admin.heroBanners.update');
    Route::delete('/admin/hero-banners/{heroBanner}/delete', [AdminController::class, 'destroyHeroBanner'])->name('admin.heroBanners.destroy');
    Route::post('/admin/hero-banners/ai-chat', [\App\Http\Controllers\AIController::class, 'generateBannerPrompt'])->middleware('throttle:admin-ai')->name('admin.heroBanners.aiChat');

    /*
    |--------------------------------------------------------------------------
    | SUBCATEGORY CRUD (NEW)
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/subcategories/store', [AdminController::class, 'storeSubcategory'])->name('admin.subcategories.store');
    Route::put('/admin/subcategories/{subcategory}/update', [AdminController::class, 'updateSubcategory'])->name('admin.subcategories.update');
    Route::delete('/admin/subcategories/{subcategory}/delete', [AdminController::class, 'destroySubcategory'])->name('admin.subcategories.destroy');

    /*
    |--------------------------------------------------------------------------
    | HARGA CORET SYSTEM
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/products/{product}/generate-discount', [AdminController::class, 'generateDiscount'])->name('admin.products.generateDiscount');
    Route::post('/admin/products/generate-all-discount', [AdminController::class, 'generateAllDiscount'])->name('admin.products.generateAllDiscount');
    Route::post('/admin/products/{product}/update-discount', [AdminController::class, 'updateDiscount'])->name('admin.products.updateDiscount');
    Route::post('/admin/products/reset-all-discount', [AdminController::class, 'resetAllDiscount'])->name('admin.products.resetAllDiscount');

    /*
    |--------------------------------------------------------------------------
    | REGENERATE ALL PRODUCT CODES
    |--------------------------------------------------------------------------
    |*/
    Route::post('/admin/products/regenerate-codes', [AdminController::class, 'regenerateCodes'])->name('admin.products.regenerateCodes');

    /*
    |--------------------------------------------------------------------------
    | TESTIMONY CRUD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/testimonials', [\App\Http\Controllers\AdminTestimonyController::class, 'index'])->name('admin.testimonials.index');
    Route::get('/admin/testimonials/create', [\App\Http\Controllers\AdminTestimonyController::class, 'create'])->name('admin.testimonials.create');
    Route::post('/admin/testimonials/store', [\App\Http\Controllers\AdminTestimonyController::class, 'store'])->name('admin.testimonials.store');
    Route::get('/admin/testimonials/{testimony}/edit', [\App\Http\Controllers\AdminTestimonyController::class, 'edit'])->name('admin.testimonials.edit');
    Route::put('/admin/testimonials/{testimony}/update', [\App\Http\Controllers\AdminTestimonyController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/admin/testimonials/{testimony}/delete', [\App\Http\Controllers\AdminTestimonyController::class, 'destroy'])->name('admin.testimonials.destroy');

    /* GALLERY CRUD */
    Route::get('/admin/galleries', [\App\Http\Controllers\AdminGalleryController::class, 'index'])->name('admin.galleries.index');
    Route::get('/admin/galleries/create', [\App\Http\Controllers\AdminGalleryController::class, 'create'])->name('admin.galleries.create');
    Route::post('/admin/galleries/store', [\App\Http\Controllers\AdminGalleryController::class, 'store'])->name('admin.galleries.store');
    Route::get('/admin/galleries/{gallery}/edit', [\App\Http\Controllers\AdminGalleryController::class, 'edit'])->name('admin.galleries.edit');
    Route::put('/admin/galleries/{gallery}/update', [\App\Http\Controllers\AdminGalleryController::class, 'update'])->name('admin.galleries.update');
    Route::delete('/admin/galleries/{gallery}/delete', [\App\Http\Controllers\AdminGalleryController::class, 'destroy'])->name('admin.galleries.destroy');

    /*
    |--------------------------------------------------------------------------
    | ARTICLE CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/products/generate-from-image', [\App\Http\Controllers\AIController::class, 'generateFromImage'])->middleware('throttle:admin-ai')->name('admin.products.generateFromImage');
    Route::post('/admin/articles/generate', [\App\Http\Controllers\AIController::class, 'generateArticle'])->middleware('throttle:admin-ai')->name('admin.articles.generate');
    Route::get('/admin/articles', [\App\Http\Controllers\AdminArticleController::class, 'index'])->name('admin.articles.index');
    Route::get('/admin/articles/create', [\App\Http\Controllers\AdminArticleController::class, 'create'])->name('admin.articles.create');
    Route::post('/admin/articles/store', [\App\Http\Controllers\AdminArticleController::class, 'store'])->name('admin.articles.store');
    Route::get('/admin/articles/{article}/edit', [\App\Http\Controllers\AdminArticleController::class, 'edit'])->name('admin.articles.edit');
    Route::put('/admin/articles/{article}/update', [\App\Http\Controllers\AdminArticleController::class, 'update'])->name('admin.articles.update');
    Route::delete('/admin/articles/{article}/delete', [\App\Http\Controllers\AdminArticleController::class, 'destroy'])->name('admin.articles.destroy');

    /* CHAT MANAGEMENT */
    Route::get('/admin/chats', function() {
        return view('admin.chats.index');
    })->name('admin.chats.index');
    
    // Admin Chat API (Web based auth)
    Route::get('/admin/api/chats', [\App\Http\Controllers\AdminChatController::class, 'index'])->name('admin.api.chats.index');
    Route::get('/admin/api/chats/{sessionId}', [\App\Http\Controllers\AdminChatController::class, 'show'])->where('sessionId', '[A-Za-z0-9_-]+')->name('admin.api.chats.show');
    Route::post('/admin/api/chats', [\App\Http\Controllers\AdminChatController::class, 'store'])->name('admin.api.chats.store');
});
