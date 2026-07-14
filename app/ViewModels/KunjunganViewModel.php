<?php

declare(strict_types=1);

namespace App\ViewModels;

use App\Models\Kunjungan;
use Illuminate\Support\Collection;

class KunjunganViewModel
{
    /**
     * Transform a single Kunjungan model for MVVM / API consumption.
     */
    public static function formatItem(Kunjungan $kunjungan): array
    {
        return [
            'id' => $kunjungan->id,
            'pasien' => [
                'id' => $kunjungan->pasien_id,
                'nama' => $kunjungan->pasien->nama ?? 'Unknown',
                'no_rm' => $kunjungan->pasien->no_rm ?? '',
            ],
            'dokter' => [
                'id' => $kunjungan->dokter_id,
                'nama' => $kunjungan->dokter->nama ?? 'Unknown',
                'spesialisasi' => $kunjungan->dokter->profilDokter->spesialisasi ?? 'Umum',
            ],
            'poli' => [
                'id' => $kunjungan->poli_id,
                'nama' => $kunjungan->poli->nama ?? 'Umum',
            ],
            'tanggal_kunjungan' => $kunjungan->tanggal_kunjungan,
            'nomor_antrean' => $kunjungan->nomor_antrean,
            'status' => $kunjungan->status,
            'keluhan' => $kunjungan->keluhan,
            'diagnosa' => $kunjungan->diagnosa,
            'kbot_score' => $kunjungan->kbot_score,
            'is_urgent' => $kunjungan->kbot_score >= 5.0,
            'created_at' => $kunjungan->created_at->toIso8601String(),
            'updated_at' => $kunjungan->updated_at->toIso8601String(),
        ];
    }

    /**
     * Transform a collection of Kunjungan models.
     */
    public static function formatCollection(Collection $kunjungans): array
    {
        return $kunjungans->map(function ($kunjungan) {
            return self::formatItem($kunjungan);
        })->toArray();
    }
}
