<?php

declare(strict_types=1);

namespace App\Core\Adapters;

use App\Core\Ports\AIEnginePort;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlaskAIEngineAdapter implements AIEnginePort
{
    protected string $baseUrl;
    protected string $secret;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.ai_engine.flask_url', 'http://127.0.0.1:5000');
        $this->secret = (string) config('services.ai_engine.flask_secret', '');
    }

    public function analyze(string $message, array $context = []): ?array
    {
        try {
            $response = Http::withHeaders([
                'X-API-Secret' => $this->secret,
            ])->timeout(5)->post("{$this->baseUrl}/kbot/analyze", [
                'message' => $message,
                'context' => $context,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Flask AI Engine microservice error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Flask AI Engine microservice exception: ' . $e->getMessage());
        }

        return null;
    }
}
