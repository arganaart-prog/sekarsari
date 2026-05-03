<?php

namespace App\Listeners;

use App\Events\ProductChanged;
use App\Services\CacheService;

class ClearProductCache
{
    public function __construct(private CacheService $cacheService) {}

    public function handle(ProductChanged $event): void
    {
        $this->cacheService->clearAllProductRelated();
    }
}
