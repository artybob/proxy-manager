<?php

namespace App\Jobs;

use App\Models\Proxy;
use App\Services\ProxyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckProxyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 30;
    public $tries = 3;
    public $backoff = [5, 10, 30];

    protected Proxy $proxy;

    public function __construct(Proxy $proxy)
    {
        $this->proxy = $proxy;
    }

    public function handle(ProxyService $service)
    {
        $service->checkProxyStatusSync($this->proxy->id);
    }

    public function failed(\Throwable $e)
    {
        $this->proxy->update([
            'status' => false,
            'last_checked_at' => now()
        ]);
    }
}
