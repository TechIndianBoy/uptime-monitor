<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test clients API returns active clients.
     */
    public function test_clients_api_returns_active_clients(): void
    {
        Client::factory()->create([
            'email' => 'john@example.com',
            'is_active' => true,
        ]);

        Client::factory()->create([
            'email' => 'inactive@example.com',
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/clients');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'email' => 'john@example.com',
            ]);
    }

    /**
     * Test websites API returns client websites.
     */
    public function test_client_websites_api_returns_websites(): void
    {
        $client = Client::factory()->create();

        Website::factory()->create([
            'client_id' => $client->id,
            'url' => 'https://google.com',
            'is_active' => true,
        ]);

        Website::factory()->create([
            'client_id' => $client->id,
            'url' => 'https://github.com',
            'is_active' => true,
        ]);

        $response = $this->getJson(
            "/api/clients/{$client->id}/websites"
        );

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment([
                'url' => 'https://google.com',
            ])
            ->assertJsonFragment([
                'url' => 'https://github.com',
            ]);
    }
}
