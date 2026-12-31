<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC API ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['allowed.origin', 'throttle:api-read'])->group(function () {
    Route::get('/home', [ProductController::class, 'home']);
    Route::get('/hero-banners', [ProductController::class, 'heroBanners']);

    Route::get('/search', [ProductController::class, 'search']);
    Route::get('/categories', [ProductController::class, 'categories']);
    Route::get('/promo-categories', [ProductController::class, 'promoCategories']);
    Route::get('/promo-products', [ProductController::class, 'promoProducts']);
    Route::get('/cities', [ProductController::class, 'cities']);
    Route::get('/cities/{slug}', [ProductController::class, 'city'])->where('slug', '[A-Za-z0-9-]+');

    Route::get('/products/best-seller', [ProductController::class, 'bestSeller']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show'])->whereNumber('id');

    Route::get('/category/{slug}', [ProductController::class, 'category'])->where('slug', '[A-Za-z0-9-]+');

    Route::get('/testimonials', [\App\Http\Controllers\TestimonyController::class, 'index']);

    Route::get('/galleries', [\App\Http\Controllers\GalleryController::class, 'index']);

    Route::get('/articles', [\App\Http\Controllers\ArticleController::class, 'index']);
    Route::get('/articles/{slug}', [\App\Http\Controllers\ArticleController::class, 'show'])->where('slug', '[A-Za-z0-9-]+');
});

Route::get('/chat', [\App\Http\Controllers\ChatController::class, 'index'])
    ->middleware(['allowed.origin', 'throttle:chat-read']);

Route::post('/chat', [\App\Http\Controllers\ChatController::class, 'store'])
    ->middleware(['allowed.origin', 'throttle:chat-write']);
