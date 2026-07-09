<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProxyResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'ip' => $this->ip,
            'port' => $this->port,
            'protocol' => $this->protocol,
            'country' => $this->country,
            'status' => (bool) $this->status,
            'speed' => $this->speed,
            'last_checked_at' => $this->last_checked_at?->toDateTimeString(),
        ];
    }
}
