<?php

declare(strict_types=1);

namespace App\ViewModels;

use App\Models\Kunjungan;
use App\Models\LogCetak;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\Resep;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardViewModel
{
    /**
     * Get aggregate statistics for the admin dashboard.
     *
     * @return array
     */
    public static function getAdminStats(): array
    {
        $today = Carbon::today();

        $stats = [
            'total_pasien' => User::query()->where('role', '=', 'pasien', 'and')->count('*'),
            'total_dokter' => User::query()->where('role', '=', 'dokter', 'and')->count('*'),
            'total_farmasi' => User::query()->where('role', '=', 'farmasi', 'and')->count('*'),
            'total_poli' => Poli::query()->count('*'),
            'total_obat' => Obat::query()->count('*'),
            'kunjungan_hari_ini' => Kunjungan::query()->whereDate('tanggal_kunjungan', '=', $today, 'and')->count('*'),
            'resep_selesai' => Resep::query()->whereDate('created_at', '=', $today, 'and')->where('status', '=', 'selesai', 'and')->count('*'),
            'log_cetak_count' => LogCetak::query()->count('*'),
        ];

        $lowStockObats = Obat::stokRendah()->get();

        $kunjunganStatus = Kunjungan::query()->whereDate('tanggal_kunjungan', '=', $today, 'and')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return [
            'stats' => $stats,
            'lowStockObats' => $lowStockObats,
            'kunjunganStatus' => $kunjunganStatus,
        ];
    }
}
