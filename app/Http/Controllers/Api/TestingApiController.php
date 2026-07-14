<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Services\WebhookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class TestingApiController extends Controller
{
    /**
     * Daftarkan webhook URL target baru.
     * POST /api/testing/register-webhook
     */
    public function registerWebhook(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        WebhookService::registerUrl($request->url);

        return response()->json([
            'success' => true,
            'message' => 'Webhook URL registered successfully for testing.',
            'registered_urls' => WebhookService::getRegisteredUrls(),
        ]);
    }

    /**
     * Ambil seluruh log pengiriman webhook yang terjadi (polling endpoint untuk test runner).
     * GET /api/testing/webhook-logs
     */
    public function getWebhookLogs()
    {
        $logs = WebhookService::getWebhookLogs();
        
        return response()->json([
            'success' => true,
            'count' => count($logs),
            'logs' => $logs,
        ]);
    }

    /**
     * Bersihkan log webhook.
     * POST /api/testing/clear-webhook-logs
     */
    public function clearWebhookLogs()
    {
        WebhookService::clearAll();

        return response()->json([
            'success' => true,
            'message' => 'Testing webhook logs and URLs cleared.',
        ]);
    }

    /**
     * Endpoint Polling untuk memantau status antrean aktif (untuk integration test).
     * GET /api/testing/queue-metrics
     */
    public function getQueueMetrics()
    {
        $today = now()->toDateString();
        
        $totalQueue = Kunjungan::whereDate('tanggal_kunjungan', $today)->count();
        $waitingQueue = Kunjungan::whereDate('tanggal_kunjungan', $today)->where('status', 'menunggu')->count();
        $callingQueue = Kunjungan::whereDate('tanggal_kunjungan', $today)->where('status', 'dipanggil')->count();
        $examinedQueue = Kunjungan::whereDate('tanggal_kunjungan', $today)->whereIn('status', ['diperiksa', 'resep', 'selesai'])->count();

        return response()->json([
            'success' => true,
            'date' => $today,
            'metrics' => [
                'total_antrean' => $totalQueue,
                'menunggu' => $waitingQueue,
                'dipanggil' => $callingQueue,
                'selesai_diperiksa' => $examinedQueue,
            ]
        ]);
    }

    /**
     * Diagnostik & Health-check sistem (Database, AI Engine, Groq, Pusher).
     * GET /api/testing/health
     */
    public function getHealthCheck()
    {
        $databaseOk = false;
        try {
            DB::connection()->getPdo();
            $databaseOk = true;
        } catch (\Exception $e) {
            $databaseOk = false;
        }

        $groqOk = !empty(config('services.ai_engine.groq_api_key'));
        $pusherOk = !empty(config('broadcasting.connections.pusher.key'));

        $flaskUrl = config('services.ai_engine.flask_url', 'http://127.0.0.1:5000');
        $flaskOk = false;
        try {
            $response = Http::timeout(2)->get("{$flaskUrl}/health"); // assuming health or direct ping
            $flaskOk = $response->status() < 500;
        } catch (\Exception $e) {
            $flaskOk = false;
        }

        return response()->json([
            'success' => true,
            'status' => ($databaseOk && $groqOk) ? 'healthy' : 'degraded',
            'components' => [
                'database' => $databaseOk ? 'OK' : 'FAIL',
                'groq_api' => $groqOk ? 'CONFIGURED' : 'MISSING',
                'pusher_websockets' => $pusherOk ? 'CONFIGURED' : 'MISSING',
                'flask_ai_microservice' => $flaskOk ? 'ONLINE' : 'OFFLINE',
            ],
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
