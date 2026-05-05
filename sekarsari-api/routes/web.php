<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| STORAGE FILE SERVER (fix php artisan serve + Windows symlink)
|--------------------------------------------------------------------------
| PHP built-in server tidak bisa serve file melalui symlink di Windows.
| Route ini serve file dari storage/app/public secara langsung.
*/
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    $mime = mime_content_type($fullPath);

    return response()->file($fullPath, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*');

/*
|--------------------------------------------------------------------------
| PUBLIC / ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'));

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
Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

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
    */
    Route::post('/admin/products/regenerate-codes', [AdminController::class, 'regenerateCodes'])->name('admin.products.regenerateCodes');
});
