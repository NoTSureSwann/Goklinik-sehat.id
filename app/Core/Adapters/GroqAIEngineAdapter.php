<?php

declare(strict_types=1);

namespace App\Core\Adapters;

use App\Core\Ports\AIEnginePort;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqAIEngineAdapter implements AIEnginePort
{
    protected string $apiKey;
    protected string $defaultModel;

    public function __construct()
    {
        $this->apiKey = (string) config('services.ai_engine.groq_api_key', '');
        $this->defaultModel = (string) config('services.ai_engine.groq_model', 'llama-3.3-70b-versatile');
    }

    public function analyze(string $message, array $context = []): ?array
    {
        if (empty($this->apiKey)) {
            Log::warning('Groq API Key is not configured.');
            return null;
        }

        // Triage / Model Routing:
        // Jika ada keluhan berat/kritis, gunakan model besar (70B) untuk penalaran klinis (True Reasoning).
        // Jika hanya keluhan ringan/sapaan, gunakan model yang lebih hemat/cepat.
        $isCritical = false;
        $criticalKeywords = ['sesak', 'nyeri dada', 'pingsan', 'kejang', 'pendarahan', 'hebat', 'lemas sekali'];
        foreach ($criticalKeywords as $keyword) {
            if (str_contains(strtolower($message), $keyword)) {
                $isCritical = true;
                break;
            }
        }

        $model = $isCritical ? 'llama-3.3-70b-versatile' : 'llama3-8b-8192';

        // Susun Konteks Personal Pasien
        $patientContextStr = "";
        if (!empty($context)) {
            $patientContextStr = "INFORMASI KLINIS PASIEN AKTIF:\n"
                . "- Umur: " . ($context['umur'] ?? 'Tidak diketahui') . "\n"
                . "- Jenis Kelamin: " . (($context['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : 'Perempuan') . "\n"
                . "- Tinggi/Berat Badan: " . ($context['tinggi'] ?? '-') . " cm / " . ($context['berat'] ?? '-') . " kg\n"
                . "- Status IMT: " . ($context['imt'] ?? '-') . "\n"
                . "- Riwayat Alergi: " . ($context['alergi'] ?? 'Tidak ada') . "\n\n";
        }

        // RAG Facts Injection
        $ragFactsStr = "";
        if (!empty($context['rag_clinical_facts'])) {
            $ragFactsStr = "REFERENSI KLINIS KNOWLEDGE BASE (RAG):\n";
            foreach ($context['rag_clinical_facts'] as $fact) {
                $ragFactsStr .= "- Penyakit: " . $fact['disease'] . " (ICD-10: " . $fact['icd10'] . ")\n"
                    . "  Panduan Terapi: " . $fact['guidelines'] . "\n"
                    . "  Red Flags: " . $fact['red_flags'] . "\n";
            }
            $ragFactsStr .= "\n";
        }

        // Geospatial World Model Injection
        $geoRiskStr = "";
        if (!empty($context['geospatial_world_model'])) {
            $geoRisk = $context['geospatial_world_model'];
            $geoRiskStr = "SIMULASI GEOSPASIAL WORLD MODEL:\n"
                . "- Status Risiko Wilayah: " . $geoRisk['level_risko_geospasial'] . "\n"
                . "- Deskripsi Risiko: " . $geoRisk['deskripsi_model_dunia'] . "\n";
            if (!empty($geoRisk['klaster_terdampak'])) {
                $geoRiskStr .= "- Klaster Wabah Terdekat:\n";
                foreach ($geoRisk['klaster_terdampak'] as $cluster) {
                    $geoRiskStr .= "  * " . $cluster['nama_penyakit'] . " di " . $cluster['kota'] . " (" . $cluster['kasus_aktif'] . " Kasus aktif, Jarak: " . $cluster['jarak_km'] . " km, Radius Bahaya: " . $cluster['radius_zona_km'] . " km)\n";
                }
            }
            $geoRiskStr .= "\n";
        }

        $systemPrompt = "Anda adalah AI Asisten Dokter Spesialis di Puskesmas E-Health yang menggunakan True Reasoning (Chain of Thought) untuk menganalisis keluhan pasien secara holistik.

$patientContextStr
$ragFactsStr
$geoRiskStr

TUGAS TRUE REASONING (CHAIN OF THOUGHT):
Sebelum memberikan jawaban, lakukan evaluasi logis (True Reasoning) internal di dalam parameter \"reasoning_chain\". Pikirkan langkah-langkah berikut:
1. Hubungkan keluhan pasien dengan riwayat klinis personal (Umur, BMI, Alergi).
2. Hubungkan dengan fakta referensi ICD-10 (RAG) yang disediakan.
3. Evaluasi risiko paparan berdasarkan Geospasial World Model di sekitar lokasi pasien.
4. Identifikasi red-flags kritis untuk keselamatan pasien sebelum merujuk ke poli yang tepat.

Format JSON yang wajib Anda kembalikan (tanpa markdown tambahan):
{
  \"reasoning_chain\": \"Tuliskan secara detail proses berpikir logis, pertimbangan alergi, pencocokan referensi RAG, dan analisis bahaya klaster wabah geospasial setempat...\",
  \"kemungkinan_penyakit\": [\"Penyakit A\", \"Penyakit B\"],
  \"kode_poli\": \"PL-UMM\" | \"PL-GGI\" | \"PL-DLM\" | \"PL-ANK\" | \"PL-OBG\" | \"PL-BDH\" | \"PL-SRF\",
  \"tingkat_urgensi\": \"Rendah\" | \"Sedang\" | \"Tinggi\",
  \"saran_tindakan\": \"Saran tindakan awal di rumah yang aman bagi pasien, memperhatikan pantangan alergi dan risiko penularan setempat\",
  \"confidence_score\": 85
}
Daftar kode_poli:
PL-UMM (Poli Umum), PL-GGI (Poli Gigi), PL-DLM (Poli Penyakit Dalam), PL-ANK (Poli Anak), PL-OBG (Poli Kandungan), PL-BDH (Poli Bedah), PL-SRF (Poli Saraf).
Harap kembalikan HANYA objek JSON valid.";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(12)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => "Keluhan: " . $message]
                ],
                'temperature' => 0.2,
                'response_format' => ['type' => 'json_object']
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                return json_decode($content, true);
            }

            Log::error("Groq API Error: " . $response->body());
        } catch (\Exception $e) {
            Log::error("Groq API Exception: " . $e->getMessage());
        }

        return null;
    }
}
