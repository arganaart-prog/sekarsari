<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add subcategory_id column
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('subcategory_id')->nullable()->after('category_id');
        });

        // Step 2: Find "Bunga Papan" category and migrate existing string subcategories
        $papanCategory = DB::table('categories')
            ->whereRaw('LOWER(name) LIKE ?', ['%papan%'])
            ->first();

        if ($papanCategory) {
            $subcategoryMap = [
                'duka'            => ['name' => 'Duka Cita',        'code_prefix' => 'PP-DK'],
                'wedding'         => ['name' => 'Wedding',          'code_prefix' => 'PP-WD'],
                'congratulations' => ['name' => 'Congratulations',  'code_prefix' => 'PP-CG'],
                'ulang-tahun'     => ['name' => 'Ulang Tahun',      'code_prefix' => 'PP-UT'],
            ];

            foreach ($subcategoryMap as $slug => $data) {
                // Check if any products use this subcategory string
                $exists = DB::table('products')
                    ->where('category_id', $papanCategory->id)
                    ->whereRaw('LOWER(TRIM(subcategory)) = ?', [$slug])
                    ->exists();

                // Create subcategory record (even if no products yet — user might need it)
                $subId = DB::table('subcategories')->insertGetId([
                    'category_id'  => $papanCategory->id,
                    'name'         => $data['name'],
                    'slug'         => $slug,
                    'code_prefix'  => $data['code_prefix'],
                    'sort_order'   => 0,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                // Map products with this subcategory string
                DB::table('products')
                    ->where('category_id', $papanCategory->id)
                    ->whereRaw('LOWER(TRIM(subcategory)) = ?', [$slug])
                    ->update(['subcategory_id' => $subId]);
            }
        }

        // Step 3: Add foreign key constraint
        Schema::table('products', function (Blueprint $table) {
            $table->foreign('subcategory_id')
                  ->references('id')
                  ->on('subcategories')
                  ->onDelete('set null');
        });

        // Step 4: Drop old string column
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('subcategory');
        });
    }

    public function down(): void
    {
        // Re-add string column
        Schema::table('products', function (Blueprint $table) {
            $table->string('subcategory')->nullable()->after('category_id');
        });

        // Map back subcategory_id → string
        $subcategories = DB::table('subcategories')->get();
        foreach ($subcategories as $sub) {
            DB::table('products')
                ->where('subcategory_id', $sub->id)
                ->update(['subcategory' => $sub->slug]);
        }

        // Drop FK and column
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id']);
            $table->dropColumn('subcategory_id');
        });
    }
};
