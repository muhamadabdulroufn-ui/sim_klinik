# PRD — Frontend Website & Sistem Informasi Klinik Pratama UNUSA

> **Versi:** 2.0  
> **Tanggal:** 27 November 2026  
> **Klien:** Dr. David Sajid Muhammad — Klinik Pratama UNUSA  
> **Tech Stack Frontend:** Laravel Blade + Tailwind CSS v4 + Alpine.js + Vite + Motion + GSAP + Lenis + Three.js  

---

## 1. Latar Belakang & Analisis Permasalahan

Berdasarkan dokumen *Business Case*, *SKPL*, dan *DPPL*:
1. **Website Lama Tidak Terawat & Pernah Diretas:** Klinik membutuhkan kanal informasi resmi yang aman, modern, dan terpercaya.
2. **Informasi Terfragmentasi:** Profil dokter, jam operasional, layanan, fasilitas, dan promo belum terpusat secara digital.
3. **Belum Ada Triase / Skrining Pasien Sebelum Datang:** Pasien belum terarah apakah kondisinya gawat darurat (perlu IGD), perlu datang langsung ke klinik, atau cukup konsultasi jarak jauh.
4. **Input Berulang Pasien:** Pasien harus mengetik ulang identitas dan keluhan setiap kali berkonsultasi. Diperlukan alur konsultasi yang terhubung ke basis data CRM klinik.
5. **Pertanyaan Berulang Dilayani Manual:** Dibutuhkan sarana informasi cepat (chatbot / FAQ interaktif).
6. **Beban Rekonsiliasi Finansial:** Tidak menggunakan payment gateway komersial untuk menghindari potongan biaya dan birokrasi berbelit; pembayaran tetap melalui admin klinik.

---

## 2. Aktor & Hak Akses Pengguna

| Aktor | Deskripsi Peran |
|---|---|
| **Pengunjung** | Melihat landing page, profil klinik, video profil/edukasi YouTube, jadwal dokter, fasilitas, melakukan registrasi dan login. |
| **Pasien (Member)** | Login akun, mengisi skrining kegawatdaruratan mandiri, konsultasi online Direct WhatsApp terintegrasi CRM, menggunakan chatbot AI, serta memberikan ulasan pelayanan. |
| **Admin** | Mengelola (CRUD) informasi landing page, banner promosi, jadwal pelayanan, fasilitas, dan konten klinik. |
| **Super Admin** | Seluruh hak akses Admin ditambah manajemen akun admin, hak akses pengguna, dan konfigurasi sistem. |
| **Dokter** | Melihat rekap data pasien, hasil skrining kegawatdaruratan, dan mengekspor laporan untuk analisis medis. |

---

## 3. Struktur & Spesifikasi Modul Frontend

### Modul 1: Landing Page (Fase 1 - Prioritas Utama)

Desain landing page mengikuti estetika medis modern **Tomorro Neo-Botanical** & **KLIK UNUSA** (palet `#122314` forest, `#273f2b` moss, `#68ef3f` sprout, `#26a200` verdant, `#f2f5eb` bone, `#0f8a7e` klik teal, tipografi `Plus Jakarta Sans`, `Inter`, `Instrument Serif`, dan `JetBrains Mono`, serta animasi `motion` + GSAP ScrollTrigger + Lenis):

1. **Header & Hero Section:**
   - Nama penanggung jawab klinis: **dr. David Sajid Muhammad**
   - Tagline layanan medis primer berbasis bukti.
   - Badge floating: *Fasilitas Resmi BPJS & UNUSA*, *Pelayanan Paripurna Bedah Minor & Lab*.
   - Metrik statistik: *20+ Tahun Pengabdian*, *300+ Tindakan Klinis/Bulan*.
   - Tombol CTA utama: *Daftar Konsultasi +* dan *Tonton Video Profil*.
2. **Keluhan Klinis yang Ditangani (Fan-Deck Cards):**
   - Kartu miring artistik (*tilt cards*) dengan interaksi hover:
     - Pengobatan Umum & Demam
     - Tindakan Bedah Minor (mata ikan, kuku, rawat luka)
     - Laboratorium Sederhana (GDA, Asam Urat, Kolesterol instan)
     - Nebulizer & Terapi Inhalasi Pernapasan
3. **Konten Video YouTube Resmi (Fitur Wajib):**
   - Pemutar video YouTube responsif tersemat langsung di halaman.
   - Tab navigasi untuk beralih antar tayangan edukasi & profil:
     - *Video 1:* Siaran Profil & Edukasi Kesehatan Klinik Pratama UNUSA (`6i0NBWCYFjI`)
     - *Video 2:* Pelayanan Kesehatan & Pengabdian Medis Civitas UNUSA (`_WqTZAoy3fI`)
   - Tautan langsung ke aplikasi YouTube.
4. **Standar Medis & 4 Hotspot Radial:**
   - Titik fokus interaktif mengelilingi visual tengah: Skrining Kegawatdaruratan, Laboratorium Cepat, Direct WhatsApp Terintegrasi, dan Tindakan Steril Bedah Minor.
5. **Solusi Pasien & Watermark:**
   - 4 kartu segmentasi: Pasien Umum, Pasien BPJS Kesehatan, Civitas Akademika UNUSA, dan Tindakan Cepat Darurat.
   - Watermark tipografi raksasa: `KLINIK-UNUSA®`.
6. **Jadwal Operasional Pelayanan:**
   - Tabel jam buka harian (Senin–Jumat: 08.00–20.00 WIB, Sabtu: 08.00–14.00 WIB, Minggu darurat).
   - Alamat lengkap di Gedung Layanan Medis Terpadu UNUSA Jl. Raya Jemursari No. 57, Surabaya.
7. **Bottom Floating Pill Bar:**
   - Bar mengambang di bagian bawah layar untuk akses cepat konsultasi Direct WhatsApp langsung ke dokter/admin.

---

### Modul 2: Form Login & Dashboard SIM Klinik (Fase 2 - Aktif)

Spesifikasi teknis lengkap, pemetaan peran (5 Aktor, 14 Use Cases sesuai `DPPL_SIM_KLINIK.docx`), dan Rencana Implementasi telah didokumentasikan di `PRD_DASHBOARD_LOGIN.md`:
- **Struktur Folder:** Memanfaatkan 100% folder eksisting di `resources/js/react/` tanpa membuat subfolder baru.
- **Halaman Autentikasi (`LoginPage.jsx`):** Split-screen visual klinik + Form Login & Registrasi dengan Quick Role Selector.
- **Portal Pasien (`PatientDashboard.jsx`):** 
  - *Skrining Kegawatdaruratan Mandiri (UC-04):* Wajib diselesaikan per sesi masuk (Triase Merah/Kuning/Hijau).
  - *Direct WhatsApp CRM (UC-05):* Otomatisasi data pasien dan keluhan ke `+62 821-4119-0600` tanpa ketik ulang.
  - *Chatbot AI Terarah "Nusa" (UC-06):* Asisten cerdas berbasis database klinik (8 layanan medis, jadwal dokter, tarif & BPJS FKTP 0217B166, quick prompt chips, dan fallback cerdas ke Direct WhatsApp dokter).
  - *Ulasan Pelayanan (UC-07):* Rating 1-5 bintang & testimoni.
- **Portal Dokter (`DoctorDashboard.jsx`):** Meja kerja dr. David Sajid Muhammad, antrean periksa dengan status triase, dan ekspor laporan rekap medis (CSV/PDF) (UC-13).
- **Portal Admin & Super Admin (`AdminDashboard.jsx`):** CRUD Konten, Jadwal, Layanan & Promo (Admin - UC-08, 09, 10) serta Manajemen Akun Pengguna & Konfigurasi Sistem/WhatsApp CRM (Super Admin - UC-11, 12).
- **Standar Antarmuka Dashboard (Fase 2):**
  - **Dark / Light Mode:** Terintegrasi di seluruh dashboard dengan penyimpanan preferensi di `localStorage`.
  - **Bilingual (ID/EN):** Opsi bahasa Indonesia (default) dan English untuk fleksibilitas penggunaan civitas.
  - **Sidebar Layout:** Desain navigasi samping konsisten untuk semua 4 peran (menu peran, profil, quick toggle, logout).
  - **Tipografi Medis:** Plus Jakarta Sans (Headings), Inter (Body & Form), Instrument Serif (Aksen), JetBrains Mono (Data Numerik NIK/BPJS).

---

## 4. Arsitektur File dalam Proyek

```
sim_klinik/
├── PRD.md                                   <-- Dokumen PRD Utama Proyek
├── dokumen&referensi/
│   ├── PRD_KLINIK_PRATAMA_UNUSA.md          <-- Salinan PRD di folder referensi
│   ├── BUSINESS CASE.docx
│   ├── SKPL SIM KLINIK PRATAMA UNUSA.docx
│   ├── DPPL_SIM_KLINIK.docx
│   └── a00cc1ab8cd3e61d92fa69b597c40039.jpg (Screenshot Referensi)
├── resources/
│   ├── css/
│   │   └── app.css                          (Tailwind CSS v4 & Style System)
│   ├── js/
│   │   └── react/
│   │       ├── main.jsx                     (Entry point React)
│   │       └── App.jsx                      (Komponen Landing Page Lengkap)
│   └── views/
│       └── react-app.blade.php              (Rute Laravel /react)
├── index.html                               (Vite Standalone Entry)
├── vite.config.js                           (Konfigurasi Vite + React + Tailwind v4)
└── package.json
```

---

## 5. Kepatuhan terhadap Aturan (`.agents/rules`)

- **Frontend Design Rules (`frontend-design.md`):** Menggunakan sistem satu bagian per layar (*island sections*), batas simetris (*equal edges*), foto nyata medis berkualitas tinggi, micro-interaction halus (hover scale 1.02–1.05x, lift 2px), tanpa efek shader berlebihan, dan bahasa yang membumi tanpa AI slop.
- **Tailwind Development Rules (`tailwindcss-development.md`):** Menggunakan Tailwind CSS v4 dengan sintaks `@import "tailwindcss"`, CSS-first theme, penggunaan `gap` alih-alih margin bertumpuk, serta utility modern tanpa class v3 yang deprecated.

