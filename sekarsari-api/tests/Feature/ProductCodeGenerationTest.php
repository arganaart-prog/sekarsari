<?php

namespace Tests\Feature;

use App\Events\ProductChanged;
use App\Models\Category;
use App\Models\Subcategory;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ProductCodeGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_papan_products_get_sequential_codes_from_their_subcategory(): void
    {
        Event::fake([ProductChanged::class]);

        $category = Category::create(['name' => 'Bunga Papan']);
        $duka = Subcategory::create([
            'category_id' => $category->id,
            'name' => 'Duka Cita',
            'slug' => 'duka',
            'code_prefix' => 'PP-DK',
        ]);
        $wedding = Subcategory::create([
            'category_id' => $category->id,
            'name' => 'Wedding',
            'slug' => 'wedding',
            'code_prefix' => 'PP-WD',
        ]);
        $service = app(ProductService::class);

        $firstDukaProduct = $service->createProduct([
            'category_id' => $category->id,
            'subcategory_id' => $duka->id,
            'name' => 'Bunga Papan Duka Cita',
            'price' => 400000,
        ]);
        $secondDukaProduct = $service->createProduct([
            'category_id' => $category->id,
            'subcategory_id' => $duka->id,
            'name' => 'Bunga Papan Duka Cita Malang',
            'price' => 450000,
        ]);
        $weddingProduct = $service->createProduct([
            'category_id' => $category->id,
            'subcategory_id' => $wedding->id,
            'name' => 'Bunga Papan Wedding',
            'price' => 500000,
        ]);

        $this->assertSame('BPC-0001', $firstDukaProduct->product_code);
        $this->assertSame('BPC-0002', $secondDukaProduct->product_code);
        $this->assertSame('BPW-0001', $weddingProduct->product_code);
    }
}
