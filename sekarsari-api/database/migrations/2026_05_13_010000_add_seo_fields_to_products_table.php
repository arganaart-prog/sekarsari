<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->text('short_description')->nullable()->after('description');
            $table->string('seo_title')->nullable()->after('short_description');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('image_alt')->nullable()->after('image');
            $table->string('status', 20)->default('active')->index()->after('best_seller');
        });

        DB::table('products')->orderBy('id')->chunkById(100, function ($products) {
            foreach ($products as $product) {
                $description = $this->plainText($product->description ?? '');
                $baseSlug = Str::slug($product->name ?: 'produk-sekarsari');
                $slug = $baseSlug ?: 'produk-sekarsari';
                $suffix = 1;

                while (DB::table('products')
                    ->where('slug', $slug)
                    ->where('id', '!=', $product->id)
                    ->exists()) {
                    $slug = $baseSlug . '-' . $suffix++;
                }

                DB::table('products')->where('id', $product->id)->update([
                    'slug' => $slug,
                    'short_description' => Str::limit($description, 160, ''),
                    'seo_title' => Str::limit(($product->name ?: 'Produk Bunga') . ' | Sekarsari Florist Malang', 60, ''),
                    'seo_description' => Str::limit($description ?: 'Pesan produk bunga di Sekarsari Florist Malang untuk berbagai kebutuhan acara dan ucapan.', 155, ''),
                    'image_alt' => ($product->name ?: 'Produk bunga') . ' Sekarsari Florist Malang',
                    'status' => 'active',
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'slug',
                'short_description',
                'seo_title',
                'seo_description',
                'image_alt',
                'status',
            ]);
        });
    }

    private function plainText(?string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value)));
    }
};
