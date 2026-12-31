<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'slug',
        'product_code',
        'description',
        'short_description',
        'seo_title',
        'seo_description',
        'price',
        'original_price',
        'promo_price',
        'image',
        'image_alt',
        'sort_order',
        'best_seller',
        'show_in_promo',
        'status',
        'size',
        'flower_type',
        'additional_specs',
        'card_style',
    ];

    protected $appends = ['image_url'];

    protected $casts = [
        'price'          => 'decimal:2',
        'original_price' => 'decimal:2',
        'promo_price'    => 'decimal:2',
        'best_seller'    => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function cities()
    {
        return $this->belongsToMany(City::class)->withTimestamps();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }
}
