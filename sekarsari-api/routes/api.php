<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| PUBLIC API ROUTES (no auth required)
|--------------------------------------------------------------------------
*/

// HOME PAGE API
Route::get('/home', [ProductController::class, 'home']);

// CATEGORIES (for navbar dropdown, etc.)
Route::get('/categories', [ProductController::class, 'categories']);
Route::get('/cities', [ProductController::class, 'cities']);
Route::get('/cities/{slug}', [ProductController::class, 'city']);

// BEST SELLER — must be above {id} route
Route::get('/products/best-seller', [ProductController::class, 'bestSeller']);

// PRODUCT LIST (filter + search + pagination)
Route::get('/products', [ProductController::class, 'index']);

// PRODUCT DETAIL — must be last GET route
Route::get('/products/{id}', [ProductController::class, 'show']);

// CATEGORY PAGE
Route::get('/category/{slug}', [ProductController::class, 'category']);

/*
|--------------------------------------------------------------------------
| PROTECTED API ROUTES (auth:sanctum required)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // PRODUCT CRUD
    Route::post('/products', [ProductController::class, 'store']);
    Route::post('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
    Route::post('/products/{product}/duplicate', [ProductController::class, 'duplicate']);
});
