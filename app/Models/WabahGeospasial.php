<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WabahGeospasial extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_penyakit',
        'latitude',
        'longitude',
        'kota',
        'radius_km',
        'tingkat_bahaya',
        'kasus_aktif',
        'rekomendasi_ai',
    ];

    protected static function booted()
    {
        static::saved(function ($wabah) {
            // 1. Trigger Webhook Event (Independent try-catch to guarantee delivery)
            try {
                \App\Services\WebhookService::dispatchEvent('outbreak.updated', [
                    'id' => $wabah->id,
                    'nama_penyakit' => $wabah->nama_penyakit,
                    'kota' => $wabah->kota,
                    'kasus_aktif' => (int) $wabah->kasus_aktif,
                    'tingkat_bahaya' => $wabah->tingkat_bahaya,
                    'updated_at' => now()->toIso8601String(),
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Error dispatching webhook in WabahGeospasial: ' . $e->getMessage());
            }

            // 2. Trigger Pusher WebSocket Event
            try {
                event(new \App\Events\WabahGeospasialUpdated($wabah));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Pusher Broadcast Error in WabahGeospasial: ' . $e->getMessage());
            }
        });
    }
}
