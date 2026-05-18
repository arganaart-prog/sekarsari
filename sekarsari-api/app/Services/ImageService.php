<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageService
{
    private const ALLOWED_DIRECTORIES = ['products', 'articles', 'testimonials', 'cities'];

    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const MAX_BYTES = 2 * 1024 * 1024;

    /**
     * Upload file ke storage public.
     */
    public function upload(UploadedFile $file, string $directory = 'products'): string
    {
        $directory = $this->safeDirectory($directory);
        $extension = $this->validatedExtension($file);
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
                'image' => 'Ukuran gambar maksimal 2MB.',
            ]);
        }

        return self::ALLOWED_MIME_TYPES[$mime];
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
