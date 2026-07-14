# Goklinik-Sehat.id 🚀 (Puskesmas & Klinik Pintar terintegrasi AI)

Proyek ini adalah prototipe canggih **Rancang Bangun Sistem Informasi Puskesmas Terintegrasi Chatbot AI** dengan pendekatan **Agile Methodology**. Dirancang untuk menembus standar publikasi Jurnal Nasional Terakreditasi (Sinta 2 / Sinta 3), sistem ini mengawinkan kerangka kerja Laravel dengan algoritma *Machine Learning* tanpa harus bergantung pada *Microservice* Python eksternal.

## 🌟 Arsitektur Sistem (Visualisasi Diagram)

Berikut adalah diagram alir dari arsitektur *Vector Space Model* pada integrasi *kBot AI*:

```mermaid
graph TD
    A[Pasien Menginput Keluhan] --> B(kBot Analyzer Service)
    B --> C{Pembersihan & Ekstraksi NLP}
    C -->|Simpanan Memori| D[Build Vocabulary Vector]
    
    subgraph "Vector Space Model (VSM) - Algoritma Lanjut"
        D --> E[Hitung TF-IDF & IDF Smoothing]
        E --> F[Kalkulasi Dot Product]
        F --> G[Kalkulasi Vektor Magnitude]
        G --> H((Cosine Similarity))
    end
    
    H -->|Ambil Konteks Tertinggi| I[RAG: Retrieval-Augmented Generation]
    C --> J{Penilaian Keparahan / Severity}
    
    subgraph "Statistik Kuantum / Aktivasi Neural"
        J --> K[Base Raw Score]
        K --> L(Fungsi Sigmoid: f-x = 1 / 1 + e^-x)
        L --> M[Skala Probabilitas Ternormalisasi 0-10]
    end
    
    M --> N[Penentuan CDC Triage]
    I --> O[Penyusunan Respons Ramah Awam]
    N --> O
    O --> P[Output UI kBot]
```

## 🛠 Metode Pengembangan (Agile)
Aplikasi ini dikembangkan menggunakan metode **Agile (Scrum Iterative)**:
1. **Iterasi 1:** Rancang Bangun CRUD Dasar, Autentikasi Role-Based (Pasien, Dokter, Farmasi, Admin), & *Database Schema*.
2. **Iterasi 2:** Integrasi UI Modern dengan dukungan *Fluid Typography* (Responsif untuk 32+ perangkat layar).
3. **Iterasi 3:** Pembangunan *WebSockets Real-Time* & Penumpas *N+1 Queries* (Big O Notation Optimization) pada *Dashboard*.
4. **Iterasi 4:** Pembangunan Model RAG (*Retrieval-Augmented Generation*) & Analisis Triase.
5. **Iterasi 5 (Final):** Injeksi kalkulasi Vektor Murni (*Cosine Similarity*) dan *Sigmoid Activation* ke dalam *Controller* Laravel (Eliminasi *Python Server Dependency*).

## 🧮 Algoritma & Matematika Lanjut

Proyek ini berhasil melampaui batasan sistem informasi tradisional dengan mengimplementasikan matematika tingkat lanjut (kalkulus dan aljabar linear) ke dalam bahasa PHP murni:

### 1. Vector Space Model & Cosine Similarity
Pencarian basis pengetahuan medis tidak menggunakan SQL `LIKE`, melainkan mengubah keluhan menjadi vektor spasial (*Spatial Vector*). 
- Rumus yang diterapkan: $\cos(\theta) = \frac{\mathbf{A} \cdot \mathbf{B}}{\|\mathbf{A}\| \|\mathbf{B}\|}$
- Mengukur sudut kedekatan antara vektor keluhan pasien ($A$) dengan vektor dokumen jurnal medis ($B$). Semakin mendekati 1, semakin relevan.

### 2. Fungsi Aktivasi Sigmoid (Normalisasi Keparahan)
Skor keparahan (*Severity*) dihitung dari ekstraksi jumlah gejala (*Symptoms*), rentang waktu (*Duration*), dan kata kunci darurat (*Emergency Keywords*). Skor mentah dinormalisasi menggunakan fungsi Sigmoid:
- $f(x) = \frac{1}{1 + e^{-(x - \mu)}}$
Fungsi ini (biasa digunakan di *Neural Networks* & Mekanika Statistik) menjaga agar distribusi tingkat keparahan (*Green Tag*, *Yellow Tag*, *Red Tag*) bergeser secara mulus menjadi probabilitas 0 hingga 1.

### 3. N+1 Query Eliminator (Optimasi Kompleksitas Waktu)
Demi menunjang *deployment* pada *cPanel* standar tanpa harus mengalami hambatan (bottleneck), aplikasi ini mereduksi kerumitan relasi *Database* (Time Complexity) dari $O(N)$ menjadi $O(1)$ dengan pemanfaatan *Eager Loading* `->with([...])` yang mutlak pada *Dashboard Controller*.

## 🚀 Fitur Unggulan
- **Push Notification / Real-time Board:** Menggunakan Laravel Reverb (WebSockets).
- **Pembayaran Modern:** Struktur dinamis untuk (Cash, QRIS, Virtual Account Goklinik).
- **Auto-Login:** Mereduksi hambatan pendaftaran *(friction)* bagi pengguna lansia/awam.
- **Role-Based Fast Fill:** Kredensial *dummy* (*One-click login*) untuk Admin, Dokter, & Farmasi guna mempermudah uji coba Sidang.

## 🖥 Cara Instalasi (Local)
1. `git clone https://github.com/USERNAME/Goklinik-sehat.id.git`
2. `composer install` & `npm install && npm run build`
3. Sesuaikan `.env` (pastikan `AI_ENGINE_PROVIDER=rule_based` agar VSM aktif luring).
4. `php artisan migrate:fresh --seed`
5. `php artisan serve`
