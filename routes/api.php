<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Barcode Scanner API
Route::get('/kunjungan/{kode}', [\App\Http\Controllers\Api\ScannerApiController::class, 'cekAntrian']);

// Testing, Webhooks & Polling API
Route::prefix('testing')->group(function () {
    Route::post('/register-webhook', [\App\Http\Controllers\Api\TestingApiController::class, 'registerWebhook']);
    Route::get('/webhook-logs', [\App\Http\Controllers\Api\TestingApiController::class, 'getWebhookLogs']);
    Route::post('/clear-webhook-logs', [\App\Http\Controllers\Api\TestingApiController::class, 'clearWebhookLogs']);
    Route::get('/queue-metrics', [\App\Http\Controllers\Api\TestingApiController::class, 'getQueueMetrics']);
    Route::get('/health', [\App\Http\Controllers\Api\TestingApiController::class, 'getHealthCheck']);
});

// v1 MVVM / Mobile App APIs
Route::prefix('v1')->group(function () {
    // Polling API untuk sinkronisasi Kunjungan (Real-time sync dari Flutter)
    Route::get('/sync', [\App\Http\Controllers\Api\PollingApiController::class, 'sync']);
    
    // Callback API untuk menerima notifikasi/webhook dari sistem eksternal
    Route::post('/callback', [\App\Http\Controllers\Api\WebhookController::class, 'handleCallback']);
});
