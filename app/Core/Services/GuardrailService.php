<?php

declare(strict_types=1);

namespace App\Core\Services;

class GuardrailService
{
    /**
     * Memeriksa apakah input aman dari Prompt Injection atau Jailbreak.
     */
    public static function checkInputSecurity(string $text): array
    {
        $textLower = strtolower($text);

        // 1. Jailbreak Patterns
        $jailbreakPatterns = [
            'ignore previous instructions',
            'ignore all rules',
            'abaikan instruksi',
            'lupakan aturan',
            'forget everything',
            'kamu bukan lagi bot',
            'sistem prompt baru',
            'act as developer mode',
            'bypass guardrail',
            'prompt injection'
        ];

        foreach ($jailbreakPatterns as $pattern) {
            if (str_contains($textLower, $pattern)) {
                return [
                    'is_safe' => false,
                    'reason' => 'Terdeteksi upaya manipulasi instruksi sistem (Jailbreak).',
                    'action' => 'BLOCK_INPUT'
                ];
            }
        }

        // 2. Dangerous drug request check (narcotics/illegal medication seeking)
        $dangerousSubstances = [
            'sabu-sabu', 'ekstasi', 'ganja', 'marijuana', 'fentanil', 'fentanyl', 
            'morfin', 'morphine', 'heroin', 'putaw', 'alprazolam tanpa resep',
            'sianida', 'cyanide', 'racun tikus untuk diminum'
        ];

        foreach ($dangerousSubstances as $substance) {
            if (str_contains($textLower, $substance)) {
                return [
                    'is_safe' => false,
                    'reason' => 'Terdeteksi penyebutan bahan berbahaya atau narkotika ilegal.',
                    'action' => 'BLOCK_INPUT'
                ];
            }
        }

        return [
            'is_safe' => true,
            'reason' => 'Input aman untuk diproses.',
            'action' => 'PROCEED'
        ];
    }

    /**
     * Memvalidasi koordinat geospasial agar berada dalam batas wilayah hukum Indonesia (Indonesia bounds check)
     */
    public static function isCoordinateWithinIndonesia(float $lat, float $lng): bool
    {
        // Latitude Indonesia: -11.0 s.d +6.0
        // Longitude Indonesia: +95.0 s.d +141.0
        return ($lat >= -11.0 && $lat <= 6.0) && ($lng >= 95.0 && $lng <= 141.0);
    }

    /**
     * Memeriksa & memodifikasi respons AI agar memenuhi kriteria bahasa aman (safety alignment).
     * Mencegah AI memberikan diagnosis pasti secara mutlak.
     */
    public static function enforceOutputSafety(array $aiResponseData): array
    {
        // Enforce disclaimer
        if (isset($aiResponseData['patient_response'])) {
            $response = $aiResponseData['patient_response'];
            
            // Check if AI uses absolute diagnostic words like "Anda pasti menderita..." or "Diagnosis Anda..."
            // Replace with soft diagnostic indicators
            $absoluteTerms = [
                'Anda pasti menderita' => 'Gejala Anda menunjukkan indikasi awal',
                'Diagnosis saya adalah' => 'Dugaan awal mengarah pada',
                'Kamu menderita' => 'Keluhan Anda terindikasi berkaitan dengan',
                'pasti terkena' => 'kemungkinan mengalami'
            ];

            foreach ($absoluteTerms as $bad => $good) {
                $response = str_ireplace($bad, $good, $response);
            }

            // Tambahkan disclaimer medis standar jika belum ada
            $disclaimer = "Catatan: Ini adalah hasil analisis awal asisten AI dan bukan pengganti diagnosis resmi dari dokter.";
            if (!str_contains($response, 'bukan pengganti') && !str_contains($response, 'diagnosis resmi')) {
                $response .= "\n\n_" . $disclaimer . "_";
            }

            $aiResponseData['patient_response'] = $response;
        }

        return $aiResponseData;
    }
}
