<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class WebhookService
{
    protected static function getUrlsFile(): string
    {
        return storage_path('app/testing_webhook_urls.json');
    }

    protected static function getLogsFile(): string
    {
        return storage_path('app/testing_webhook_logs.json');
    }

    /**
     * Dapatkan daftar target URL webhook yang terdaftar.
     */
    public static function getRegisteredUrls(): array
    {
        $file = self::getUrlsFile();
        if (File::exists($file)) {
            return json_decode(File::get($file), true) ?: [];
        }
        return [];
    }

    /**
     * Daftarkan target URL webhook baru secara dinamis (sangat berguna untuk integration testing).
     */
    public static function registerUrl(string $url): void
    {
        $urls = self::getRegisteredUrls();
        if (!in_array($url, $urls, true)) {
            $urls[] = $url;
            $dir = dirname(self::getUrlsFile());
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            File::put(self::getUrlsFile(), json_encode($urls));
        }
    }

    /**
     * Mengirimkan (Dispatch) event payload ke semua webhook terdaftar.
     */
    public static function dispatchEvent(string $event, array $payload): void
    {
        $urls = self::getRegisteredUrls();
        
        // Selalu catat log lokal agar runner pengujian bisa melakukan "polling" logs
        $logData = [
            'event' => $event,
            'payload' => $payload,
            'timestamp' => now()->toIso8601String(),
        ];
        
        $logsFile = self::getLogsFile();
        $webhookLogs = [];
        if (File::exists($logsFile)) {
            $webhookLogs = json_decode(File::get($logsFile), true) ?: [];
        }
        $webhookLogs[] = $logData;
        
        $dir = dirname($logsFile);
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        File::put($logsFile, json_encode($webhookLogs));

        Log::info("Webhook Dispatched: {$event}", $logData);

        foreach ($urls as $url) {
            try {
                Http::timeout(3)->post($url, [
                    'event' => $event,
                    'payload' => $payload,
                    'timestamp' => now()->timestamp,
                ]);
            } catch (\Exception $e) {
                Log::warning("Failed to dispatch webhook to {$url}: " . $e->getMessage());
            }
        }
    }

    /**
     * Dapatkan daftar log pengiriman webhook yang terjadi.
     */
    public static function getWebhookLogs(): array
    {
        $logsFile = self::getLogsFile();
        if (File::exists($logsFile)) {
            return json_decode(File::get($logsFile), true) ?: [];
        }
        return [];
    }

    /**
     * Bersihkan log dan urls (untuk reset state).
     */
    public static function clearAll(): void
    {
        if (File::exists(self::getUrlsFile())) {
            File::delete(self::getUrlsFile());
        }
        if (File::exists(self::getLogsFile())) {
            File::delete(self::getLogsFile());
        }
    }
}
