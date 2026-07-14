<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\ViewModels\KunjunganViewModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PollingApiController extends Controller
{
    /**
     * Endpoint untuk melakukan polling data terbaru.
     * GET /api/v1/sync
     */
    public function sync(Request $request)
    {
        $lastSync = $request->query('last_sync_timestamp');
        $query = Kunjungan::with(['pasien', 'dokter.profilDokter', 'poli']);

        if ($lastSync) {
            try {
                $lastSyncDate = Carbon::parse($lastSync);
                $query->where('updated_at', '>=', $lastSyncDate);
            } catch (\Exception $e) {
                // Ignore invalid timestamp
            }
        } else {
            // Jika tidak ada last_sync, berikan kunjungan hari ini saja
            $query->whereDate('tanggal_kunjungan', Carbon::today());
        }

        $kunjungans = $query->get();

        return response()->json([
            'success' => true,
            'timestamp' => now()->toIso8601String(),
            'data' => KunjunganViewModel::formatCollection($kunjungans),
        ]);
    }
}
