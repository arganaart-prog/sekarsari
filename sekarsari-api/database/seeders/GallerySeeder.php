<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Define source and destination directories
        $frontendGalleryDir = 'd:/Users/project/xampp/htdocs/sekarsari/sekarsari-frontend/public/images/gallery';
        $backendStorageDir = storage_path('app/public/gallery');

        // Create backend storage directory if it doesn't exist
        if (!File::exists($backendStorageDir)) {
            File::makeDirectory($backendStorageDir, 0755, true);
        }

        // 2. Initial gallery items data
        $initialGalleryItems = [
            ['id' => 1, 'category' => 'Buket Premium', 'title' => 'Rangkaian Mawar Merah Klasik'],
            ['id' => 2, 'category' => 'Bunga Papan', 'title' => 'Selamat & Sukses Grand Opening'],
            ['id' => 3, 'category' => 'Bunga Meja', 'title' => 'Rangkaian Tulip & Lily Elegan'],
            ['id' => 4, 'category' => 'Buket Premium', 'title' => 'White Rose & Baby Breath Bouquet'],
            ['id' => 5, 'category' => 'Duka Cita', 'title' => 'Kondolensi Lily Putih Agung'],
            ['id' => 6, 'category' => 'Buket Premium', 'title' => 'Rustic Dried Flower Arrangement'],
            ['id' => 7, 'category' => 'Bunga Meja', 'title' => 'Elegant Orchids & Hydrangeas'],
            ['id' => 8, 'category' => 'Bunga Papan', 'title' => 'Selamat Pernikahan Mewah'],
            ['id' => 9, 'category' => 'Buket Premium', 'title' => 'Sweet Pink Peony Bouquet'],
            ['id' => 10, 'category' => 'Duka Cita', 'title' => 'Kondolensi Simpati Tulus'],
            ['id' => 11, 'category' => 'Bunga Meja', 'title' => 'Modern Bloom Box Arrangement'],
            ['id' => 12, 'category' => 'Buket Premium', 'title' => 'Sunflowers & Gerberas Cheer'],
            ['id' => 13, 'category' => 'Bunga Papan', 'title' => 'Dirgahayu & Sukses Perusahaan'],
            ['id' => 14, 'category' => 'Duka Cita', 'title' => 'Ungkapan Bela Sungkawa Premium'],
            ['id' => 15, 'category' => 'Buket Premium', 'title' => 'Classic Red Rose & Eucalyptus'],
            ['id' => 16, 'category' => 'Bunga Meja', 'title' => 'Preserved Bloom Box Collection'],
            ['id' => 17, 'category' => 'Buket Premium', 'title' => 'Warm Pastels Mixed Bouquet'],
            ['id' => 18, 'category' => 'Bunga Papan', 'title' => 'Happy Wedding Rose Cascade'],
            ['id' => 19, 'category' => 'Bunga Meja', 'title' => 'Spring Vibrant Table Decor'],
            ['id' => 20, 'category' => 'Duka Cita', 'title' => 'Standing Flower White & Gold']
        ];

        // 3. Clear existing galleries
        Gallery::truncate();

        // 4. Copy each file and insert database record
        foreach ($initialGalleryItems as $item) {
            $filename = "gallery-{$item['id']}.jpeg";
            $sourceFile = $frontendGalleryDir . '/' . $filename;
            $destFile = $backendStorageDir . '/' . $filename;

            // Copy file if it exists in the frontend public directory
            if (File::exists($sourceFile)) {
                File::copy($sourceFile, $destFile);
            }

            // Create record in database
            Gallery::create([
                'title' => $item['title'],
                'category' => $item['category'],
                'image' => "gallery/{$filename}"
            ]);
        }
    }
}
