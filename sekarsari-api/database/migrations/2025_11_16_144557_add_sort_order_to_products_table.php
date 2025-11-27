<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'sort_order')) {
                $table->integer('sort_order')->nullable()->after('product_code')->index();
            }
            if (!Schema::hasColumn('products', 'product_code')) {
                $table->string('product_code')->nullable()->after('subcategory');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
            // jangan otomatis drop product_code jika kamu butuh tetap ada
            if (Schema::hasColumn('products', 'product_code')) {
                $table->dropColumn('product_code');
            }
        });
    }
};
