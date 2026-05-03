<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Subcategory;
use App\Events\CategoryChanged;

class CategoryService
{
    public function __construct(
        private CacheService $cacheService,
    ) {}

    /* ===============================================
     * READ
     * =============================================== */

    /**
     * Semua kategori + subcategories (for navbar, dropdowns, etc.)
     */
    public function getAllWithSubcategories()
    {
        return $this->cacheService->rememberCategories(function () {
            return Category::with('subcategories')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Semua kategori (tanpa sub, untuk dropdown simple)
     */
    public function getAll()
    {
        return Category::orderBy('sort_order')->orderBy('name')->get();
    }

    /**
     * Cari kategori berdasarkan slug
     */
    public function findBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)->first();
    }

    /* ===============================================
     * CATEGORY CRUD
     * =============================================== */

    public function createCategory(array $data): Category
    {
        $category = Category::create($data);

        event(new CategoryChanged($category));

        return $category;
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($data);

        event(new CategoryChanged($category));

        return $category;
    }

    public function deleteCategory(Category $category): void
    {
        $category->delete();

        event(new CategoryChanged($category));
    }

    /* ===============================================
     * SUBCATEGORY CRUD
     * =============================================== */

    public function createSubcategory(array $data): Subcategory
    {
        $subcategory = Subcategory::create($data);

        event(new CategoryChanged($subcategory->category));

        return $subcategory;
    }

    public function updateSubcategory(Subcategory $subcategory, array $data): Subcategory
    {
        $subcategory->update($data);

        event(new CategoryChanged($subcategory->category));

        return $subcategory;
    }

    public function deleteSubcategory(Subcategory $subcategory): void
    {
        $category = $subcategory->category;
        $subcategory->delete();

        event(new CategoryChanged($category));
    }
}
