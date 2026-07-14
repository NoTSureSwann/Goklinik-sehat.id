<?php

declare(strict_types=1);

namespace App\Core\UseCases;

use App\Core\Adapters\FlaskAIEngineAdapter;
use App\Core\Adapters\GroqAIEngineAdapter;
use App\Core\Services\ClinicalKnowledgeBase;
use App\Core\Services\GeospatialWorldModel;
use App\Core\Services\GuardrailService;
use App\Models\Poli;
use Illuminate\Support\Facades\Log;

class AnalyzeSymptomUseCase
{
    protected GroqAIEngineAdapter $groqAdapter;
    protected FlaskAIEngineAdapter $flaskAdapter;

    public function __construct(
        GroqAIEngineAdapter $groqAdapter,
        FlaskAIEngineAdapter $flaskAdapter
    ) {
        $this->groqAdapter = $groqAdapter;
        $this->flaskAdapter = $flaskAdapter;
    }

    /**
     * Menganalisis keluhan keluhan pasien dengan strategi toleransi kesalahan (fault-tolerant fallback).
     */
    public function execute(string $message, array $patientContext = []): array
    {
        // 1. Input Guardrail Check
        $securityCheck = GuardrailService::checkInputSecurity($message);
        if (!$securityCheck['is_safe']) {
            return [
                'status' => 'blocked',
                'data' => [
                    'kemungkinan_penyakit' => ['Safety Intercepted'],
                    'rekomendasi_poli_id' => null,
                    'rekomendasi_poli_nama' => 'Poli Umum',
                    'tingkat_urgensi' => 'Rendah',
                    'saran_tindakan' => $securityCheck['reason'],
                    'confidence_score' => 100,
                    'reasoning_chain' => 'Input blocked by Guardrail: dangerous substance or jailbreak attempt detected.'
                ]
            ];
        }

        // 2. Retrieve RAG Clinical Facts
        $ragFacts = ClinicalKnowledgeBase::retrieveRelevantFacts($message);
        $patientContext['rag_clinical_facts'] = $ragFacts;

        // 3. Evaluate Geospatial World Model if location coordinates are provided
        if (isset($patientContext['latitude']) && isset($patientContext['longitude'])) {
            $lat = (float) $patientContext['latitude'];
            $lng = (float) $patientContext['longitude'];

            if (GuardrailService::isCoordinateWithinIndonesia($lat, $lng)) {
                $geoRisk = GeospatialWorldModel::evaluatePatientLocationRisk($lat, $lng, $message);
                $patientContext['geospatial_world_model'] = $geoRisk;
            }
        }

        // 4. Jalankan Analisis Menggunakan Adapter Groq (Generative LLM - Terkuat)
        $groqResult = $this->groqAdapter->analyze($message, $patientContext);
        if ($groqResult && isset($groqResult['kode_poli'])) {
            $formatted = $this->formatResult($groqResult);
            
            // Enforce Output Guardrail Safety
            $formatted['data'] = GuardrailService::enforceOutputSafety([
                'kemungkinan_penyakit' => $formatted['data']['kemungkinan_penyakit'],
                'rekomendasi_poli_id' => $formatted['data']['rekomendasi_poli_id'],
                'rekomendasi_poli_nama' => $formatted['data']['rekomendasi_poli_nama'],
                'tingkat_urgensi' => $formatted['data']['tingkat_urgensi'],
                'patient_response' => $formatted['data']['saran_tindakan'],
                'saran_tindakan' => $formatted['data']['saran_tindakan'],
                'confidence_score' => $formatted['data']['confidence_score'],
                'reasoning_chain' => $groqResult['reasoning_chain'] ?? 'True Reasoning completed.'
            ]);
            
            return $formatted;
        }

        Log::warning('Groq API failed. Falling back to local Python NLP microservice...');

        // 5. Fallback ke Adapter Flask (NLP Microservice Lokal)
        $flaskResult = $this->flaskAdapter->analyze($message, $patientContext);
        if ($flaskResult && isset($flaskResult['status']) && $flaskResult['status'] === 'success') {
            $data = $flaskResult['parameter_2']['nlp_classification'] ?? [];
            
            $formatted = [
                'status' => 'success',
                'data' => [
                    'kemungkinan_penyakit' => $flaskResult['parameter_2']['extracted_entities'] ?? ['Gejala Non-Spesifik'],
                    'rekomendasi_poli_id' => $data['poli_id'] ?? null,
                    'rekomendasi_poli_nama' => $data['doctor'] ?? 'Poli Umum',
                    'tingkat_urgensi' => $flaskResult['parameter_2']['statistical_quartiles']['cdc_triage'] ?? 'Sedang',
                    'saran_tindakan' => $flaskResult['parameter_1'] ?? 'Harap segera periksakan diri ke dokter.',
                    'confidence_score' => ($data['confidence'] ?? 0.5) * 100,
                    'reasoning_chain' => 'Flask backup server reasoning applied.'
                ]
            ];

            $formatted['data'] = GuardrailService::enforceOutputSafety([
                'kemungkinan_penyakit' => $formatted['data']['kemungkinan_penyakit'],
                'rekomendasi_poli_id' => $formatted['data']['rekomendasi_poli_id'],
                'rekomendasi_poli_nama' => $formatted['data']['rekomendasi_poli_nama'],
                'tingkat_urgensi' => $formatted['data']['tingkat_urgensi'],
                'patient_response' => $formatted['data']['saran_tindakan'],
                'saran_tindakan' => $formatted['data']['saran_tindakan'],
                'confidence_score' => $formatted['data']['confidence_score'],
                'reasoning_chain' => $formatted['data']['reasoning_chain']
            ]);

            return $formatted;
        }

        Log::warning('Flask microservice failed. Falling back to hardcoded regex rule engine...');

        // 6. Fallback Terakhir ke Local Rule-Based Engine (Uptime Puskesmas 100%)
        $fallback = $this->localRegexFallback($message);
        $fallback['data'] = GuardrailService::enforceOutputSafety([
            'kemungkinan_penyakit' => $fallback['data']['kemungkinan_penyakit'],
            'rekomendasi_poli_id' => $fallback['data']['rekomendasi_poli_id'],
            'rekomendasi_poli_nama' => $fallback['data']['rekomendasi_poli_nama'],
            'tingkat_urgensi' => $fallback['data']['tingkat_urgensi'],
            'patient_response' => $fallback['data']['saran_tindakan'],
            'saran_tindakan' => $fallback['data']['saran_tindakan'],
            'confidence_score' => $fallback['data']['confidence_score'],
            'reasoning_chain' => 'Local regex pattern matching rule applied.'
        ]);

        return $fallback;
    }

    protected function formatResult(array $result): array
    {
        $poli = Poli::query()->where('kode_poli', '=', $result['kode_poli'], 'and')->first();
        
        return [
            'status' => 'success',
            'data' => [
                'kemungkinan_penyakit' => $result['kemungkinan_penyakit'] ?? ['Gejala Spesifik'],
                'rekomendasi_poli_id' => $poli ? $poli->id : null,
                'rekomendasi_poli_nama' => $poli ? $poli->nama_poli : 'Poli Umum',
                'tingkat_urgensi' => $result['tingkat_urgensi'] ?? 'Rendah',
                'saran_tindakan' => $result['saran_tindakan'] ?? 'Konsultasikan ke dokter.',
                'confidence_score' => $result['confidence_score'] ?? 75
            ]
        ];
    }

    protected function localRegexFallback(string $message): array
    {
        $messageLower = strtolower($message);
        
        $poliCode = 'PL-UMM';
        $poliName = 'Poli Umum';
        $penyakit = ['Gejala Umum'];
        $urgensi = 'Rendah';
        $saran = 'Minum air putih secukupnya dan istirahat yang cukup. Jika keluhan berlanjut hubungi puskesmas.';

        if (str_contains($messageLower, 'gigi') || str_contains($messageLower, 'gusi')) {
            $poliCode = 'PL-GGI';
            $poliName = 'Poli Gigi';
            $penyakit = ['Masalah Kesehatan Gigi/Mulut'];
            $saran = 'Hindari makanan manis/panas/dingin untuk sementara waktu. Kumur dengan air garam hangat.';
        } elseif (str_contains($messageLower, 'hamil') || str_contains($messageLower, 'kandungan') || str_contains($messageLower, 'janin')) {
            $poliCode = 'PL-OBG';
            $poliName = 'Poli Kandungan';
            $penyakit = ['Kehamilan / Obstetri'];
            $saran = 'Konsumsi vitamin asam folat, hindari aktivitas berat, dan jadwalkan USG rutin.';
        } elseif (str_contains($messageLower, 'anak') || str_contains($messageLower, 'bayi') || str_contains($messageLower, 'balita')) {
            $poliCode = 'PL-ANK';
            $poliName = 'Poli Anak';
            $penyakit = ['Pediatri Umum'];
            $saran = 'Pantau suhu tubuh anak. Pastikan hidrasi tercukupi lewat ASI/air putih.';
        } elseif (str_contains($messageLower, 'jantung') || str_contains($messageLower, 'dada sesak') || str_contains($messageLower, 'stroke')) {
            $poliCode = 'PL-DLM';
            $poliName = 'Poli Penyakit Dalam';
            $penyakit = ['Kardiovaskular / Urgen'];
            $urgensi = 'Tinggi';
            $saran = 'Peringatan! Istirahat total, segera hubungi ambulans (119) atau bawa ke IGD terdekat jika nyeri bertambah berat.';
        }

        $poli = Poli::query()->where('kode_poli', '=', $poliCode, 'and')->first();

        return [
            'status' => 'success',
            'data' => [
                'kemungkinan_penyakit' => $penyakit,
                'rekomendasi_poli_id' => $poli ? $poli->id : null,
                'rekomendasi_poli_nama' => $poli ? $poli->nama_poli : $poliName,
                'tingkat_urgensi' => $urgensi,
                'saran_tindakan' => $saran,
                'confidence_score' => 60
            ]
        ];
    }
}
