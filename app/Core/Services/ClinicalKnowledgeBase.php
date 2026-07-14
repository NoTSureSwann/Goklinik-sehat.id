<?php

declare(strict_types=1);

namespace App\Core\Services;

class ClinicalKnowledgeBase
{
    /**
     * Data basis pengetahuan klinis lokal (curated medical RAG reference)
     */
    private static array $knowledgeBase = [
        'influenza' => [
            'icd10' => 'J11',
            'disease' => 'Influenza, virus not identified',
            'guidelines' => 'Anjurkan istirahat total, hidrasi yang cukup (>2 liter/hari), dan pemberian antipiretik (Paracetamol) bila demam. Hindari antibiotik kecuali ada infeksi sekunder bakteri.',
            'red_flags' => 'Sesak napas berat, sianosis, demam tinggi persisten >3 hari.'
        ],
        'dengue' => [
            'icd10' => 'A90',
            'disease' => 'Dengue fever [classical dengue]',
            'guidelines' => 'Pantau asupan cairan oral, cek trombosit berkala (setiap 24 jam), anjurkan bed rest. Hindari obat golongan NSAID (seperti Ibuprofen/Aspirin) karena risiko perdarahan tinggi. Gunakan Paracetamol.',
            'red_flags' => 'Nyeri perut hebat, muntah terus-menerus, perdarahan mukosa/gusi, letargi.'
        ],
        'gastritis' => [
            'icd10' => 'K29.7',
            'disease' => 'Gastritis, unspecified',
            'guidelines' => 'Atur pola makan sedikit tapi sering (small frequent meals), hindari makanan pedas, asam, kafein, dan alkohol. Berikan antasida, antagonis reseptor H2 (Ranitidin), atau PPI (Omeprazole) sebelum makan.',
            'red_flags' => 'Muntah darah (hematemesis), buang air besar hitam (melena), nyeri epigastrium hebat menjalar ke punggung.'
        ],
        'hypertension' => [
            'icd10' => 'I10',
            'disease' => 'Essential (primary) hypertension',
            'guidelines' => 'Modifikasi gaya hidup: diet rendah garam (DASH diet), aktivitas fisik rutin 30 menit/hari. Rujuk untuk penentuan terapi antihipertensi jangka panjang (ACE inhibitor, ARB, atau CCB) jika TD persisten >140/90 mmHg.',
            'red_flags' => 'Nyeri dada, sesak napas mendadak, sakit kepala hebat disertai penglihatan kabur (krisis hipertensi).'
        ],
        'gigi' => [
            'icd10' => 'K04.0',
            'disease' => 'Pulpitis',
            'guidelines' => 'Bilas dengan air hangat/garam, jaga kebersihan mulut. Berikan analgesik NSAID (Asam Mefenamat/Ibuprofen) sementara menunggu perawatan saluran akar atau ekstraksi oleh dokter gigi.',
            'red_flags' => 'Pembengkakan pipi atau leher yang mengganggu jalan napas, demam tinggi disertai kesulitan menelan.'
        ],
        'stunting' => [
            'icd10' => 'E45',
            'disease' => 'Retardation of development following protein-energy malnutrition',
            'guidelines' => 'Intervensi nutrisi 1000 Hari Pertama Kehidupan (HPK). Berikan ASI eksklusif hingga 6 bulan dilanjutkan MPASI kaya protein hewani (telur, ikan, daging). Pantau kurva pertumbuhan KMS.',
            'red_flags' => 'Berat badan tidak naik 2 bulan berturut-turut (faltering growth), diare kronis, tanda-tanda marasmus/kwashiorkor.'
        ]
    ];

    /**
     * Mencari dan meretrieve fakta klinis yang relevan berdasarkan teks keluhan (RAG Retrieval).
     */
    public static function retrieveRelevantFacts(string $symptomText): array
    {
        $relevantFacts = [];
        $symptomTextLower = strtolower($symptomText);

        // Keywords mapping
        $keywordMapping = [
            'flu' => 'influenza', 'pilek' => 'influenza', 'batuk' => 'influenza',
            'dbd' => 'dengue', 'demam berdarah' => 'dengue', 'trombosit' => 'dengue',
            'maag' => 'gastritis', 'lambung' => 'gastritis', 'perih' => 'gastritis', 'ulu hati' => 'gastritis',
            'tensi' => 'hypertension', 'darah tinggi' => 'hypertension', 'hipertensi' => 'hypertension',
            'gigi' => 'gigi', 'gusi' => 'gigi', 'geraham' => 'gigi',
            'stunting' => 'stunting', 'kurus' => 'stunting', 'pendek' => 'stunting', 'gizi buruk' => 'stunting'
        ];

        foreach ($keywordMapping as $keyword => $key) {
            if (str_contains($symptomTextLower, $keyword)) {
                $relevantFacts[] = self::$knowledgeBase[$key];
            }
        }

        // Return unique matches
        return array_values(array_unique($relevantFacts, SORT_REGULAR));
    }
}
