<?php

namespace App\Repositories;

use App\Models\Proxy;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProxyRepository
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Proxy::orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function findById(int $id): ?Proxy
    {
        return Proxy::find($id);
    }

    public function create(array $data): Proxy
    {
        $data['status'] = false;
        $data['last_checked_at'] = null;

        return Proxy::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $proxy = $this->findById($id);

        if (!$proxy) {
            return false;
        }

        return $proxy->update($data);
    }

    public function delete(int $id): bool
    {
        $proxy = $this->findById($id);

        if (!$proxy) {
            return false;
        }

        return $proxy->delete();
    }

    public function updateStatus(int $id, bool $status, float $speed = null): bool
    {
        $proxy = $this->findById($id);

        if (!$proxy) {
            return false;
        }

        return $proxy->update([
            'status' => $status,
            'speed' => $speed,
            'last_checked_at' => now()
        ]);
    }

    public function getAllActive(): Collection
    {
        return Proxy::where('status', true)->get();
    }

    public function getAllForCheck(): Collection
    {
        return Proxy::all();
    }

    public function getInactive(): Collection
    {
        return Proxy::where('status', false)
            ->orWhereNull('last_checked_at')
            ->get();
    }
}
