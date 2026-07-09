<?php

use App\Jobs\CheckAllProxiesJob;
use App\Services\ProxyService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('proxies:check', function (ProxyService $proxyService) {
    $this->info('Queuing all proxies for check...');
    CheckAllProxiesJob::dispatch();
    $this->info('All proxies queued for checking!');
})->purpose('Check status of all proxies');

Schedule::command('proxies:check')->everyFiveMinutes();
