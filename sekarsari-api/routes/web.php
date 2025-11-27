<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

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
| BEST SELLER TOGGLE
|--------------------------------------------------------------------------
*/
Route::post('/admin/products/{product}/toggle-best-seller',
    [AdminController::class, 'toggleBestSeller']
)->name('admin.products.toggleBestSeller');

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
    | ⭐ HARGA CORET SYSTEM (FINAL)
    |--------------------------------------------------------------------------
    */

    // Generate harga coret untuk 1 produk
    Route::post('/admin/products/{product}/generate-discount',
        [AdminController::class, 'generateDiscount']
    )->name('admin.products.generateDiscount');

    // Generate harga coret untuk semua produk
    Route::post('/admin/products/generate-all-discount',
        [AdminController::class, 'generateAllDiscount']
    )->name('admin.products.generateAllDiscount');

    // Quick Edit Harga Coret
    Route::post('/admin/products/{product}/update-discount',
        [AdminController::class, 'updateDiscount']
    )->name('admin.products.updateDiscount');

    // Reset semua harga coret
    Route::post('/admin/products/reset-all-discount',
        [AdminController::class, 'resetAllDiscount']
    )->name('admin.products.resetAllDiscount');
});
