<?php

declare(strict_types=1);

namespace App\Core\Services;

use App\Models\WabahGeospasial;

class GeospatialWorldModel
{
    /**
     * Menghitung jarak bumi antara dua koordinat menggunakan rumus Haversine (dalam km)
     */
    public static function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Menganalisis risiko penularan (Contagion Risk) berdasarkan posisi pasien
     * dan kondisi spasial wabah aktif di sekitarnya.
     */
    public static function evaluatePatientLocationRisk(float $patientLat, float $patientLng, string $symptomText): array
    {
        $activeOutbreaks = WabahGeospasial::all();
        $detectedRisks = [];
        $maxRiskScore = 0.0;
        $contagionMessage = "Lokasi Anda saat ini tergolong aman dari wabah geospasial aktif.";

        foreach ($activeOutbreaks as $outbreak) {
            $distance = self::calculateDistance($patientLat, $patientLng, (float) $outbreak->latitude, (float) $outbreak->longitude);
            $radius = (float) $outbreak->radius_km;

            // Apakah pasien berada di dalam radius wabah?
            if ($distance <= $radius) {
                // Kalkulasi skor risiko: Semakin dekat ke episentrum dan semakin banyak kasus aktif, skor naik
                $distanceFactor = ($radius - $distance) / $radius; // 1.0 (episentrum) s.d 0.0 (luar radius)
                $hazardWeight = $outbreak->tingkat_bahaya === 'Tinggi' ? 3.0 : ($outbreak->tingkat_bahaya === 'Sedang' ? 2.0 : 1.0);
                $casesFactor = min(1.0, (float) $outbreak->kasus_aktif / 50.0);
                
                $riskScore = round(($distanceFactor * 4.0) + ($hazardWeight * 2.0) + ($casesFactor * 4.0), 2);
                
                // Cek kesamaan gejala/penyakit yang diidap dengan nama penyakit wabah
                $isSymptomRelated = false;
                $wabahNameLower = strtolower($outbreak->nama_penyakit);
                $symptomLower = strtolower($symptomText);
                if (str_contains($symptomLower, $wabahNameLower) || str_contains($wabahNameLower, $symptomLower)) {
                    $isSymptomRelated = true;
                } else {
                    $words = explode(' ', $wabahNameLower);
                    foreach ($words as $word) {
                        if (strlen($word) >= 4 && str_contains($symptomLower, $word)) {
                            $isSymptomRelated = true;
                            break;
                        }
                    }
                }

                if ($isSymptomRelated) {
                    $riskScore += 2.0; // Naikkan skor risiko karena keluhan cocok dengan wabah setempat
                }

                if ($riskScore > $maxRiskScore) {
                    $maxRiskScore = $riskScore;
                }

                $detectedRisks[] = [
                    'nama_penyakit' => $outbreak->nama_penyakit,
                    'kota' => $outbreak->kota,
                    'jarak_km' => round($distance, 2),
                    'radius_zona_km' => $radius,
                    'kasus_aktif' => $outbreak->kasus_aktif,
                    'tingkat_bahaya' => $outbreak->tingkat_bahaya,
                    'is_gejala_cocok' => $isSymptomRelated,
                    'skor_paparan' => $riskScore,
                ];
            }
        }

        // Tentukan tingkat bahaya kumulatif dan pesan rekomendasi geospasial
        $cumulativeLevel = 'Aman';
        if ($maxRiskScore >= 7.0) {
            $cumulativeLevel = 'Sangat Bahaya (Episentrum)';
            $contagionMessage = "Peringatan! Lokasi Anda berada dekat sekali dengan klaster penularan tinggi penyakit geospasial. Kurangi aktivitas luar ruangan dan segera periksakan diri jika keluhan berlanjut.";
        } elseif ($maxRiskScore >= 4.0) {
            $cumulativeLevel = 'Bahaya Sedang';
            $contagionMessage = "Waspada! Terdeteksi aktivitas penularan sedang penyakit geospasial di wilayah pemukiman Anda.";
        }

        return [
            'level_risko_geospasial' => $cumulativeLevel,
            'skor_risiko_maksimal' => $maxRiskScore,
            'deskripsi_model_dunia' => $contagionMessage,
            'klaster_terdampak' => $detectedRisks
        ];
    }

    /**
     * Memproyeksikan penyebaran spasial wabah di masa depan (simulasi R0 / pertumbuhan epidemiologis)
     * Ini merepresentasikan kemampuan "World Model" untuk mensimulasikan keadaan dunia spasial.
     */
    public static function simulateOutbreakSpreadProjection(WabahGeospasial $wabah, int $daysAhead = 14): array
    {
        // Anggap R0 dasar (transmission rate) berdasarkan tingkat bahaya
        $r0 = 1.2; // Sedang
        if ($wabah->tingkat_bahaya === 'Tinggi') {
            $r0 = 1.8;
        } elseif ($wabah->tingkat_bahaya === 'Rendah') {
            $r0 = 0.95;
        }

        // Hitung eksponensial penularan: Nt = N0 * (r0 ^ (t / serial_interval))
        // serial interval penularan diasumsikan 4 hari
        $serialInterval = 4.0;
        $timeRatio = $daysAhead / $serialInterval;
        
        $projectedCases = round($wabah->kasus_aktif * pow($r0, $timeRatio));
        
        // Radius bertambah seiring bertambahnya kasus: Radius_t = Radius_0 * sqrt(Kasus_t / Kasus_0)
        $projectedRadius = round($wabah->radius_km * sqrt(max(1.0, (float) $projectedCases / max(1.0, (float) $wabah->kasus_aktif))), 2);

        return [
            'nama_penyakit' => $wabah->nama_penyakit,
            'hari_simulasi' => $daysAhead,
            'kasus_saat_ini' => $wabah->kasus_aktif,
            'proyeksi_kasus' => (int) $projectedCases,
            'radius_saat_ini_km' => $wabah->radius_km,
            'proyeksi_radius_km' => $projectedRadius,
            'tingkat_ancaman_proyeksi' => $projectedCases > 25 ? 'Tinggi' : ($projectedCases > 10 ? 'Sedang' : 'Rendah'),
        ];
    }
}
