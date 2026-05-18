<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StorageController extends Controller
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function show(string $path): BinaryFileResponse
    {
        $decodedPath = $this->decodePath($path);

        if (!$this->isSafeRelativePath($decodedPath)) {
            abort(404);
        }

        $root = realpath(storage_path('app/public'));
        if (!$root) {
            abort(404);
        }

        $candidate = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $decodedPath);
        $file = realpath($candidate);

        if (!$file || !is_file($file) || !$this->isInsideRoot($file, $root)) {
            abort(404);
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = mime_content_type($file) ?: 'application/octet-stream';

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true) || !in_array($mime, self::ALLOWED_MIME_TYPES, true)) {
            abort(404);
        }

        return response()->file($file, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function decodePath(string $path): string
    {
        $decoded = $path;

        for ($i = 0; $i < 3; $i++) {
            $next = rawurldecode($decoded);
            if ($next === $decoded) {
                break;
            }
            $decoded = $next;
        }

        return $decoded;
    }

    private function isSafeRelativePath(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0") || str_contains($path, '\\')) {
            return false;
        }

        if (str_starts_with($path, '/') || preg_match('#(^|/)\.\.(/|$)#', $path)) {
            return false;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                return false;
            }
        }

        return true;
    }

    private function isInsideRoot(string $file, string $root): bool
    {
        $root = rtrim(strtolower($root), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $file = strtolower($file);

        return str_starts_with($file, $root);
    }
}
