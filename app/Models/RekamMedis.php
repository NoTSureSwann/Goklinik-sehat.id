<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';

    protected $fillable = [
        'kunjungan_id',
        'pasien_id',
        'dokter_id',
        'keluhan',
        'pemeriksaan_fisik',
        'diagnosa',
        'tindakan',
        'resep_tambahan_catatan',
    ];

    /**
     * Relasi ke kunjungan.
     */
    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    /**
     * Relasi ke profil pasien.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(ProfilPasien::class, 'pasien_id');
    }

    /**
     * Relasi ke profil dokter.
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(ProfilDokter::class, 'dokter_id');
    }
}
