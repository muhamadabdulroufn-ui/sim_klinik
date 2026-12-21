# PRD — Sistem Informasi Manajemen (SIM) & CRM Klinik Pratama UNUSA
*(Spesifikasi Form Login, Registrasi, Skrining Mandiri, Dashboard Multi-Role, Dark Mode & Bilingual)*

> **Dokumen:** Product Requirement Document (PRD) — Fase 2 (Aplikasi SIM)  
> **Referensi Dokumen:** `BUSINESS CASE.docx`, `SKPL SIM KLINIK PRATAMA UNUSA.docx`, dan `DPPL_SIM_KLINIK.docx` di folder `dokumen&referensi/`  
> **Client:** Dr. David Sajid Muhammad — Penanggung Jawab Klinis Klinik Pratama UNUSA  
> **Tech Stack:** Laravel Blade + Tailwind CSS v4 + Alpine.js + Vite + Motion + GSAP + Lenis + Three.js  
> **Standar Desain:** Kategori `software` mengacu pada `.agents/rules/frontend-design.md` (WCAG AA, Anti-Slop, Form Explicit Labels, Dense Data Tables)  
> **Sistem Desain:** Dark/Light Mode, Bilingual (ID/EN), Sidebar Navigation, Palet KLIK UNUSA & Neo-Botanical (`#0f8a7e`, `#073f3d`, `#122314`, `#68ef3f`, `#f2f5eb`), & Standar Tipografi Medis (Plus Jakarta Sans + Inter + Instrument Serif + JetBrains Mono)  

---

## 1. Pemetaan Struktur Folder Proyek (Tanpa Membuat Folder Baru)

Sistem memanfaatkan 100% struktur folder yang **sudah ada** di dalam proyek Laravel tanpa membuat subfolder baru:

```
sim_klinik/
├── app/Http/Controllers/            (Controller Laravel Eksisting)
│   ├── AuthController.php           --> Autentikasi Login, Register, Logout
│   ├── MemberController.php         --> Alur Pasien: Skrining, Antrean, Konsultasi, Ulasan
│   ├── Doctor/                      --> Controller Dokter: Antrean, Rekam Medis, Ekspor Laporan
│   │   ├── DashboardController.php
│   │   ├── MedicalRecordController.php
│   │   ├── QueueController.php
│   │   └── ReportController.php
│   └── Admin/                       --> Controller Admin & Super Admin
│       ├── DashboardController.php
│       ├── AccountController.php    --> (Super Admin) Manajemen Akun & Hak Akses
│       ├── SettingController.php    --> (Super Admin) Konfigurasi Sistem & WhatsApp
│       ├── ContentController.php    --> (Admin) Profil & YouTube
│       ├── PromoController.php      --> (Admin) Banner Promo
│       ├── ServiceController.php    --> (Admin) Layanan Medis
│       └── OpeningHoursController.php --> (Admin) Jam Buka Faskes
├── resources/
│   ├── css/
│   │   └── app.css                  (Tailwind CSS v4 & Styling Global: Plus Jakarta Sans, Inter, Dark Mode)
│   ├── js/
│   │   └── react/                   <-- SELURUH KOMPONEN REACT DI SINI (TANPA SUBFOLDER BARU)
│   │       ├── main.jsx             (Entry Point React Vite)
│   │       ├── App.jsx              (Landing Page Utama yang sudah aktif)
│   │       ├── LoginPage.jsx        (Form Login & Registrasi Pasien Baru)
│   │       ├── PatientDashboard.jsx (Dashboard Pasien: Triase Mandiri, Direct WA, Chatbot, Ulasan)
│   │       ├── DoctorDashboard.jsx  (Dashboard Dokter: Meja Kerja, Antrean, Rekam Medis, Ekspor)
│   │       └── AdminDashboard.jsx   (Dashboard Admin & Super Admin: Konten, Akun, Pengaturan)
│   └── views/
│       └── react-app.blade.php      (Container Blade untuk me-mount React ke #root)
├── routes/
│   └── web.php                      (Rute Laravel Web & API Endpoint)
├── public/                          (Foto Medis, Video Jantung Canvas, Icon)
└── vite.config.js & package.json
```

---

## 2. Aktor & Matriks Hak Akses (5 Peran, 14 Use Cases)

Sesuai diagram use case pada dokumen **DPPL** (Use Case 1 s.d. 14):

| No | Use Case | Pengunjung | Pasien | Dokter | Admin | Super Admin |
|:---:|---|:---:|:---:|:---:|:---:|:---:|
| **UC-01** | Melihat Landing Page | ✅ | ✅ | ✅ | ✅ | ✅ |
| **UC-02** | Registrasi Akun Mandiri | ✅ | - | - | - | - |
| **UC-03** | Login Akun & RBAC | ✅ | ✅ | ✅ | ✅ | ✅ |
| **UC-04** | Mengisi Skrining Kegawatdaruratan *(Wajib Sesi Masuk)* | - | ✅ | - | - | - |
| **UC-05** | Konsultasi Online via Direct WhatsApp (`wa.me`) | - | ✅ | - | - | - |
| **UC-06** | Menggunakan Chatbot AI Terarah ("Nusa") | - | ✅ | - | - | - |
| **UC-07** | Memberikan Ulasan Pelayanan | - | ✅ | - | - | - |
| **UC-08** | Mengelola Informasi Landing Page (CRUD) | - | - | - | ✅ | ✅ |
| **UC-09** | Mengelola Informasi Promo (CRUD) | - | - | - | ✅ | ✅ |
| **UC-10** | Mengelola Konten Klinik (YouTube & Edukasi) | - | - | - | ✅ | ✅ |
| **UC-11** | Mengelola Akun Admin & Hak Akses | - | - | - | - | ✅ *(Eksklusif)* |
| **UC-12** | Mengelola Konfigurasi Sistem & WhatsApp CRM | - | - | - | - | ✅ *(Eksklusif)* |
| **UC-13** | Mengekspor Laporan Rekap Data & Hasil Skrining | - | - | ✅ | - | ✅ |
| **UC-14** | Logout Akun | - | ✅ | ✅ | ✅ | ✅ |

---

## 3. Spesifikasi Fungsional Per Modul

### 3.1. Halaman Autentikasi (`LoginPage.jsx`)
* **Layout Split-Screen:**
  - Sisi Kiri: Branding klinik, foto dokter, motto *"Profesional, Cepat, Tanggap & Menjunjung Tinggi Integritas"*, dan lencana FKTP BPJS `0217B166`.
  - Sisi Kanan: Tab navigasi `[Masuk ke Akun]` & `[Daftar Pasien Baru]`.
* **Fitur Login:**
  - Input: Username / Nomor WhatsApp / NIK + Password.
  - **Quick Role Selector (Demo Evaluasi):** Tombol cepat untuk beralih mode simulasi: `[Pasien]`, `[Dokter]`, `[Admin]`, `[Super Admin]`.
* **Fitur Registrasi:**
  - Input: Nama Lengkap (KTP), NIK / No. KTP, No. WhatsApp Aktif, Kategori Pasien (`Civitas UNUSA (KTM/NIDN)`, `BPJS Kesehatan`, `Pasien Umum`), Kata Sandi.

### 3.2. Dashboard Pasien (`PatientDashboard.jsx`)
* **Alur Skrining Kesehatan & Konsultasi Online via WA (UC-04 & UC-05 — Terintegrasi & Seragam):**
  - **Prinsip CRM (No Repetitive Inputs):** Template konsultasi online via WhatsApp disamakan sepenuhnya dengan form skrining kesehatan agar pasien memiliki pengalaman yang konsisten dan tidak perlu mengisi data ganda.
  - **3 Field Wajib Form Skrining & Konsultasi:**
    1. **Nama Lengkap:** Terisi otomatis dari profil akun pasien terdaftar (atau diisi mandiri dengan validasi nama sesuai KTP).
    2. **Apa yang Dirasakan (Kategori Gejala):** Pilihan cepat (*chips/tags*) indikator klinis, meliputi:
       - 🤒 *Demam / Flu / Batuk*
       - 🫀 *Nyeri Dada / Sesak Napas Akut*
       - 🧠 *Pusing Hebat / Migrain / Penurunan Kesadaran*
       - 🤢 *Nyeri Lambung / Mual / Diare*
       - 🩹 *Rawat Luka / Jahit / Bedah Minor*
       - ⚠️ *Alergi / Gejala Lainnya*
    3. **Deskripsi Keluhan:** Kolom teks terbuka (*textarea*) dengan placeholder instruktif: *"Tolong deskripsikan keluhan yang Anda hadapi secara rinci (lama keluhan, pemicu, riwayat obat)..."*
  - **Kalkulasi & Kesimpulan Triase Instan:**
    - 🔴 **Kategori Merah (Gawat Darurat / Red Flag):** Jika keluhan mencakup nyeri dada menjalar, sesak napas berat, atau penurunan kesadaran. Menampilkan peringatan darurat menuju IGD terdekat (RSI Jemursari / RSI A. Yani Surabaya) dan tombol darurat 118/119.
    - 🟢 **Kategori Hijau / 🟡 Kuning (Non-Darurat / Rawat Jalan):** Dinyatakan aman untuk rawat jalan primer di Klinik Pratama UNUSA.
  - **Hasil Skrining Otomatis Diarahkan ke WhatsApp Faskes (`wa.me`):**
    - Sistem menyusun teks pesan terstruktur secara otomatis dan membuka tautan resmi:
      `https://wa.me/6282141190600?text=[PESAN_OTOMATIS]`
    - **Format Pesan WhatsApp Hasil Skrining:**
      ```text
      Halo Admin & Dokter Klinik Pratama UNUSA, saya ingin melakukan konsultasi kesehatan:

      *DATA PASIEN & HASIL SKRINING*
      • Nama Lengkap: [Nama Pasien]
      • Kategori: [Civitas UNUSA / BPJS Kesehatan / Pasien Umum]
      • Gejala yang Dirasakan: [Pilihan Gejala]
      • Deskripsi Keluhan: [Detail keluhan pasien]

      *KESIMPULAN SKRINING KLINIK:*
      • Status Triase: [🟢 Rawat Jalan / 🔴 Butuh Perhatian Khusus]
      • Tanggal Skrining: [Hari, DD Bulan YYYY - Pukul WIB]

      Mohon arahan dan jadwal konsultasi lebih lanjut. Terima kasih.
      ```

* **Chatbot AI Terarah — "Nusa" (UC-06 — Khusus Informasi Klinik Saja):**
  - **Karakter & Batasan Ketat:** Asisten Cerdas Resmi Klinik Pratama UNUSA. **Hanya menjawab pertanyaan seputar klinik** dan tidak melayani topik umum di luar faskes, tidak melakukan diagnosis penyakit mandiri, dan tidak meresepkan obat.
  - **Knowledge Base Resmi Klinik (Database-Driven):**
    1. *Profil Faskes & Lokasi:* Kampus A UNUSA, Jl. SMEA No. 60, Wonokromo, Surabaya.
    2. *Jadwal Praktik Dokter:* Praktik dr. David Sajid Muhammad (Senin–Jumat: 07.00–16.00 WIB, Sabtu: 08.00–13.00 WIB, Minggu On-Call).
    3. *8 Layanan Medis Primer:* Pengobatan umum, bedah minor (ekstraksi kuku, jahit luka), lab instan (GDA, asam urat, kolesterol), nebulizer, prolanis, farmasi resep obat, MCU civitas.
    4. *Kepesertaan BPJS:* Kode FKTP BPJS `0217B166`, alur pendaftaran peserta BPJS, syarat rujukan faskes tingkat pertama.
    5. *Tarif & Biaya:* Ketentuan tarif subsidi mahasiswa/dosen UNUSA vs pasien umum.
  - **Pintasan Cepat (Quick Action Chips):**
    `[Jadwal Praktik Hari Ini]`, `[Syarat Berobat BPJS]`, `[Biaya Cek Lab GDA]`, `[Layanan Bedah Minor]`, `[Lokasi Kampus A]`.
  - **Penolakan Etis Terarah (Guardrail):**
    Jika pengunjung menanyakan topik di luar klinik atau keluhan medis berat, chatbot menjawab secara sopan:
    > *"Mohon maaf, saya adalah Asisten Virtual Informasi Klinik Pratama UNUSA. Saya hanya dapat memberikan informasi seputar layanan, fasilitas, tarif, dan jadwal dokter klinik. Untuk pemeriksaan keluhan medis Anda, silakan hubungi dokter kami secara langsung."*
    Disertai tombol tindakan 1-klik: **`[Hubungi Dokter via WhatsApp →]`**.

* **Memberikan Ulasan Pelayanan (UC-07):**
  - Form penilaian bintang (1 hingga 5 bintang).
  - Pilihan aspek pelayanan: *Keramahan Staf*, *Kecepatan Penanganan*, *Kebersihan Fasilitas*, *Kejelasan Informasi Dokter*.
  - Kolom testimoni / kritik membangun yang terhubung ke database.

### 3.3. Dashboard Dokter (`DoctorDashboard.jsx`)
* **Meja Kerja dr. David Sajid Muhammad:**
  - Status aktif praktik dokter.
  - **Tabel Antrean Pasien Real-Time:** Menampilkan antrean, kategori pasien, ringkasan keluhan, serta badge triase (Merah/Kuning/Hijau).
  - **Fitur Ekspor Laporan Medis (UC-13):** Tombol **`Ekspor Rekap Pasien (.CSV / Excel)`** dan **`Cetak Laporan Medis (.PDF)`** dengan filter tanggal dan kategori kepesertaan.

### 3.4. Dashboard Admin (`AdminDashboard.jsx` — Mode Admin)
* **Manajemen Konten Publik (UC-08, 09, 10):**
  - CRUD Jadwal Pelayanan & Dokter Jaga.
  - CRUD Paket Promo & Diskon Lab / Diskon Civitas.
  - CRUD Tautan Video YouTube Edukasi & Profil.

### 3.5. Dashboard Super Admin (`AdminDashboard.jsx` — Mode Super Admin)
* **Manajemen Akun & Hak Akses (UC-11):**
  - Tabel seluruh pengguna (Pasien, Dokter, Admin).
  - Tambah akun admin/dokter baru, ganti role, reset kata sandi, blokir/aktifkan akun.
* **Konfigurasi Sistem Global (UC-12):**
  - Pengaturan Alamat Resmi: *Jl. SMEA No. 60, Wonokromo, Surabaya*.
  - Kode FKTP BPJS: *0217B166*.
  - Pengaturan WhatsApp Gateway & Template Pesan Otomatis CRM (`{nama}`, `{nik}`, `{bpjs}`, `{keluhan}`).
  - Pengaturan Chatbot AI: On/Off, Pesan Sambutan, dan System Prompt AI.
  - Tautan Media Sosial & Kanal YouTube resmi.

---

## 4. Standar UI/UX, Tema, Bahasa & Desain Bento Glassmorphism

Sesuai referensi visual dashboard terkini (`dokumen&referensi/dashboard/cfc6f1ddd2350c0da8f7494a3f6d3332.jpg.png` dan adaptasi arsitektur token dari `DESIGN (1).md`):

### 4.1. Arsitektur Layout: Floating Glassmorphism Bento Grid
Dashboard mengadopsi tampilan **App Shell Melayang (Floating App Shell)** di atas latar belakang atmosferik yang tenang:
* **Latar Belakang Full-Bleed:** Latar belakang interior/klinik sinematik dengan blur halus (`backdrop-blur-md`) dan dark scrim untuk mempertahankan keterbacaan teks dan kontras WCAG AA (rasio kontras minimal 4.5:1).
* **Sidebar Melayang (Floating Icon Rail di Sisi Kiri - Lebar 72px–80px):**
  - Mengambang dengan efek frosted glass (`bg-black/35 hover:bg-black/45 backdrop-blur-xl border border-white/15 shadow-2xl rounded-[28px]`).
  - Navigasi berbasis ikon outline konsisten (Lucide Icons):
    - 🏠 *Ringkasan Dashboard*
    - 🩺 *Skrining & Triase Pasien*
    - 💬 *Konsultasi WA & Chatbot Nusa*
    - 📅 *Jadwal Praktik & Kalender Faskes*
    - 👤 *Profil Pengguna*
  - Item aktif menggunakan pendaran kapsul emerald (`bg-emerald-500/25 text-emerald-300 border border-emerald-400/40`).
  - Bagian bawah sidebar memuat tombol toggle tema (*Sun/Moon*) dan tombol keluar (*Logout*).
* **Header Pengguna Melayang (Floating Top-Right Header):**
  - Kapsul kaca melayang di kanan atas berisi foto avatar, nama pengguna (*dr. David / Nama Pasien*), badge peran, dan indikator status operasional faskes real-time (*Buka / Tutup*).
* **Bento Grid Multi-Card (Main Canvas):**
  - **Card 1: Visual Action / Hero Card (Kiri Atas):** Kartu sorotan status utama (antrean yang sedang dipanggil untuk dokter, atau status skrining terkini untuk pasien).
  - **Card 2: Quick Service / Triage Controller (Kiri Bawah):** Kontrol triase interaktif dan pintasan konsultasi langsung ke WhatsApp.
  - **Card 3: Interactive Calendar (Kanan Atas):** Kalender mini faskes dengan indikator titik tanggal aktif jadwal praktik dokter.
  - **Card 4: Activity & Health Metrics (Kanan Bawah):** Widget ringkasan metrik kesehatan (vital signs, riwayat kunjungan, progress skrining).

### 4.2. Dark Mode / Light Mode & Elevasi Glass
* **Mekanisme:** Toggle instan di bagian bawah sidebar melayang dan sinkron dengan `localStorage.getItem('theme')`.
* **Implementasi Tailwind v4:** Menggunakan `@custom-variant dark (&:where(.dark, .dark *))` dan utility opacity modern (`bg-white/10`, `border-white/15`).
* **Elevasi Kaca (Glass Elevation):**
  - *Glass Card:* `backdrop-blur-xl bg-white/[0.08] dark:bg-black/30 border border-white/15 shadow-[0_12px_40px_rgba(0,0,0,0.25)] rounded-[22px]`.
  - *Raised Card:* `backdrop-blur-2xl bg-white/[0.14] dark:bg-black/45 border border-white/25 shadow-[0_18px_56px_rgba(0,0,0,0.35)] rounded-[22px]`.
  - *Bevel Kilau Kaca:* Garis kilau atas tipis `bg-gradient-to-r from-transparent via-white/40 to-transparent`.

### 4.3. Dukungan Bilingual (Bahasa Indonesia & English)
* **Default:** Bahasa Indonesia (ID) untuk faskes lokal BPJS & Civitas UNUSA.
* **Pilihan:** English (EN) toggle cepat di profil/sidebar untuk mahasiswa internasional / pertukaran sivitas.
* **Mekanisme:** Kamus label teks frontend `lang = 'id' | 'en'` untuk seluruh istilah klinis, status triase, tombol aksi, dan notifikasi.

### 4.4. Standar Tipografi Medis (Typography Hierarchy)
* **Headings, Display & Brand Titles:** **Plus Jakarta Sans** (bobot 600, 700, 800) — modern, ramah, dan berwibawa.
* **Body Text, Form Labels & Paragraphs:** **Inter** (bobot 400, 500, 600) — keterbacaan tinggi untuk formulir klinis.
* **Data Numerik Medis (NIK, No. BPJS, Tanggal, Jam, Hasil Lab):** **JetBrains Mono / Tabular Figures** (`font-mono`) — memastikan angka tersusun sejajar dan rapi saat diaudit pada tabel rekam medis.

---

## 5. Implementation Plan (Rencana Pelaksanaan Bertahap)

Rencana kerja difokuskan ke 5 tahapan berurutan (Sprint):

### 📌 Tahap 1: Halaman Autentikasi Glassmorphism (`LoginPage.jsx`) — [SELESAI ✅]
* **Hasil:** Form login dan registrasi berbasis kartu kaca bening (*crystal clear glassmorphism*), foto background gedung UNUSA HD dengan color grade hijau emerald, dan *Quick Role Selector* untuk demo instan (Pasien, Dokter, Admin, Super Admin).

### 📌 Tahap 2: Komponen Shell Dashboard Bento Glassmorphism (`DashboardLayout.jsx`)
* **File Terkait:** `resources/js/react/DashboardLayout.jsx`.
* **Pekerjaan:**
  1. Membangun shell tata letak mengambang (*floating app shell*) sesuai referensi visual Bento Grid `cfc6f1ddd...png`.
  2. Implementasi **Floating Icon Rail** di sebelah kiri (lebar 72px) dengan tooltip interaktif, active indicator capsule, theme toggle (sun/moon), dan tombol logout.
  3. Implementasi **Floating User Header** di pojok kanan atas (avatar pengguna, nama akun, badge role, status faskes).
  4. Penataan grid bento responsif (Desktop ≥ 1280px, Tablet 768–1279px, Mobile < 768px).
* **Kriteria Selesai:** Shell dashboard melayang dengan sidebar ikon dan header dapat memuat konten halaman secara modular dan responsif.

### 📌 Tahap 3: Modul CRM Pasien: Skrining WA & Chatbot AI Nusa (`PatientDashboard.jsx`)
* **File Terkait:** `resources/js/react/PatientDashboard.jsx`.
* **Pekerjaan:**
  1. **Form Skrining & Konsultasi 3 Field:** Implementasi input Nama Lengkap, Chips Gejala *"Apa yang Dirasakan"*, dan Textarea *"Deskripsikan Keluhan Anda"*.
  2. **Kalkulator Triase Instan:** Menghasilkan kesimpulan otomatis status skrining (🟢 Non-Darurat/Rawat Jalan vs 🔴 Butuh Perhatian Khusus).
  3. **Auto-Generate WhatsApp URL:** Tombol aksi utama yang langsung mengompilasi data ke format teks terstruktur dan membuka tautan resmi `wa.me/6282141190600?text=...` tanpa input ganda.
  4. **Chatbot AI "Nusa" (Guardrail Klinik):** Asisten AI dengan pembatasan ketat hanya menjawab seputar profil, jadwal dokter, tarif, dan BPJS klinik. Menyediakan quick chips dan penolakan etis ramah dengan tombol 1-klik ke WhatsApp dokter.
  5. **Kalender Faskes & Vital Stats:** Widget kalender jadwal pelayanan klinik dan metrik kesehatan mandiri.
* **Kriteria Selesai:** Pasien dapat melakukan skrining, mendapatkan format pesan WhatsApp otomatis siap kirim, dan berinteraksi dengan Chatbot AI Nusa yang terfokus pada info klinik.

### 📌 Tahap 4: Dashboard Dokter Meja Kerja (`DoctorDashboard.jsx`)
* **File Terkait:** `resources/js/react/DoctorDashboard.jsx`.
* **Pekerjaan:**
  1. **Meja Kerja dr. David:** Panel status kehadiran praktik dan panggilan antrean berikutnya.
  2. **Tabel Antrean Triase Pasien:** Tabel padat (*dense data table*) dengan badge warna triase (Merah/Kuning/Hijau) dan keluhan pasien.
  3. **Ekspor Laporan Medis (UC-13):** Fitur ekspor rekapitulasi pasien ke format CSV/Excel dan tombol cetak laporan riwayat medis.
* **Kriteria Selesai:** Dokter dapat memantau antrean masuk secara real-time dan mengunduh laporan rekap medis.

### 📌 Tahap 5: Dashboard Admin & Super Admin (`AdminDashboard.jsx`)
* **File Terkait:** `resources/js/react/AdminDashboard.jsx`.
* **Pekerjaan:**
  1. **Mode Admin:** Manajemen konten landing page (Layanan medis, Jam Pelayanan, Banner Promo, dan Tautan Video Edukasi YouTube).
  2. **Mode Super Admin:** Manajemen akun pengguna (CRUD akun staf/dokter, reset password) dan Konfigurasi Sistem Global (Nomor WhatsApp Gateway CRM, Kode BPJS `0217B166`, dan On/Off Chatbot AI).
* **Kriteria Selesai:** Admin dan Super Admin dapat mengontrol data operasional dan konfigurasi faskes secara terpusat.
