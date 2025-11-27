<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ⭐ BEST SELLER API — WAJIB DI ATAS ROUTE {id}
Route::get('/products/best-seller', [ProductController::class, 'bestSeller']);
Route::post('/products/{product}/duplicate', [ProductController::class, 'duplicate']);

// PRODUCT CRUD
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::post('/products/{product}', [ProductController::class, 'update']);
Route::delete('/products/{product}', [ProductController::class, 'destroy']);

// PRODUCT DETAIL — HARUS DI BAWAH
Route::get('/products/{id}', [ProductController::class, 'show']);

// CATEGORY PAGE
Route::get('/category/{slug}', [ProductController::class, 'category']);

// HOME PAGE API
Route::get('/home', [ProductController::class, 'home']);
