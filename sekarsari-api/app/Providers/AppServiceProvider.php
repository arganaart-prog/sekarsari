<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\ProductChanged;
use App\Events\CategoryChanged;
use App\Listeners\ClearProductCache;
use App\Listeners\ClearCategoryCache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(ProductChanged::class, ClearProductCache::class);
        Event::listen(CategoryChanged::class, ClearCategoryCache::class);
    }
}
