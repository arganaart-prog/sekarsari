<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ChatControllerSessionTokenTest extends TestCase
{
    use RefreshDatabase;

    private function createSession(): array
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/api/chat', [
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Halo pertama',
        ])->assertOk();

        return [
            'session_id' => (string) $response->json('session_id'),
            'session_token' => (string) $response->json('session_token'),
        ];
    }

    public function test_first_chat_without_session_fields_returns_session_id_and_session_token(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/api/chat', [
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Halo',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'session_id',
                'session_token',
                'message' => ['id', 'session_id', 'message'],
            ]);

        $sessionId = (string) $response->json('session_id');
        $sessionToken = (string) $response->json('session_token');

        $this->assertNotSame('', $sessionId);
        $this->assertNotSame('', $sessionToken);
        $this->assertSame($sessionToken, Cache::get('chat_session_token:'.$sessionId));
    }

    public function test_followup_chat_with_valid_session_and_token_returns_200(): void
    {
        $session = $this->createSession();

        $this->postJson('/api/chat', [
            'session_id' => $session['session_id'],
            'session_token' => $session['session_token'],
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Halo kedua',
        ])->assertOk();
    }

    public function test_chat_with_valid_session_id_but_empty_token_is_forbidden(): void
    {
        $session = $this->createSession();

        $this->postJson('/api/chat', [
            'session_id' => $session['session_id'],
            'session_token' => '',
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Tanpa token',
        ])->assertForbidden();
    }

    public function test_chat_with_valid_session_id_but_wrong_token_is_forbidden(): void
    {
        $session = $this->createSession();

        $this->postJson('/api/chat', [
            'session_id' => $session['session_id'],
            'session_token' => 'token-salah-123',
            'name' => 'User',
            'phone' => '+6281234567890',
            'message' => 'Token salah',
        ])->assertForbidden();
    }

    public function test_get_chat_with_valid_session_and_token_returns_200(): void
    {
        $session = $this->createSession();

        $this->getJson('/api/chat?session_id='.$session['session_id'].'&session_token='.$session['session_token'])
            ->assertOk()
            ->assertJsonIsArray();
    }

    public function test_get_chat_with_valid_session_id_but_empty_token_is_forbidden(): void
    {
        $session = $this->createSession();

        $this->getJson('/api/chat?session_id='.$session['session_id'].'&session_token=')
            ->assertForbidden();
    }

    public function test_get_chat_with_valid_session_id_but_wrong_token_is_forbidden(): void
    {
        $session = $this->createSession();

        $this->getJson('/api/chat?session_id='.$session['session_id'].'&session_token=wrong-token')
            ->assertForbidden();
    }

    public function test_get_chat_with_unregistered_session_id_returns_safe_empty_response(): void
    {
        $this->getJson('/api/chat?session_id=sess_unregistered_123')
            ->assertOk()
            ->assertExactJson([]);
    }
}
