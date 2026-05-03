<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            if (!Schema::hasColumn('cities', 'province_id')) {
                $table->string('province_id', 10)->nullable()->after('slug');
            }

            if (!Schema::hasColumn('cities', 'province_name')) {
                $table->string('province_name')->nullable()->after('province_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $dropColumns = [];

            if (Schema::hasColumn('cities', 'province_id')) {
                $dropColumns[] = 'province_id';
            }

            if (Schema::hasColumn('cities', 'province_name')) {
                $dropColumns[] = 'province_name';
            }

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
