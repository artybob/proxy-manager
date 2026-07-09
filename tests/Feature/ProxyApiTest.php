<?php

namespace Tests\Feature;

use App\Models\Proxy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProxyApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_proxies()
    {
        Proxy::factory()->count(3)->create();

        $response = $this->getJson('/api/proxies');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [['id', 'ip', 'port', 'protocol', 'status']],
                'meta'
            ]);
    }

    public function test_can_create_proxy()
    {
        $response = $this->postJson('/api/proxies', [
            'ip' => '192.168.1.1',
            'port' => 8080,
            'protocol' => 'http',
            'country' => 'US'
        ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('proxies', ['ip' => '192.168.1.1']);
    }

    public function test_can_update_proxy()
    {
        $proxy = Proxy::factory()->create();

        $response = $this->putJson("/api/proxies/{$proxy->id}", [
            'ip' => '10.0.0.1',
            'port' => 9090,
            'protocol' => 'https'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('proxies', ['ip' => '10.0.0.1']);
    }

    public function test_can_delete_proxy()
    {
        $proxy = Proxy::factory()->create();

        $response = $this->deleteJson("/api/proxies/{$proxy->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('proxies', ['id' => $proxy->id]);
    }

    public function test_validation_fails_with_invalid_data()
    {
        $response = $this->postJson('/api/proxies', [
            'ip' => 'invalid',
            'port' => 99999,
            'protocol' => 'invalid'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['ip', 'port', 'protocol']);
    }
}
