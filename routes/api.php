<?php

use App\Http\Controllers\Api\ProxyController;
use Illuminate\Support\Facades\Route;

Route::apiResource('proxies', ProxyController::class)->only(['index', 'store', 'update', 'destroy']);
Route::post('proxies/{id}/check-status', [ProxyController::class, 'checkStatus']);
Route::post('proxies/check-all', [ProxyController::class, 'checkAll']);
Route::get('proxies/{id}', [ProxyController::class, 'show']);
