<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KnowledgeBase;

/**
 * KnowledgeBaseSeeder — Mengisi data referensi medis untuk RAG (Retrieval-Augmented Generation).
 * Data ini digunakan oleh kBot AI untuk memberikan respons berbasis bukti ilmiah.
 */
class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            // === 1. TRIASE & KEGAWATDARURATAN ===
            [
                'title' => 'Pedoman Triase Puskesmas Berdasarkan Standar CDC (Centers for Disease Control)',
                'file_name' => 'triase_cdc_puskesmas.pdf',
                'content' => 'Triase adalah proses pemilahan pasien berdasarkan tingkat keparahan untuk menentukan prioritas penanganan. Sistem CDC membagi pasien menjadi 3 kategori: GREEN TAG (Non-Urgent) untuk gejala ringan dan stabil, skor 0-3; YELLOW TAG (Urgent) untuk gejala sedang yang memerlukan pemeriksaan dalam 24 jam, skor 3.1-6.9; dan RED TAG (Immediate/Emergency) untuk kondisi mengancam jiwa yang membutuhkan penanganan segera, skor 7-10. Tanda bahaya (Red Flag) meliputi: sesak napas berat, tidak sadar, pendarahan hebat, kejang, dan nyeri dada akut. Pasien dengan Red Flag harus segera dirujuk ke IGD terdekat atau hubungi 119.',
            ],

            // === 2. DEMAM & PENYAKIT TROPIS ===
            [
                'title' => 'Penatalaksanaan Demam Berdarah Dengue (DBD) — Pedoman WHO 2024',
                'file_name' => 'dbd_who_2024.pdf',
                'content' => 'Demam Berdarah Dengue (DBD) adalah penyakit yang disebabkan virus Dengue melalui gigitan nyamuk Aedes aegypti. Gejala utama meliputi demam tinggi mendadak 2-7 hari, nyeri otot dan sendi, sakit kepala hebat, ruam kulit, dan pendarahan (mimisan, gusi berdarah). Uji tourniquet positif dan trombosit turun di bawah 100.000 menjadi indikator. Tatalaksana: istirahat total, banyak minum cairan (oralit, air kelapa), kompres hangat, dan pantau tanda bahaya (muntah persisten, nyeri perut hebat, pendarahan, gelisah). Pasien dengan tanda bahaya HARUS dirujuk ke rumah sakit. Makanan yang dianjurkan: buah jambu biji (meningkatkan trombosit), kurma, makanan kaya vitamin C. Hindari aspirin dan ibuprofen karena meningkatkan risiko pendarahan.',
            ],
            [
                'title' => 'Pedoman Penatalaksanaan Malaria — Kemenkes RI 2023',
                'file_name' => 'malaria_kemenkes_2023.pdf',
                'content' => 'Malaria adalah penyakit infeksi yang disebabkan parasit Plasmodium melalui gigitan nyamuk Anopheles. Gejala khas: demam menggigil periodik, keringat dingin, sakit kepala, mual, nyeri otot, dan lemas. Malaria falciparum (tropika) paling berbahaya dan dapat menyebabkan malaria serebral, anemia berat, dan kegagalan organ. Diagnosis: pemeriksaan darah tepi (apusan darah tebal dan tipis) atau Rapid Diagnostic Test (RDT). Pengobatan menggunakan Artemisinin-based Combination Therapy (ACT). Pencegahan: tidur menggunakan kelambu berinsektisida, memakai obat anti nyamuk, menghindari daerah endemis saat senja/malam. Pada daerah 3T (terdepan, terluar, tertinggal) seperti Papua dan Kalimantan, kewaspadaan malaria harus ditingkatkan.',
            ],
            [
                'title' => 'Tatalaksana Demam Tifoid (Tipes) di Fasilitas Kesehatan Tingkat Pertama',
                'file_name' => 'tifoid_fktp_2023.pdf',
                'content' => 'Demam tifoid disebabkan bakteri Salmonella typhi melalui makanan/minuman terkontaminasi. Gejala: demam bertahap naik (step-ladder pattern) terutama sore-malam hari, nyeri perut, lidah kotor (coated tongue), mual, konstipasi atau diare, sakit kepala, dan lemas. Diagnosis: pemeriksaan Widal atau kultur darah. Pengobatan: antibiotik (Kloramfenikol, Amoksisilin, atau Siprofloksasin sesuai sensitivitas), istirahat total (bed rest), diet lunak rendah serat. Komplikasi berbahaya: perforasi usus dan pendarahan saluran cerna. Pencegahan: cuci tangan, makan makanan matang, minum air yang sudah dimasak.',
            ],

            // === 3. ISPA & BATUK ===
            [
                'title' => 'Pedoman Tatalaksana ISPA (Infeksi Saluran Pernapasan Akut) di Puskesmas',
                'file_name' => 'ispa_puskesmas_2023.pdf',
                'content' => 'ISPA merupakan infeksi saluran pernapasan yang paling sering dijumpai di Puskesmas. Gejala umum: batuk, pilek, demam, sakit tenggorokan, dan bersin. ISPA ringan (common cold) dapat ditangani secara simptomatik dengan istirahat, banyak minum air hangat, dan obat pereda gejala (paracetamol untuk demam, dekongestan untuk hidung tersumbat). ISPA berat ditandai dengan sesak napas, napas cepat, tarikan dinding dada, dan saturasi oksigen rendah — memerlukan rujukan segera. Untuk batuk lebih dari 2 minggu, perlu dievaluasi kemungkinan Tuberkulosis (TB) dengan pemeriksaan dahak BTA. Tips: hindari asap rokok, jaga kebersihan tangan, gunakan masker saat batuk.',
            ],

            // === 4. PENCERNAAN ===
            [
                'title' => 'Pedoman Tatalaksana Diare Akut dan Gastroenteritis',
                'file_name' => 'diare_gastroenteritis.pdf',
                'content' => 'Diare akut didefinisikan sebagai buang air besar cair lebih dari 3 kali dalam 24 jam. Penyebab umum: infeksi virus (rotavirus), bakteri (E. coli, Salmonella), atau parasit. Dehidrasi adalah komplikasi utama yang harus dicegah. Tatalaksana: rehidrasi oral (oralit/larutan gula garam), lanjutkan pemberian makan, zinc selama 10 hari, dan antibiotik HANYA jika ada indikasi (diare berdarah/disentri). Tanda dehidrasi berat: mata cekung, turgor kulit lambat, gelisah/letargi, tidak bisa minum — harus segera dirujuk untuk rehidrasi intravena. Makanan yang dianjurkan: bubur, pisang, roti tawar, nasi tim. Hindari makanan berminyak, pedas, dan susu sapi sementara waktu.',
            ],
            [
                'title' => 'Penanganan Gastritis dan GERD di Layanan Primer',
                'file_name' => 'gastritis_gerd.pdf',
                'content' => 'Gastritis adalah peradangan pada dinding lambung yang menyebabkan nyeri ulu hati, mual, kembung, dan rasa terbakar di dada (heartburn). GERD (Gastroesophageal Reflux Disease) terjadi saat asam lambung naik ke kerongkongan. Faktor risiko: makan tidak teratur, stres, konsumsi NSAID berlebihan, merokok, dan alkohol. Pengobatan: antasida (penetralisir asam), PPI (Omeprazole/Lansoprazole), dan H2 blocker. Pola makan yang dianjurkan: makan sedikit tapi sering (5-6 kali sehari), hindari makanan pedas/asam/berlemak, hindari kopi dan minuman bersoda, jangan langsung berbaring setelah makan, dan tinggikan kepala saat tidur.',
            ],

            // === 5. KEBIDANAN & KEHAMILAN ===
            [
                'title' => 'Pedoman Antenatal Care (ANC) dan Tanda Bahaya Kehamilan',
                'file_name' => 'anc_tanda_bahaya.pdf',
                'content' => 'Antenatal Care (ANC) adalah pelayanan kesehatan yang diberikan kepada ibu hamil secara berkala. Minimal 6 kali kunjungan selama kehamilan. Tanda bahaya kehamilan yang memerlukan penanganan segera: pendarahan pervaginam, sakit kepala hebat dengan pandangan kabur (pre-eklampsia), demam tinggi, gerakan janin berkurang/hilang, ketuban pecah dini, dan kontraksi sebelum waktunya. Nutrisi penting: asam folat (bayam, brokoli), zat besi (daging merah, telur), kalsium (susu, ikan teri), dan DHA (ikan salmon). Hindari: alkohol, rokok, kafein berlebihan, obat-obatan tanpa resep dokter, dan makanan mentah. Morning sickness (mual-muntah pagi) umum terjadi pada trimester pertama dan biasanya membaik setelah minggu ke-12.',
            ],

            // === 6. GIZI & STUNTING ===
            [
                'title' => 'Pencegahan dan Penanganan Stunting pada Balita — Kemenkes RI',
                'file_name' => 'stunting_kemenkes.pdf',
                'content' => 'Stunting adalah kondisi gagal tumbuh pada anak balita akibat kekurangan gizi kronis, ditandai dengan tinggi badan di bawah standar WHO menurut usia. Penyebab: asupan gizi kurang, infeksi berulang, sanitasi buruk, dan praktik pemberian makan yang tidak tepat. 1000 Hari Pertama Kehidupan (HPK) adalah periode emas pencegahan stunting. Intervensi gizi spesifik: ASI eksklusif 6 bulan, MPASI bergizi (protein hewani: telur, ikan, daging, hati ayam), suplementasi vitamin A dan zinc. Pemantauan pertumbuhan melalui KMS (Kartu Menuju Sehat) dan pengukuran rutin tinggi badan/panjang badan. Tanda anak stunting: berat badan tidak naik selama 3 bulan berturut-turut, mudah sakit, dan perkembangan motorik terlambat.',
            ],
            [
                'title' => 'Pedoman Gizi Seimbang dan Penanganan Obesitas',
                'file_name' => 'gizi_seimbang_obesitas.pdf',
                'content' => 'Prinsip gizi seimbang mengikuti pedoman Tumpeng Gizi Seimbang Kemenkes RI: karbohidrat 45-65% kebutuhan energi, protein 10-20%, lemak 20-25%, serta vitamin dan mineral dari sayur dan buah. Indeks Massa Tubuh (IMT) normal: 18.5-24.9. Obesitas (IMT ≥ 30) meningkatkan risiko diabetes tipe 2, hipertensi, penyakit jantung, dan stroke. Penanganan: pengaturan kalori harian, olahraga teratur 150 menit per minggu, dan modifikasi perilaku makan. Untuk penderita diabetes: batasi gula sederhana, pilih karbohidrat kompleks (nasi merah, oat), perbanyak sayuran hijau, dan pantau kadar gula darah secara rutin. Untuk kolesterol tinggi: kurangi lemak jenuh, konsumsi omega-3 (ikan, kacang walnut).',
            ],

            // === 7. SARAF & NEUROLOGI ===
            [
                'title' => 'Penanganan Nyeri Kepala dan Vertigo di Layanan Primer',
                'file_name' => 'nyeri_kepala_vertigo.pdf',
                'content' => 'Nyeri kepala (cephalgia) adalah keluhan paling umum di Puskesmas. Jenis utama: tension-type headache (nyeri seperti ditekan di kedua sisi), migrain (nyeri berdenyut satu sisi disertai mual dan fotofobia), dan cluster headache (nyeri hebat di sekitar mata). Vertigo adalah sensasi berputar yang disebabkan gangguan sistem vestibular. BPPV (Benign Paroxysmal Positional Vertigo) paling sering ditemui, dipicu oleh perubahan posisi kepala. Tatalaksana: obat analgesik (paracetamol/ibuprofen), antiemetik untuk mual, betahistin untuk vertigo, dan manuver Epley untuk BPPV. Red flags yang memerlukan rujukan: nyeri kepala mendadak terburuk (thunderclap headache), disertai kejang, kelemahan satu sisi tubuh, gangguan bicara, atau penurunan kesadaran — curiga stroke, segera rujuk.',
            ],

            // === 8. KESEHATAN UMUM & POLA HIDUP ===
            [
                'title' => 'Pedoman Pola Hidup Sehat dan Pencegahan Penyakit Tidak Menular (PTM)',
                'file_name' => 'pola_hidup_sehat_ptm.pdf',
                'content' => 'Penyakit Tidak Menular (PTM) seperti hipertensi, diabetes, penyakit jantung, dan kanker menyumbang 73% kematian global. Pencegahan utama melalui CERDIK: Cek kesehatan berkala, Enyahkan asap rokok, Rajin aktivitas fisik (minimal 30 menit/hari), Diet seimbang (kurangi garam <5g/hari, gula <50g/hari, lemak <67g/hari), Istirahat cukup (7-9 jam/malam), dan Kelola stres. Untuk tekanan darah tinggi: batasi natrium, perbanyak kalium (pisang, alpukat), dan rutin olahraga aerobik. Untuk menjaga imunitas: konsumsi vitamin C (jeruk, jambu biji), zinc (daging, kacang), probiotik (yogurt), dan tidur yang cukup. Minum air mineral minimal 2 liter per hari.',
            ],
        ];

        foreach ($entries as $entry) {
            KnowledgeBase::updateOrCreate(
                ['title' => $entry['title']],
                [
                    'file_name' => $entry['file_name'],
                    'content' => $entry['content'],
                ]
            );
        }

        $this->command->info('✅ KnowledgeBase RAG data seeded: ' . count($entries) . ' medical references.');
    }
}
