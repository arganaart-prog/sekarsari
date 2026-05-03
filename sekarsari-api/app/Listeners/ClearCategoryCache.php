<?php

namespace App\Listeners;

use App\Events\CategoryChanged;
use App\Services\CacheService;

class ClearCategoryCache
{
    public function __construct(private CacheService $cacheService) {}

    public function handle(CategoryChanged $event): void
    {
        $this->cacheService->clearAllProductRelated();
    }
}
