<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageService
{
    private const ALLOWED_DIRECTORIES = ['products', 'articles', 'testimonials', 'cities', 'hero-banners', 'categories', 'promo-categories'];

    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const MAX_BYTES = 8 * 1024 * 1024;
    private const PRODUCT_MAX_WIDTH = 1200;
    private const PRODUCT_INITIAL_QUALITY = 85;
    private const PRODUCT_MIN_QUALITY = 60;
    private const PRODUCT_TARGET_BYTES = 800 * 1024;

    /**
     * Upload file ke storage public.
     */
    public function upload(UploadedFile $file, string $directory = 'products'): string
    {
        $directory = $this->safeDirectory($directory);
        $extension = $this->validatedExtension($file);

        if ($directory === 'products' && $this->canOptimizeProductImages()) {
            return $this->uploadOptimizedProductImage($file, $directory);
        }

        $filename = Str::random(40) . '.' . $extension;

        return $file->storeAs($directory, $filename, 'public');
    }

    /**
     * Delete file dari storage.
     */
    public function delete(?string $path): void
    {
        if ($path && $this->isSafePath($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Duplicate image file.
     */
    public function duplicate(?string $sourcePath): ?string
    {
        if (!$sourcePath || !$this->isSafePath($sourcePath) || !Storage::disk('public')->exists($sourcePath)) {
            return null;
        }

        $ext     = pathinfo($sourcePath, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), array_values(self::ALLOWED_MIME_TYPES), true)) {
            return null;
        }

        $newName = 'products/' . Str::random(40) . '.' . strtolower($ext);

        if (Storage::disk('public')->copy($sourcePath, $newName)) {
            return $newName;
        }

        return null;
    }

    private function safeDirectory(string $directory): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');

        if (!in_array($directory, self::ALLOWED_DIRECTORIES, true)) {
            throw ValidationException::withMessages([
                'image' => 'Direktori upload tidak valid.',
            ]);
        }

        return $directory;
    }

    private function validatedExtension(UploadedFile $file): string
    {
        $mime = $file->getMimeType();

        if (!$file->isValid() || !$mime || !array_key_exists($mime, self::ALLOWED_MIME_TYPES)) {
            throw ValidationException::withMessages([
                'image' => 'File harus berupa gambar JPG, PNG, atau WebP yang valid.',
            ]);
        }

        if ($file->getSize() > self::MAX_BYTES) {
            throw ValidationException::withMessages([
                'image' => 'Ukuran gambar maksimal 8MB.',
            ]);
        }

        return self::ALLOWED_MIME_TYPES[$mime];
    }

    private function uploadOptimizedProductImage(UploadedFile $file, string $directory): string
    {
        [$source, $width, $height] = $this->createImageResource($file);
        $canvas = null;
        $path = $directory . '/' . Str::random(40) . '.webp';

        try {
            $canvas = $this->resizeIfNeeded($source, $width, $height);

            Storage::disk('public')->makeDirectory($directory);
            $absolutePath = Storage::disk('public')->path($path);
            $quality = self::PRODUCT_INITIAL_QUALITY;

            while (true) {
                if (!imagewebp($canvas, $absolutePath, $quality)) {
                    throw ValidationException::withMessages([
                        'image' => 'Gagal mengoptimasi gambar produk.',
                    ]);
                }

                clearstatcache(true, $absolutePath);
                $size = is_file($absolutePath) ? filesize($absolutePath) : 0;

                if ($size <= self::PRODUCT_TARGET_BYTES || $quality <= self::PRODUCT_MIN_QUALITY) {
                    break;
                }

                $quality -= 5;
            }

            return $path;
        } finally {
            if ($canvas && $canvas !== $source) {
                imagedestroy($canvas);
            }

            if ($source) {
                imagedestroy($source);
            }
        }
    }

    private function canOptimizeProductImages(): bool
    {
        $requiredFunctions = [
            'getimagesize',
            'imagecreatetruecolor',
            'imagecopyresampled',
            'imagealphablending',
            'imagesavealpha',
            'imagecolorallocatealpha',
            'imagefilledrectangle',
            'imagewebp',
            'imagedestroy',
        ];

        foreach ($requiredFunctions as $function) {
            if (!function_exists($function)) {
                return false;
            }
        }

        return true;
    }

    private function createImageResource(UploadedFile $file): array
    {
        $path = $file->getRealPath();
        $info = $path ? getimagesize($path) : false;

        if (!$path || !$info || empty($info[0]) || empty($info[1]) || empty($info['mime'])) {
            throw ValidationException::withMessages([
                'image' => 'Gambar produk tidak valid.',
            ]);
        }

        $creator = match ($info['mime']) {
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => null,
        };

        if (!$creator || !function_exists($creator)) {
            throw ValidationException::withMessages([
                'image' => 'Format gambar produk belum didukung oleh server.',
            ]);
        }

        $image = $creator($path);

        if (!$image) {
            throw ValidationException::withMessages([
                'image' => 'Gagal membaca gambar produk.',
            ]);
        }

        if (function_exists('imagepalettetotruecolor')) {
            imagepalettetotruecolor($image);
        }

        return [$image, (int) $info[0], (int) $info[1]];
    }

    private function resizeIfNeeded($source, int $width, int $height)
    {
        if ($width <= 0 || $height <= 0) {
            throw ValidationException::withMessages([
                'image' => 'Dimensi gambar produk tidak valid.',
            ]);
        }

        if ($width <= self::PRODUCT_MAX_WIDTH) {
            return $source;
        }

        $targetWidth = self::PRODUCT_MAX_WIDTH;
        $targetHeight = (int) round($height * ($targetWidth / $width));
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if (!$canvas) {
            throw ValidationException::withMessages([
                'image' => 'Gagal menyiapkan kanvas optimasi gambar.',
            ]);
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);

        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height
        );

        return $canvas;
    }

    private function isSafePath(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0") || str_contains($path, '\\')) {
            return false;
        }

        if (str_starts_with($path, '/') || preg_match('#(^|/)\.\.(/|$)#', $path)) {
            return false;
        }

        $directory = strtok($path, '/');
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($directory, self::ALLOWED_DIRECTORIES, true)
            && in_array($extension, array_values(self::ALLOWED_MIME_TYPES), true);
    }
}
