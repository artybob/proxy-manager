<?php

namespace App\Services;

use App\Jobs\CheckAllProxiesJob;
use App\Jobs\CheckProxyJob;
use App\Repositories\ProxyRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProxyService
{
    protected ProxyRepository $repository;
    protected int $timeout = 3;

    public function __construct(ProxyRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getProxies(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAllPaginated($perPage);
    }

    public function createProxy(array $data): array
    {
        try {
            $proxy = $this->repository->create($data);

            return [
                'success' => true,
                'proxy' => $proxy,
                'message' => 'Proxy created successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Failed to create proxy: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Failed to create proxy'
            ];
        }
    }

    public function updateProxy(int $id, array $data): array
    {
        try {
            $updated = $this->repository->update($id, $data);

            if (!$updated) {
                return [
                    'success' => false,
                    'message' => 'Proxy not found'
                ];
            }

            return [
                'success' => true,
                'message' => 'Proxy updated successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Failed to update proxy: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Failed to update proxy'
            ];
        }
    }

    public function getProxyById(int $id): ?Proxy
    {
        return $this->repository->findById($id);
    }

    public function deleteProxy(int $id): array
    {
        try {
            $deleted = $this->repository->delete($id);

            if (!$deleted) {
                return [
                    'success' => false,
                    'message' => 'Proxy not found'
                ];
            }

            return [
                'success' => true,
                'message' => 'Proxy deleted successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Failed to delete proxy: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Failed to delete proxy'
            ];
        }
    }

    public function checkProxyStatus(int $id): array
    {
        $proxy = $this->repository->findById($id);

        if (!$proxy) {
            return [
                'success' => false,
                'message' => 'Proxy not found'
            ];
        }

        CheckProxyJob::dispatch($proxy);

        return [
            'success' => true,
            'message' => 'Proxy check queued successfully'
        ];
    }

    public function checkProxyStatusSync(int $id): array
    {
        $proxy = $this->repository->findById($id);

        if (!$proxy) {
            return [
                'success' => false,
                'message' => 'Proxy not found'
            ];
        }

        $result = $this->testProxy($proxy->ip, $proxy->port, $proxy->protocol);
        $this->repository->updateStatus($id, $result['available'], $result['speed']);

        return [
            'success' => true,
            'status' => $result['available'],
            'speed' => $result['speed'],
            'message' => $result['available'] ? 'Proxy is working' : 'Proxy is not available'
        ];
    }

    public function checkAllProxies(): array
    {
        $count = $this->repository->getAllForCheck()->count();

        CheckAllProxiesJob::dispatch();

        return [
            'success' => true,
            'message' => "Queued {$count} proxies for checking",
            'total' => $count
        ];
    }

    protected function testProxy(string $ip, int $port, string $protocol): array
    {
        $startTime = microtime(true);

        try {
            $response = Http::timeout($this->timeout)
                ->withOptions([
                    'proxy' => "{$protocol}://{$ip}:{$port}",
                    'verify' => false,
                ])
                ->get('https://httpbin.org/ip');

            if ($response->successful()) {
                $speed = microtime(true) - $startTime;
                return ['available' => true, 'speed' => round($speed, 3)];
            }

            return ['available' => false, 'speed' => null];
        } catch (\Exception $e) {
            return ['available' => false, 'speed' => null];
        }
    }
}
