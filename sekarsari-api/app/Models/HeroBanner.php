<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_slug',
        'badge',
        'headline',
        'description',
        'desktop_image',
        'mobile_image',
        'alt',
        'cta_primary_label',
        'cta_primary_href',
        'cta_primary_external',
        'cta_secondary_label',
        'cta_secondary_href',
        'cta_secondary_external',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'cta_primary_external' => 'boolean',
        'cta_secondary_external' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = ['desktop_image_url', 'mobile_image_url'];

    public function getDesktopImageUrlAttribute(): ?string
    {
        if (!$this->desktop_image) return null;
        if (str_starts_with($this->desktop_image, 'http') || str_starts_with($this->desktop_image, '/')) {
            return $this->desktop_image;
        }
        return url('storage/' . $this->desktop_image);
    }

    public function getMobileImageUrlAttribute(): ?string
    {
        if (!$this->mobile_image) return null;
        if (str_starts_with($this->mobile_image, 'http') || str_starts_with($this->mobile_image, '/')) {
            return $this->mobile_image;
        }
        return url('storage/' . $this->mobile_image);
    }
}
