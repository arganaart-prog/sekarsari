<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Bucket Bunga'],
            ['name' => 'Bunga Papan'],        // INI YANG PENTING — KATEGORI UTAMA ID = 2 / SESUAI URUTAN
            ['name' => 'Papan Duka'],
            ['name' => 'Papan Wedding'],
            ['name' => 'Papan Ulang Tahun'],
            ['name' => 'Congratulations'],
        ];

        foreach ($categories as $c) {
            Category::create($c);
        }
    }
}
