<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KbotAnalyzerService;
use Illuminate\Support\Facades\Auth;

class KbotController extends Controller
{
    protected KbotAnalyzerService $analyzer;

    public function __construct(KbotAnalyzerService $analyzer)
    {
        $this->analyzer = $analyzer;
    }

    /**
     * Endpoint utama kBot AI — dipanggil oleh kbot.js di frontend.
     * Pipeline: Guardrails → NER → Severity → RAG → Groq LLM → Response
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'history' => 'nullable|array',
        ]);

        $history = $request->input('history', []);
        $user = Auth::user();

        // Panggil pipeline AI utama (sepenuhnya di PHP, tanpa Flask)
        $result = $this->analyzer->analyze(
            $request->message,
            $history,
            $user
        );

        return response()->json($result);
    }

    /**
     * Endpoint feedback kBot (thumbs up/down dari pasien).
     * Menyimpan ke DB + JSONL + menghitung metrik kumulatif.
     */
    public function feedback(Request $request)
    {
        $request->validate([
            'message_id' => 'nullable|string',
            'rating' => 'required|integer|in:0,1',
            'original_input' => 'required|string',
        ]);

        $result = $this->analyzer->processFeedback(
            $request->message_id,
            (int) $request->rating,
            $request->original_input
        );

        return response()->json($result);
    }

    /**
     * Booking antrean langsung dari kBot.
     */
    public function bookAppointment(Request $request)
    {
        $request->validate([
            'poli_name' => 'required|string',
            'keluhan' => 'nullable|string'
        ]);

        $user = Auth::user();
        if (!$user || $user->role !== 'pasien' || !$user->profilPasien) {
            return response()->json(['status' => 'error', 'message' => 'Anda harus login sebagai pasien untuk menggunakan fitur ini.'], 401);
        }

        $poliName = trim(str_replace('Poli', '', $request->poli_name));
        $poli = \App\Models\Poli::query()->where('nama_poli', 'LIKE', '%' . $poliName . '%')->first();
        if (!$poli) {
            $poli = \App\Models\Poli::query()->where('is_aktif', true)->first(); // Fallback to Poli Umum
        }

        // Get Doctor for this poli
        $dokter = \App\Models\User::query()->whereHas('profilDokter', function($q) use ($poli) {
            $q->where('spesialisasi', 'LIKE', '%' . str_replace('Poli', '', $poli->nama_poli) . '%');
        })->first();
        
        if (!$dokter) {
            $dokter = \App\Models\User::query()->where('role', 'dokter')->first(); // Fallback
        }

        $today = \Carbon\Carbon::today();

        // Cek jika sudah terdaftar di poli yang sama pada hari yang sama
        $exist = \App\Models\Kunjungan::query()->where('pasien_id', $user->profilPasien->id)
            ->where('poli_id', $poli->id)
            ->whereDate('tanggal_kunjungan', '=', $today, 'and')
            ->whereIn('status', ['menunggu', 'dipanggil', 'diperiksa', 'resep'])
            ->first();

        if ($exist) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Anda sudah terdaftar di ' . $poli->nama_poli . ' hari ini. No Antrean: ' . $exist->no_antrian
            ], 400);
        }

        $noAntrian = \App\Models\Kunjungan::query()->whereDate('tanggal_kunjungan', '=', $today, 'and')
            ->where('dokter_id', $dokter->id)
            ->max('no_antrian');
        $noAntrian = $noAntrian ? $noAntrian + 1 : 1;

        $kunjungan = \App\Models\Kunjungan::create([
            'pasien_id' => $user->profilPasien->id,
            'dokter_id' => $dokter->id,
            'poli_id' => $poli->id,
            'tanggal_kunjungan' => $today,
            'keluhan' => $request->keluhan ?? 'Pendaftaran via KBot',
            'no_antrian' => $noAntrian,
            'status' => 'menunggu',
            'jenis_kunjungan' => 'baru',
            'metode_kunjungan' => 'tatap_muka',
            'no_kunjungan' => 'K-' . date('Ymd') . '-' . str_pad((string)$noAntrian, 3, '0', STR_PAD_LEFT),
            'jam_daftar' => now()
        ]);

        // Integrate WhatsAppService here
        if (class_exists(\App\Services\WhatsAppService::class)) {
            \App\Services\WhatsAppService::send(
                $user->phone ?? '08000000', 
                "Halo {$user->name}, pendaftaran antrean Anda di {$poli->nama_poli} berhasil. No Antrean: {$kunjungan->no_antrian}. Tunjukkan pesan ini ke petugas."
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil! No Antrean Anda: ' . $kunjungan->no_antrian,
            'redirect' => route('pasien.kunjungan', $kunjungan->id)
        ]);
    }
}
