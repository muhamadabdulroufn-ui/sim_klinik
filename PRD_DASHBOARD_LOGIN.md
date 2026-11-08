# PRD — Sistem Informasi Manajemen (SIM) & CRM Klinik Pratama UNUSA
*(Spesifikasi Form Login, Registrasi, Skrining Mandiri & Dashboard Multi-Role)*

> **Dokumen:** Product Requirement Document (PRD) — Fase 2 (Aplikasi SIM)  
> **Referensi Dokumen:** `BUSINESS CASE.docx`, `SKPL SIM KLINIK PRATAMA UNUSA.docx`, dan `DPPL_SIM_KLINIK.docx` di folder `dokumen&referensi/`  
> **Client:** Dr. David Sajid Muhammad — Penanggung Jawab Klinis Klinik Pratama UNUSA  
> **Tech Stack:** Vite + React 19 + Tailwind CSS v4 + Lucide React (Terintegrasi di Framework Laravel)  
> **Standar Desain:** Kategori `software` mengacu pada `.agents/rules/frontend-design.md` (WCAG AA, Anti-Slop, Form Explicit Labels, Dense Data Tables)  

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
│   │   └── app.css                  (Tailwind CSS v4 & Styling Global)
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
* **Alur Wajib (UC-04 — Skrining Kegawatdaruratan):**
  - Pasien wajib mengisi kuesioner triase 4 langkah sebelum mengakses menu lain.
  - **Percabangan Hasil:**
    - 🔴 *Darurat (Merah):* Indikasi tanda bahaya akut (sesak berat, nyeri dada menjalar) ➔ peringatan langsung ke IGD terdekat (RSI Jemursari / RSI A. Yani) & tombol panggil ambulans darurat.
    - 🟢 *Non-Darurat (Hijau/Kuning):* Pasien aman untuk layanan rawat jalan ➔ membuka akses menu konsultasi.
* **Direct WhatsApp CRM (UC-05):**
  - Data pasien (Nama, NIK, No. BPJS/KTM, Keluhan) otomatis ditarik dari database dan dikompilasi ke format pesan WhatsApp ke nomor `+62 821-4119-0600` tanpa ketik ulang.
* **Chatbot AI "Nusa" (UC-06):** Widget panduan operasional otomatis.
* **Ulasan Pelayanan (UC-07):** Bintang rating 1-5 & testimoni.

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

## 4. Implementation Plan (Rencana Pelaksanaan Bertahap)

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
