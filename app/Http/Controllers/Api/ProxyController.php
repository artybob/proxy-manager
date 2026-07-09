<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProxyRequest;
use App\Http\Resources\ProxyResource;
use App\Services\ProxyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProxyController extends Controller
{
    protected ProxyService $proxyService;

    public function __construct(ProxyService $proxyService)
    {
        $this->proxyService = $proxyService;
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $proxies = $this->proxyService->getProxies($perPage);

        return response()->json([
            'success' => true,
            'data' => ProxyResource::collection($proxies),
            'meta' => [
                'current_page' => $proxies->currentPage(),
                'last_page' => $proxies->lastPage(),
                'per_page' => $proxies->perPage(),
                'total' => $proxies->total()
            ]
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $proxy = $this->proxyService->getProxyById($id);

        if (!$proxy) {
            return response()->json([
                'success' => false,
                'message' => 'Proxy not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProxyResource($proxy)
        ]);
    }

    public function store(ProxyRequest $request): JsonResponse
    {
        $result = $this->proxyService->createProxy($request->validated());

        if (!$result['success']) {
            return response()->json($result, 400);
        }

        return response()->json($result, 201);
    }

    public function update(ProxyRequest $request, int $id): JsonResponse
    {
        $result = $this->proxyService->updateProxy($id, $request->validated());

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }

    public function destroy(int $id): JsonResponse
    {
        $result = $this->proxyService->deleteProxy($id);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }

    public function checkStatus(int $id): JsonResponse
    {
        $result = $this->proxyService->checkProxyStatus($id);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }

    public function checkAll(): JsonResponse
    {
        $result = $this->proxyService->checkAllProxies();

        return response()->json($result);
    }
}
