<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class XRequestIdMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_response_includes_x_request_id_header(): void
    {
        $requestId = 'req-id-test-001';

        $response = $this->withHeaders([
            'X-Request-Id' => $requestId,
        ])->getJson('/api/chat?session_id=sess_unregistered_reqid_test');

        $response->assertOk()
            ->assertExactJson([])
            ->assertHeader('X-Request-Id', $requestId);
    }

    public function test_validation_exception_json_uses_trace_id_from_request_id(): void
    {
        $requestId = 'req-id-test-002';

        $response = $this->withHeaders([
            'X-Request-Id' => $requestId,
        ])->getJson('/api/chat?session_id=../bad');

        $response->assertStatus(422)
            ->assertHeader('X-Request-Id', $requestId)
            ->assertJsonPath('trace_id', $requestId);
    }
}

