<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Endpoint untuk menerima callback dari service eksternal atau payment gateway.
     * POST /api/v1/callback
     */
    public function handleCallback(Request $request)
    {
        $payload = $request->all();

        // Validasi payload (contoh sederhana)
        if (empty($payload['event_id'])) {
            return response()->json(['success' => false, 'message' => 'Missing event_id'], 400);
        }

        // Catat callback ke Log (bisa juga insert ke tabel database jika diperlukan)
        Log::info('Callback Received: ' . $payload['event_id'], $payload);

        return response()->json([
            'success' => true,
            'message' => 'Callback processed successfully',
        ]);
    }
}
