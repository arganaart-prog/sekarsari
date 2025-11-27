<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'subcategory',
        'name',
        'product_code',
        'description',
        'price',
        'original_price',
        'promo_price',
        'image',
        'sort_order',
        'best_seller',
    ];

    protected $appends = ['image_url'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    /**
     * ==========================================
     * ⭐ GENERATE HARGA CORET OTOMATIS (FINAL)
     * ==========================================
     * - Jika original_price belum ada → isi berdasarkan price
     * - Jika promo_price belum ada → diskon random 10–30%
     * - KOMPATIBEL dengan generate massal & quick edit
     */
    public function generateDiscount(array $options = [])
    {
        $percent = $options['percent'] ?? null;
        $min = $options['min_percent'] ?? 10;
        $max = $options['max_percent'] ?? 30;
        $force = $options['force'] ?? false;

        // Jika original_price kosong atau dipaksa overwrite
        if ($force || !$this->original_price) {
            $this->original_price = $this->original_price ?: $this->price;
        }

        // Tentukan persentase: fix atau random
        if (!$percent) {
            $percent = rand($min, $max);
        }

        $base = $this->original_price ?: $this->price;
        $promo = round($base * (1 - ($percent / 100)));

        if ($promo >= $base) {
            $promo = $base - 1;
        }

        // Jika promo_price belum ada atau di-force
        if ($force || !$this->promo_price) {
            $this->promo_price = $promo;
        }

        $this->save();
        return $this;
    }
}
