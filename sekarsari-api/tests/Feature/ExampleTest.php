<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_root_route_redirects_as_expected(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
    }
}
