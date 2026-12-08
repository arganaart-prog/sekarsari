<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_banners', function (Blueprint $table) {
            $table->id();
            $table->string('city_slug')->nullable()->index();
            $table->string('badge')->nullable();
            $table->string('headline');
            $table->text('description')->nullable();
            $table->string('desktop_image')->nullable();
            $table->string('mobile_image')->nullable();
            $table->string('alt')->nullable();
            $table->string('cta_primary_label')->nullable();
            $table->string('cta_primary_href')->nullable();
            $table->boolean('cta_primary_external')->default(false);
            $table->string('cta_secondary_label')->nullable();
            $table->string('cta_secondary_href')->nullable();
            $table->boolean('cta_secondary_external')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_banners');
    }
};
