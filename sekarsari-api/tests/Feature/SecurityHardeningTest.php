<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\HtmlSanitizer;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_storage_route_rejects_path_traversal(): void
    {
        $this->withHeader('Accept', 'application/json')->get('/storage/../../.env')->assertNotFound();
        $this->withHeader('Accept', 'application/json')->get('/storage/%2e%2e/%2e%2e/.env')->assertNotFound();
    }

    public function test_storage_route_serves_only_safe_public_images(): void
    {
        $directory = storage_path('app/public/security-test');
        File::ensureDirectoryExists($directory);
        File::put($directory.'/pixel.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        ));
        File::put($directory.'/note.txt', 'not an image');

        try {
            $this->withHeader('Accept', 'application/json')->get('/storage/security-test/pixel.png')
                ->assertOk()
                ->assertHeader('X-Content-Type-Options', 'nosniff');

            $this->withHeader('Accept', 'application/json')->get('/storage/security-test/note.txt')->assertNotFound();
        } finally {
            File::deleteDirectory($directory);
        }
    }

    public function test_image_service_accepts_safe_images_and_rejects_svg(): void
    {
        Storage::fake('public');

        $safe = UploadedFile::fake()->createWithContent('safe.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        ));

        $path = app(ImageService::class)->upload($safe, 'products');
        Storage::disk('public')->assertExists($path);
        $this->assertMatchesRegularExpression('/^products\/[A-Za-z0-9]{40}\.png$/', $path);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $svg = UploadedFile::fake()->createWithContent('bad.svg', '<svg onload="alert(1)"></svg>');
        app(ImageService::class)->upload($svg, 'products');
    }

    public function test_article_sanitizer_keeps_safe_markup_and_removes_xss(): void
    {
        $dirty = '<h2>Judul</h2><p onclick="alert(1)">Halo <strong>Kak</strong></p>'
            .'<img src="javascript:alert(1)" onerror="alert(1)">'
            .'<a href="javascript:alert(1)">bad</a><script>alert(1)</script>';

        $clean = app(HtmlSanitizer::class)->clean($dirty);

        $this->assertStringContainsString('<h2>Judul</h2>', $clean);
        $this->assertStringContainsString('<strong>Kak</strong>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }

    public function test_admin_post_without_csrf_token_is_rejected(): void
    {
        $this->withMiddleware();
        $this->app['env'] = 'production';

        $this->withHeader('Accept', 'application/json')->post('/admin/logout')
            ->assertStatus(419);
    }

    public function test_admin_login_is_rate_limited(): void
    {
        RateLimiter::clear('admin@example.test|127.0.0.1');

        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('correct-password'),
            'is_admin' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'admin@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->withHeader('Accept', 'application/json')->post('/admin/login', [
            'email' => 'admin@example.test',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_chat_rejects_foreign_origin_and_invalid_session_id(): void
    {
        config(['services.gemini.key' => null]);

        $this->withHeader('Origin', 'https://evil.example')
            ->postJson('/api/chat', [
                'session_id' => 'sess_safe',
                'name' => 'User',
                'phone' => '+6281234567890',
                'message' => 'Halo',
            ])
            ->assertForbidden();

        $this->withHeader('Origin', 'http://localhost:3000')->postJson('/api/chat', [
            'session_id' => '../bad',
            'message' => 'Halo',
        ])->assertUnprocessable();
    }

    public function test_chat_write_is_rate_limited(): void
    {
        config(['services.gemini.key' => null]);

        $first = $this->postJson('/api/chat', [
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Halo pertama',
        ]);
        $first->assertOk();

        $sessionId = (string) $first->json('session_id');
        $sessionToken = (string) $first->json('session_token');

        for ($i = 0; $i < 10; $i++) {
            $response = $this->postJson('/api/chat', [
                'session_id' => $sessionId,
                'session_token' => $sessionToken,
                'name' => 'User',
                'phone' => '+6281234567890',
                'message' => 'Halo '.$i,
            ]);
            $response->assertOk();
            $sessionToken = (string) $response->json('session_token', $sessionToken);
        }

        $this->postJson('/api/chat', [
            'session_id' => $sessionId,
            'session_token' => $sessionToken,
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Halo lagi',
        ])->assertStatus(429);
    }

    public function test_public_api_mutations_are_disabled(): void
    {
        $this->postJson('/api/products', [])->assertStatus(405);
        $this->deleteJson('/api/products/1')->assertStatus(405);
        $this->getJson('/api/admin/chats')->assertNotFound();
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_app_code_does_not_use_process_execution_functions(): void
    {
        $banned = '/\b(shell_exec|exec|system|passthru|proc_open|popen|eval)\s*\(/';

        foreach ([app_path(), base_path('routes')] as $directory) {
            foreach (File::allFiles($directory) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $this->assertDoesNotMatchRegularExpression(
                    $banned,
                    $file->getContents(),
                    "Unsafe process execution call found in {$file->getRelativePathname()}"
                );
            }
        }
    }
}
