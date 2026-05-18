<?php

namespace App\Models;

use App\Services\HtmlSanitizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'content',
        'image',
        'author',
        'read_time',
        'is_published',
    ];

    protected $appends = ['image_url'];

    public function getContentAttribute(?string $value): string
    {
        return app(HtmlSanitizer::class)->clean($value);
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) return null;
        
        // Jika sudah berupa URL (misal dari CDN atau luar), langsung kembalikan
        if (filter_var($this->image, FILTER_VALIDATE_URL) || str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return url('storage/' . $this->image);
    }
}
