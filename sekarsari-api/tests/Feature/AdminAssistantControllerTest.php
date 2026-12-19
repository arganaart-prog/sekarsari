<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAssistantControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_use_admin_assistant(): void
    {
        $this->assistantPost([
            'messages' => [['role' => 'user', 'text' => 'Bagaimana mengelola produk?']],
        ])->assertUnauthorized();
    }

    public function test_admin_gets_allowlisted_feature_suggestion_and_credentials_are_redacted(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        config(['services.gemini.key' => 'test-key']);
        $this->fakeAssistantAnswer([
            'answer' => 'Gunakan AI Artikel di halaman Artikel untuk membuat draf.',
            'feature_id' => 'article_ai',
        ]);

        $response = $this->assistantPost([
            'messages' => [[
                'role' => 'user',
                'text' => 'password: MySecretPass dan API key: AIza12345678901234567890123456789012345. Hubungi admin@sekarsari.test atau 081234567890. Tolong arahkan membuat artikel.',
            ]],
        ]);

        $response->assertOk()
            ->assertJsonPath('answer', 'Gunakan AI Artikel di halaman Artikel untuk membuat draf.')
            ->assertJsonPath('suggestion.id', 'article_ai')
            ->assertJsonPath('suggestion.url', route('admin.articles.create'));

        Http::assertSent(function (ClientRequest $request) {
            $sentContent = json_encode($request->data()['contents']);

            return str_contains($sentContent, '[disamarkan]')
                && str_contains($sentContent, '[email disamarkan]')
                && str_contains($sentContent, '[nomor telepon disamarkan]')
                && !str_contains($sentContent, 'MySecretPass')
                && !str_contains($sentContent, 'AIza12345678901234567890123456789012345')
                && !str_contains($sentContent, 'admin@sekarsari.test')
                && !str_contains($sentContent, '081234567890');
        });
    }

    public function test_admin_assistant_rejects_invalid_message_history(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        config(['services.gemini.key' => 'test-key']);

        $this->assistantPost([
            'messages' => [],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('messages');

        Http::assertNothingSent();
    }

    public function test_assistant_does_not_create_links_for_unknown_feature_ids(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        config(['services.gemini.key' => 'test-key']);
        $this->fakeAssistantAnswer([
            'answer' => 'Saya belum menemukan halaman yang sesuai.',
            'feature_id' => 'https://example.com',
        ]);

        $this->assistantPost([
            'messages' => [['role' => 'user', 'text' => 'Apa halaman ini?']],
        ])->assertOk()
            ->assertJsonPath('suggestion', null);
    }

    private function assistantPost(array $payload)
    {
        $token = 'assistant-test-csrf-token';

        return $this->withSession(['_token' => $token])
            ->withHeader('X-CSRF-TOKEN', $token)
            ->postJson(route('admin.aiAssistant.chat'), $payload);
    }

    private function fakeAssistantAnswer(array $answer): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode($answer),
                        ]],
                    ],
                ]],
            ], 200),
        ]);
    }
}
