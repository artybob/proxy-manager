<?php

namespace App\Jobs;

use App\Models\Proxy;
use App\Services\ProxyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckAllProxiesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300;
    public $tries = 3;
    public $backoff = [5, 10, 30];

    public function handle(ProxyService $service)
    {
        $proxies = Proxy::all();

        foreach ($proxies as $proxy) {
            CheckProxyJob::dispatch($proxy);
        }
    }
}
