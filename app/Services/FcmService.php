<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    /**
     * Mengirimkan Push Notification ke perangkat pasien (Android/iOS via Flutter).
     * 
     * @param string $fcmToken Token FCM dari perangkat (jika belum ada, gunakan token dummy untuk jurnal)
     * @param string $title Judul notifikasi
     * @param string $body Isi pesan notifikasi
     * @param array $data Data tambahan (ID Kunjungan, dll)
     * @return bool
     */
    public static function sendToPatient(string $fcmToken, string $title, string $body, array $data = []): bool
    {
        // Mock FCM execution untuk kebutuhan Jurnal & Testing
        // Jika Anda memiliki Server Key Firebase, masukkan di config('services.fcm.server_key')
        $serverKey = config('services.fcm.server_key');

        $payload = [
            'to' => $fcmToken,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default'
            ],
            'data' => $data,
        ];

        // Simulasi Log Pengiriman PUSH NOTIFICATION (Mocking)
        Log::channel('single')->info('--- FCM PUSH NOTIFICATION DISPATCHED ---', $payload);

        if (!$serverKey) {
            // Berhasil mensimulasikan
            return true;
        }

        // Pengiriman nyata jika Server Key tersedia
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', $payload);

            if ($response->successful()) {
                return true;
            }

            Log::error('FCM Send Error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('FCM Request Failed: ' . $e->getMessage());
            return false;
        }
    }
}
