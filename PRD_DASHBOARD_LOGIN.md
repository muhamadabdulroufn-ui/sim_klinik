# PRD — Sistem Informasi Manajemen (SIM) & CRM Klinik Pratama UNUSA
*(Spesifikasi Form Login, Registrasi, Skrining Mandiri, Dashboard Multi-Role, Dark Mode & Bilingual)*

> **Dokumen:** Product Requirement Document (PRD) — Fase 2 (Aplikasi SIM)  
> **Referensi Dokumen:** `BUSINESS CASE.docx`, `SKPL SIM KLINIK PRATAMA UNUSA.docx`, dan `DPPL_SIM_KLINIK.docx` di folder `dokumen&referensi/`  
> **Client:** Dr. David Sajid Muhammad — Penanggung Jawab Klinis Klinik Pratama UNUSA  
> **Tech Stack:** Vite + React 19 + Tailwind CSS v4 + Lucide React (Terintegrasi di Framework Laravel)  
> **Standar Desain:** Kategori `software` mengacu pada `.agents/rules/frontend-design.md` (WCAG AA, Anti-Slop, Form Explicit Labels, Dense Data Tables)  
> **Sistem Desain Tambahan (Kesepakatan User):** Dark/Light Mode, Bilingual (ID/EN), Sidebar Navigation, & Standar Tipografi Medis (Plus Jakarta Sans + Inter + Monospace)  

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
* **Alur Wajib (UC-04 — Skrining Kegawatdaruratan Mandiri):**
  - **Kewajiban Sesi:** Setiap kali pasien masuk ke sistem, pasien diwajibkan menyelesaikan form skrining triase 4 langkah terlebih dahulu sebelum menu dashboard lain dibuka.
  - **Parameter Kuesioner Triase:**
    1. Gejala Kardiovaskular & Respirasi Akut (nyeri dada menjalar, sesak napas berat, bibir membiru).
    2. Kesadaran & Neurologis (penurunan kesadaran mendadak, kejang, kelemahan separuh tubuh).
    3. Trauma & Pendarahan (pendarahan aktif tak terkontrol, fraktur terbuka, luka bakar luas).
    4. Keluhan Umum Ringan/Sedang (demam, batuk, pusing, alergi, nyeri lambung, rawat luka rutin).
  - **Percabangan Hasil Skrining (Triage Result):**
    - 🔴 **Kategori Merah (Gawat Darurat / Red Flag):** 
      - Sistem menampilkan banner peringatan darurat: *"Kondisi Anda Membutuhkan Penanganan Medis Darurat Segera!"*.
      - Rekomendasi rujukan instan ke IGD terdekat (RSI Jemursari / RSI A. Yani Surabaya).
      - Tombol panggil darurat / Ambulans (`tel:118` atau Hotline IGD).
      - Hasil skrining otomatis tersimpan ke basis data untuk direkap dokter penanggung jawab.
    - 🟢 **Kategori Hijau / 🟡 Kuning (Non-Darurat / Rawat Jalan):** 
      - Pasien dinyatakan aman untuk rawat jalan primer di Klinik Pratama UNUSA.
      - Sistem membuka akses penuh ke menu **Konsultasi Direct WhatsApp**, **Chatbot AI**, dan **Ulasan Pelayanan**.
      - Hasil skrining otomatis menjadi riwayat medis awal pasien.

* **Konsultasi Online via Direct WhatsApp CRM (UC-05):**
  - Pasien memilih dokter penanggung jawab atau layanan yang diinginkan.
  - Sistem otomatis menarik data profil pasien (Nama, NIK, Kategori Civitas/BPJS, Hasil Skrining Terakhir) dan keluhan yang dituliskan.
  - Sistem menyusun teks pesan terstruktur secara otomatis dan membuka tautan `https://wa.me/6282141190600?text=...` sehingga pasien **tidak perlu lagi mengetik ulang identitas dan riwayat keluhan** (*menghilangkan input berulang*).

* **Chatbot AI Terarah — "Nusa" (UC-06):**
  - **Karakter & Identitas:** Asisten Cerdas Informasi Klinik Pratama UNUSA ("Nusa").
  - **Tujuan Klinis:** Menjawab pertanyaan umum berulang pasien secara instan (24/7) berbasis basis data klinik, mengurangi beban kerja manual admin dan dokter penanggung jawab.
  - **Knowledge Base Resmi Klinik (Data-Driven):**
    1. *8 Layanan Medis Primer:* Pengobatan umum, bedah minor (ekstraksi kuku, mata ikan, jahit luka), laboratorium instan (GDA, asam urat, kolesterol), nebulizer inhalasi, prolanis, farmasi resep obat, MCU civitas.
    2. *Jadwal & Dokter Jaga:* Praktik dr. David Sajid Muhammad, jam buka (Senin–Jumat: 07.00–16.00 WIB, Sabtu: 08.00–13.00 WIB, Minggu On-Call).
    3. *Faskes BPJS Kesehatan:* Kode FKTP BPJS `0217B166`, alur pendaftaran peserta BPJS, dan syarat rujukan faskes tingkat pertama.
    4. *Lokasi & Rute:* Area Kampus A UNUSA, Jl. SMEA No. 60, Wonokromo, Surabaya.
    5. *Biaya & Tarif:* Ketentuan tarif subsidi civitas mahasiswa/dosen UNUSA vs pasien umum.
  - **Alur Interaksi Chatbot:**
    1. *Pesan Sambutan Otomatis (Greeting):* Menyapa nama pasien dan menampilkan salam ramah.
    2. *Pintasan Pertanyaan Populer (Quick Prompt Chips):* Tombol cepat 1-klik, misal: `[Jadwal Praktik Hari Ini]`, `[Syarat Berobat BPJS]`, `[Biaya Cek Lab GDA]`, `[Layanan Bedah Minor]`, `[Lokasi Kampus A]`.
    3. *Interaksi Percakapan Bebas:* Pasien dapat mengetikkan pertanyaan spesifik di kolom input chat.
    4. *Tampilan Jawaban Terstruktur:* Jawaban ditampilkan secara informatif, rapi, dan mudah dibaca.
    5. *SubFlow A (Pertanyaan di Luar Cakupan / Keluhan Medis Sensitif):* Jika pasien menanyakan diagnosis penyakit berat, resep obat keras, atau hal di luar database klinik:
       - Chatbot secara etis menyampaikan bahwa bot tidak berwenang memberikan diagnosis klinis atau meresepkan obat.
       - Chatbot langsung menampilkan tombol aksi terintegrasi: **"Konsultasikan Keluhan dengan dr. David Sajid Muhammad via WhatsApp →"**.
    6. *Exceptional Flow:* Menampilkan notifikasi ramah jika koneksi terganggu.

* **Memberikan Ulasan Pelayanan (UC-07):**
  - Form penilaian bintang (1 hingga 5 bintang).
  - Pilihan aspek pelayanan: *Keramahan Staf*, *Kecepatan Penanganan*, *Kebersihan Fasilitas*, *Kejelasan Informasi Dokter*.
  - Kolom testimoni / kritik membangun yang dapat dipublikasikan di landing page setelah disetujui admin.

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

## 4. Standar UI/UX, Tema, Bahasa & Tipografi Sistem

Sesuai kesepakatan arahan desain:

### 4.1. Dark Mode / Light Mode
* **Mekanisme:** Toggle cepat di pojok kanan atas / bagian bawah sidebar.
* **Penyimpanan:** Disimpan di `localStorage.getItem('theme')` agar persisten saat refresh halaman.
* **Implementasi Tailwind v4:** Menggunakan `@custom-variant dark (&:where(.dark, .dark *))`.
* **Palet Warna:**
  - *Light Mode:* Background `#F8FAFC` / `#FFFFFF`, Card border `border-slate-200`, Text `#0F172A`.
  - *Dark Mode:* Background `#0B1315` / `#131D20`, Card border `border-slate-800`, Card bg `#162226`, Text `#F1F5F9`.
  - *Aksen Klinis Bersama:* Hijau Faskes UNUSA (`#0A5C36`, `#1FA45B`, `#7CD66B`) dan Teal SIM (`#0f8a7e`, `#14a294`).

### 4.2. Dukungan Bilingual (Bahasa Indonesia & English)
* **Default:** Bahasa Indonesia (ID) untuk faskes lokal BPJS & Civitas UNUSA.
* **Pilihan:** English (EN) toggle cepat di sidebar/navbar (misal untuk pertukaran civitas / mahasiswa internasional).
* **Mekanisme:** Kamus label teks frontend `lang = 'id' | 'en'` yang mencakup:
  - Menu Navigasi Sidebar (Dashboard, Triage, Queues, Reports, Settings).
  - Status Triase Klinis (Gawat Darurat / Emergency, Rawat Jalan / Outpatient).
  - Label Form, Tombol Aksi, dan Notifikasi Status.

### 4.3. Tata Letak Navigasi Sidebar (Uniform Across All Roles)
Seluruh dashboard multi-peran menggunakan arsitektur layout **Sidebar Tetap di Kiri + Konten Dinamis di Kanan**:
* **Sidebar Kiri (Lebar 260px – 280px):**
  - **Header:** Logo Klinik Pratama UNUSA (`+`), nama instansi, badge peran aktif (`PASIEN`, `DOKTER`, `ADMIN`, `SUPER ADMIN`).
  - **Daftar Menu Navigasi:** Icon + Label jelas, active indicator dengan strip warna aksen (`border-l-4 border-emerald-500 bg-emerald-500/10`).
  - **Footer Sidebar:** Toggle Dark/Light Mode, Toggle Bahasa (ID/EN), Profil Singkat Pengguna, dan Tombol Keluar (Logout) merah tegas.
* **Area Kerja Kanan:**
  - **Topbar Ringkas:** Breadcrumb navigasi, jam operasional faskes real-time, status faskes (Buka / Tutup), dan tombol WhatsApp darurat.
  - **Main Canvas:** Konten dinamis yang berganti sesuai menu aktif tanpa reload halaman penuh (SPA React).

#### Matriks Menu Sidebar per Peran:
1. **Pasien (`PatientDashboard.jsx`):**
   - 🩺 *Skrining Triase Mandiri* (Wajib sesi)
   - 💬 *Konsultasi Direct WA* (CRM Auto-format)
   - 🤖 *Tanya Chatbot Nusa* (AI Asisten 24 Jam)
   - ⭐ *Ulasan Pelayanan* (Rating & Masukan Pasien)
   - 👤 *Profil Saya*
2. **Dokter (`DoctorDashboard.jsx`):**
   - 📊 *Meja Kerja dr. David* (Statistik & Pasien Hari Ini)
   - 📋 *Antrean Triase Pasien* (Tabel real-time berbadge warna Merah/Kuning/Hijau)
   - 📁 *Rekap Rekam Medis & Ekspor* (Filter tanggal/kategori, Download CSV/Excel, Cetak PDF)
   - 👤 *Profil Dokter*
3. **Admin (`AdminDashboard.jsx` - Mode Admin):**
   - 📈 *Dashboard Ringkasan* (Statistik pengunjung & layanan)
   - 🏥 *Kelola Informasi & Layanan* (CRUD Layanan medis & Jam Buka)
   - 🏷️ *Kelola Banner Promo* (Upload & masa berlaku promo)
   - 📺 *Kelola Konten YouTube* (Update ID video & profil faskes)
4. **Super Admin (`AdminDashboard.jsx` - Mode Super Admin):**
   - 📈 *Dashboard Eksekutif*
   - 🏥 *Seluruh Fitur Admin (Layanan, Promo, Konten)*
   - 👥 *Manajemen Akun & Hak Akses* (CRUD user, ubah role Pasien/Dokter/Admin, reset kata sandi)
   - ⚙️ *Konfigurasi Sistem Global* (WhatsApp Gateway, Kode BPJS `0217B166`, On/Off & System Prompt Chatbot AI)

### 4.4. Standar Tipografi Medis (Typography Hierarchy)
* **Headings, Display & Brand Titles:** **Plus Jakarta Sans** (bobot 600, 700, 800) — memberikan kesan modern, ramah, dan kredibel.
* **Body Text, Form Labels & Paragraphs:** **Inter** (bobot 400, 500, 600) — optimal untuk keterbacaan tinggi data formulir klinis.
* **Data Numerik Medis (NIK, No. BPJS, Tanggal, Jam, Kode FKTP):** **JetBrains Mono / Tabular Numbers** (`font-mono`) — memastikan angka tersusun sejajar dan rapi saat diaudit pada tabel rekam medis.

---

## 5. Implementation Plan (Rencana Pelaksanaan Bertahap)

Rencana kerja dibagi ke dalam 4 tahapan berurutan (Sprint):

### 📌 Tahap 1: Halaman Autentikasi Modern (`LoginPage.jsx`)
* **File Terkait:** `resources/js/react/LoginPage.jsx`, `resources/js/react/App.jsx`.
* **Pekerjaan:**
  1. Membuat komponen `LoginPage.jsx` dengan tata letak *Split-Screen*.
  2. Implementasi form login dan registrasi dengan validasi inline (WCAG AA).
  3. Menambahkan *Quick Role Selector* (Pasien, Dokter, Admin, Super Admin) untuk pengujian instan.
  4. Menghubungkan tombol `Daftar Konsultasi +` dan `Login` di Topbar `App.jsx` ke halaman login.
* **Kriteria Selesai:** Pengguna dapat berpindah dari Landing Page ke Form Login/Register, mengisi form, atau memilih role demo untuk masuk ke dashboard.

### 📌 Tahap 2: Dashboard Pasien (`PatientDashboard.jsx`)
* **File Terkait:** `resources/js/react/PatientDashboard.jsx`.
* **Pekerjaan:**
  1. Membuat alur **Skrining Kegawatdaruratan Mandiri** wajib sesi masuk (Triase 4 langkah).
  2. Percabangan otomatis: Notifikasi Darurat IGD (Merah) vs Akses Konsultasi Aman (Hijau).
  3. Fitur **Direct WhatsApp** dengan kompilasi otomatis data pasien ke `+62 821-4119-0600`.
  4. Komponen **Chatbot AI Nusa** & Form **Ulasan Pelayanan**.
* **Kriteria Selesai:** Pasien dapat menyelesaikan skrining, melihat hasil rekomendasi, dan terhubung ke WhatsApp klinik dengan data otomatis.

### 📌 Tahap 3: Dashboard Dokter (`DoctorDashboard.jsx`)
* **File Terkait:** `resources/js/react/DoctorDashboard.jsx`.
* **Pekerjaan:**
  1. Membuat tabel antrean pasien real-time dengan status triase warna (merah/kuning/hijau).
  2. Panel ringkasan data pasien dan tindakan klinis.
  3. Fitur **Ekspor Rekapitulasi Data Pasien & Hasil Skrining** ke format CSV/Excel & Cetak PDF.
* **Kriteria Selesai:** Dokter dapat melihat antrean masuk, memfilter data pasien, dan mengekspor rekap medis.

### 📌 Tahap 4: Dashboard Admin & Super Admin (`AdminDashboard.jsx`)
* **File Terkait:** `resources/js/react/AdminDashboard.jsx`.
* **Pekerjaan:**
  1. **Mode Admin:** Panel CRUD Layanan, Jadwal Dokter, Promo, dan Video Profil.
  2. **Mode Super Admin:** Modul Manajemen Akun Pengguna (tambah user, ubah role, reset password) dan Modul Konfigurasi Sistem (WhatsApp CRM, Kode BPJS 0217B166, Prompt Chatbot AI).
* **Kriteria Selesai:** Admin dapat memperbarui konten klinik, dan Super Admin dapat mengelola akun serta konfigurasi global.
