<?php

namespace Tests\Unit;

use App\Models\Proxy;
use App\Repositories\ProxyRepository;
use App\Services\ProxyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProxyServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ProxyService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProxyService(new ProxyRepository());
    }

    public function test_can_create_proxy()
    {
        $result = $this->service->createProxy([
            'ip' => '192.168.1.1',
            'port' => 8080,
            'protocol' => 'http'
        ]);

        $this->assertTrue($result['success']);
        $this->assertDatabaseHas('proxies', ['ip' => '192.168.1.1']);
    }

    public function test_returns_error_when_proxy_not_found()
    {
        $result = $this->service->updateProxy(999, ['ip' => '1.1.1.1']);
        $this->assertFalse($result['success']);
        $this->assertEquals('Proxy not found', $result['message']);
    }

    public function test_can_check_proxy_status_sync()
    {
        $proxy = Proxy::factory()->create([
            'ip' => '8.8.8.8',
            'port' => 80,
            'protocol' => 'http'
        ]);

        $result = $this->service->checkProxyStatusSync($proxy->id);

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('status', $result);
    }

    public function test_can_queue_proxy_check()
    {
        $proxy = Proxy::factory()->create();

        $result = $this->service->checkProxyStatus($proxy->id);

        $this->assertTrue($result['success']);
        $this->assertEquals('Proxy check queued successfully', $result['message']);
        $this->assertArrayHasKey('message', $result);
    }
}
