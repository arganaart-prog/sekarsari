<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Upload file ke storage public.
     */
    public function upload(UploadedFile $file, string $directory = 'products'): string
    {
        return $file->store($directory, 'public');
    }

    /**
     * Delete file dari storage.
     */
    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Duplicate image file.
     */
    public function duplicate(?string $sourcePath): ?string
    {
        if (!$sourcePath || !Storage::disk('public')->exists($sourcePath)) {
            return null;
        }

        $ext     = pathinfo($sourcePath, PATHINFO_EXTENSION);
        $newName = 'products/' . Str::random(12) . '.' . $ext;

        $source = Storage::disk('public')->path($sourcePath);
        $dest   = Storage::disk('public')->path($newName);

        if (@copy($source, $dest)) {
            return $newName;
        }

        return null;
    }
}
