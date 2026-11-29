# 📋 Panduan Lengkap Instalasi & Setup Proyek SIM & CRM Klinik Pratama UNUSA

Dokumen panduan ini ditujukan bagi anggota tim/rekan pengembang untuk mengunduh, mengonfigurasi, dan menjalankan proyek **SIM & CRM Klinik Pratama UNUSA** di komputer lokal berbasis **Laragon (Windows)**.

---

## 📌 Daftar Isi
1. [Persiapan Awal Sebelum Mulai](#1-persiapan-awal-sebelum-mulai)
2. [Pilihan A: Menggunakan Git di VS Code (Rekomendasi Developer)](#2-pilihan-a-menggunakan-git-di-vs-code)
3. [Pilihan B: Menggunakan File ZIP (Alternatif Praktis Tanpa Git)](#3-pilihan-b-menggunakan-file-zip)
4. [Konfigurasi & Setup Database (Wajib Dilakukan)](#4-konfigurasi--setup-database)
5. [Menjalankan Aplikasi di Browser](#5-menjalankan-aplikasi-di-browser)
6. [Daftar Akun Login Demo](#6-daftar-akun-login-demo)
7. [Troubleshooting & Solusi Error Umum](#7-troubleshooting--solusi-error-umum)

---

## 1. Persiapan Awal Sebelum Mulai

Sebelum mengunduh proyek, pastikan laptop Anda sudah memenuhi syarat berikut:

### A. Software yang Wajib Terpasang
* **Laragon (Full Edition)**: Unduh di [https://laragon.org/download/](https://laragon.org/download/)  
  *(Pastikan paket Full Edition yang sudah menyertakan PHP >= 8.2, Apache, MySQL, dan Composer).*
* **Node.js (LTS Version)**: Unduh di [https://nodejs.org/](https://nodejs.org/)  
  *(Dibutuhkan untuk build frontend Tailwind v4, Three.js, GSAP, Lenis, dan Motion).*  
  *Cek di CMD/Terminal:*
  ```bash
  node -v
  npm -v
  ```

### B. Bersihkan Folder Lama (Jika Sebelumnya Pernah Mengunduh)
1. Buka folder direktori web Laragon Anda, biasanya di:  
   `C:\laragon\www\` (atau `D:\laragon\www\` tergantung lokasi instalasi Laragon).
2. Jika sudah ada folder lama bernama `sim_klinik`, **rename** menjadi `sim_klinik_backup` atau hapus jika sudah tidak digunakan. Tujuannya agar kodingan lama tidak bertabrakan dengan update terbaru.

### C. Buat Database Kosong di phpMyAdmin
1. Buka aplikasi **Laragon**, lalu klik tombol **Start All** (pastikan Apache & MySQL menyala hijau).
2. Buka browser dan buka alamat: `http://localhost/phpmyadmin` (atau klik tombol **Database** di Laragon).
3. Klik menu **New** di sidebar kiri.
4. Masukkan nama database persis seperti ini:  
   **`db_sim_klinik`**
5. Klik **Create**. *(Biarkan kosong, jangan buat tabel manual).*

---

## 2. Pilihan A: Menggunakan Git di VS Code

> **Catatan Penting Git:**  
> Kodingan terbaru aktif berada di branch **`feature/frontend-react`**, bukan di `main`. Pastikan Anda berpindah (*checkout*) ke branch tersebut.

---

### KASUS 1: Jika Anda SUDAH Membuka Folder Proyek di VS Code (Tinggal Update)

#### Cara Lewat Menu Tampilan VS Code (GUI):
1. Buka proyek `sim_klinik` di VS Code.
2. Buka panel **Source Control** di sidebar kiri (`Ctrl + Shift + G`).
3. Klik ikon titik tiga (**`...`**) di bagian atas panel -> pilih **Branch** -> klik **Fetch**. *(Ini menyegarkan daftar branch dari GitHub).*
4. Lihat pada **pojok kiri paling bawah** jendela VS Code (biasanya tertulis `main` atau `master`).
5. **Klik nama branch tersebut**, lalu pada daftar menu yang muncul di bagian atas layar VS Code, pilih:  
   👉 **`origin/feature/frontend-react`**
6. Selesai! VS Code akan langsung beralih ke kodingan terbaru.

#### Cara Lewat Terminal VS Code (CLI):
Buka terminal di VS Code (`Ctrl + ~`), lalu ketik perintah berikut:
```bash
git fetch origin
git checkout feature/frontend-react
git pull origin feature/frontend-react
```

---

### KASUS 2: Jika Anda BARU MAU Clone dari Awal Menggunakan VS Code

1. Buka aplikasi **VS Code**.
2. Tekan tombol keyboard **`Ctrl + Shift + P`** untuk membuka Command Palette.
3. Ketik: `Git: Clone` lalu tekan **Enter**.
4. Masukkan URL repository GitHub:
   ```text
   https://github.com/muhamadabdulroufn-ui/sim_klinik.git
   ```
5. Pilih folder tujuan penyimpanan di direktori web Laragon Anda:  
   `C:\laragon\www\`
6. Tunggu proses clone selesai, lalu klik pop-up **Open Repository** di pojok kanan bawah.
7. Alihkan branch ke versi terbaru:
   * Klik tulisan `main` di pojok kiri bawah VS Code.
   * Pilih branch **`origin/feature/frontend-react`**.

---

## 3. Pilihan B: Menggunakan File ZIP

Gunakan opsi ini jika Anda tidak ingin menggunakan Git:

1. Unduh file arsip proyek branch terbaru melalui link langsung ini:  
   👉 **[Download ZIP Branch feature/frontend-react](https://github.com/muhamadabdulroufn-ui/sim_klinik/archive/refs/heads/feature/frontend-react.zip)**
2. Ekstrak file ZIP hasil download.
3. Folder hasil ekstraksi biasanya bernama `sim_klinik-feature-frontend-react`. **Ganti nama (rename)** folder tersebut menjadi:  
   `sim_klinik`
4. Pindahkan folder `sim_klinik` ke dalam folder:  
   `C:\laragon\www\sim_klinik`

---

## 4. Konfigurasi & Setup Database

Buka **Terminal Laragon** (klik tombol **Terminal** di aplikasi Laragon) atau Terminal di VS Code (`Ctrl + ~`), pastikan Anda berada di direktori `sim_klinik`, lalu jalankan langkah-langkah berikut:

### Langkah 1: Masuk ke Direktori Proyek
```bash
cd C:\laragon\www\sim_klinik
```

### Langkah 2: Salin File Konfigurasi Environment (.env)
File `.env.example` sudah disesuaikan default menggunakan database `db_sim_klinik`:
```bash
copy .env.example .env
```

### Langkah 3: Install Dependensi Backend (PHP/Laravel)
```bash
composer install
```

### Langkah 4: Generate Kunci Keamanan Aplikasi
```bash
php artisan key:generate
```

### Langkah 5: Generate Tabel & Isi Data Awal (Migrate & Seed)
Perintah ini akan secara otomatis membuat semua tabel ke dalam database `db_sim_klinik` dan mengisikan data master (layanan poli, fasilitas, jadwal dokter, serta akun login):
```bash
php artisan migrate --seed
```

### Langkah 6: Install Dependensi Frontend & Build Aset
Menginstall library Three.js, GSAP, Lenis, Motion, dan Tailwind v4 lalu mengompilasinya:
```bash
npm install
npm run build
```

---

## 5. Menjalankan Aplikasi di Browser

Setelah semua langkah di atas selesai, jalankan server pengembangan Laravel:

```bash
php artisan serve
```

Buka browser web (Chrome, Edge, Firefox) dan akses:
* **Akses Lokal Port 8000:** [http://127.0.0.1:8000](http://127.0.0.1:8000)
* **Akses Virtual Host Laragon:** [http://sim_klinik.test](http://sim_klinik.test) *(aktif otomatis jika fitur auto-vhost Laragon aktif)*

---

## 6. Daftar Akun Login Demo

Setelah perintah `php artisan migrate --seed` dijalankan, sistem secara otomatis menyediakan akun uji coba untuk masing-masing hak akses:

| Peran (Role) | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Super Administrator** | `superadmin@klik.unusa.ac.id` | `superadmin123` | Akses penuh seluruh modul & kelola pengguna |
| **Administrator Klinik** | `admin@klik.unusa.ac.id` | `admin123` | Kelola operasional, jadwal, promo & artikel |
| **Dokter Klinik** | `dokter@klik.unusa.ac.id` | `dokter123` | Kelola rekam medis & jadwal pemeriksaan |
| **Pasien Demo (Member)** | `member@klik.unusa.ac.id` | `member123` | Pendaftaran antrean, cek riwayat pemeriksaan |

---

## 7. Troubleshooting & Solusi Error Umum

### 1. Database Error / Ingin Mengulang Data dari Awal
Jika data di database teracak atau ada error tabel, Anda bisa mereset ulang secara bersih dengan perintah:
```bash
php artisan migrate:fresh --seed
```

### 2. Animasi atau Tampilan Berantakan / Aset Tidak Muncul
Pastikan aset frontend telah di-compile ulang dengan perintah:
```bash
npm run build
```
Atau jika Anda sedang aktif mengedit tampilan frontend secara langsung, gunakan mode watch:
```bash
npm run dev
```

### 3. File `.env` Tidak Konek ke Database
Buka file `.env` di VS Code dan pastikan bagian konfigurasi database persis seperti ini:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sim_klinik
DB_USERNAME=root
DB_PASSWORD=
```
*(Kosongkan `DB_PASSWORD=` karena instalasi bawaan MySQL di Laragon tidak menggunakan password).*

---
*Dokumen ini dibuat secara otomatis dan diperbarui untuk branch `feature/frontend-react` SIM & CRM Klinik Pratama UNUSA.*
