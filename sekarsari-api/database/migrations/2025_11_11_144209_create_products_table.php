<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi kategori
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade');

            // Subkategori untuk kategori "Papan Ucapan"
            $table->string('subcategory')->nullable();

            // Kode produk unik
            $table->string('product_code')->nullable()->unique();

            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2)->default(0);

            // Gambar
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
