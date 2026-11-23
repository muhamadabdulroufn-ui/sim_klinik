# 📋 Tutorial Instalasi SIM & CRM Klinik Pratama UNUSA
## (Khusus Download ZIP dari GitHub — Tanpa Git)

---

> **PENTING:**
> Tutorial ini dibuat **sangat detail langkah per langkah** untuk teman yang belum pernah menjalankan proyek Laravel + React sebelumnya.

---

## TAHAP 0: Software yang Harus Diinstal Terlebih Dahulu

Sebelum memulai, pastikan laptop sudah terpasang 2 software ini:

### ✅ A. Install Laragon (Full Edition)

1. Buka browser, kunjungi: **https://laragon.org/download/**
2. Klik tombol **"Download Laragon Full"** (bukan yang "Lite")
3. Jalankan installer-nya, klik **Next → Next → Install → Finish**
4. Laragon sudah termasuk: **PHP 8.x**, **MySQL 8.x**, **Apache**, **Composer**, dan **phpMyAdmin**

### ✅ B. Install Node.js (Versi LTS)

1. Buka browser, kunjungi: **https://nodejs.org**
2. Klik tombol hijau **"LTS" (Long Term Support)** — jangan yang "Current"
3. Jalankan installer-nya, klik **Next → Next → Install → Finish**
4. Node.js sudah termasuk **npm** (manajer paket frontend)

### 🔍 Cara Mengecek Semua Sudah Terpasang

Buka **Laragon** → klik tombol **"Terminal"** di pojok bawah, lalu ketik satu per satu:

```bash
php -v
```
> Harus muncul: `PHP 8.x.x`

```bash
composer -V
```
> Harus muncul: `Composer version 2.x.x`

```bash
node -v
```
> Harus muncul: `v22.x.x` atau lebih baru

```bash
npm -v
```
> Harus muncul: `10.x.x` atau lebih baru

Jika semua muncul versinya, berarti **SIAP LANJUT** ✅

---

## TAHAP 1: Download ZIP dari GitHub

1. Buka browser, kunjungi:
   > **https://github.com/muhamadabdulroufn-ui/sim_klinik**

2. Klik tombol hijau **"<> Code"** (atau **"<> Kode"**) di sebelah kanan atas daftar file

3. Pastikan **tab yang aktif adalah branch `feature/frontend-react`**
   - Jika masih tertulis `master` (atau `utama`), klik dropdown tersebut lalu pilih **`feature/frontend-react`**

4. Setelah branch sudah benar, klik tombol hijau **"<> Code"** → pilih **"Download ZIP"** (atau **"Unduh ZIP"**)

> **💡 Link Download Langsung (Sekali Klik):**
> https://github.com/muhamadabdulroufn-ui/sim_klinik/archive/refs/heads/feature/frontend-react.zip

---

## TAHAP 2: Extract ZIP ke Folder Laragon

1. Buka **File Explorer**, cari file ZIP yang baru saja diunduh (di folder `Downloads`)

2. **Klik kanan** pada file ZIP → pilih **"Extract All..."** atau **"Extract Here"**

3. Setelah di-extract, akan muncul folder bernama:
   ```
   sim_klinik-feature-frontend-react
   ```

4. **Rename** (ganti nama) folder tersebut menjadi:
   ```
   sim_klinik
   ```

5. **Pindahkan / Cut-Paste** folder `sim_klinik` ke dalam:
   ```
   C:\laragon\www\
   ```

6. Hasilnya harus menjadi seperti ini:
   ```
   C:\laragon\www\sim_klinik\
   ├── app\
   ├── database\
   ├── public\
   ├── resources\
   ├── routes\
   ├── package.json
   ├── composer.json
   └── TUTORIAL.md
   ```

---

## TAHAP 3: Buat Database di phpMyAdmin

1. Pastikan **Laragon sudah berjalan** (buka Laragon → klik **"Start All"** sampai Apache dan MySQL berwarna hijau)

2. Buka browser, ketik di address bar:
   ```
   localhost/phpmyadmin
   ```

3. Di halaman phpMyAdmin:
   - Klik menu **"New"** (di sidebar kiri paling atas)
   - Di kolom **"Database name"**, ketik: **`sim_klinik`**
   - Klik tombol **"Create"**

4. Database kosong `sim_klinik` sekarang sudah siap ✅

---

## TAHAP 4: Install Semua Dependensi (Backend + Frontend)

1. Buka **Laragon** → klik tombol **"Terminal"** di pojok bawah

2. Masuk ke folder proyek:
   ```bash
   cd C:\laragon\www\sim_klinik
   ```

3. **Install paket backend Laravel (PHP):**
   ```bash
   composer install
   ```
   > ⏳ Tunggu sampai selesai (1–3 menit). Jangan ditutup.

4. **Install paket frontend React + GSAP + Three.js + Lenis (Node.js):**
   ```bash
   npm install
   ```
   > ⏳ Tunggu sampai selesai (1–2 menit). Paket-paket berikut akan otomatis terpasang:
   > - React 19, Tailwind CSS 4, Lucide React
   > - GSAP (animasi), Lenis (smooth scroll)
   > - Three.js, React Three Fiber, Drei (3D)

---

## TAHAP 5: Konfigurasi File Environment (.env)

1. Masih di terminal yang sama, ketik:
   ```bash
   copy .env.example .env
   ```

2. Lalu generate application key:
   ```bash
   php artisan key:generate
   ```
   > Harus muncul: `Application key set successfully.`

3. **Buka file `.env`** dengan Notepad:
   ```bash
   notepad .env
   ```

4. Cari dan pastikan bagian database tertulis seperti ini:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sim_klinik
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > Catatan: Di Laragon, password MySQL default-nya **kosong** (tidak perlu diisi apa-apa).

5. **Simpan** (`Ctrl + S`) dan tutup Notepad.

---

## TAHAP 6: Isi Database dengan Tabel dan Data Awal

Masih di terminal, ketik:

```bash
php artisan migrate --seed
```

> ⏳ Tunggu beberapa detik. Akan muncul daftar tabel yang berhasil dibuat.
> Data awal (akun admin, dokter, pasien) otomatis terisi.

---

## TAHAP 7: Jalankan Aplikasi 🚀

Sekarang buka **2 terminal** secara bersamaan:

### Terminal 1 — Jalankan Backend Laravel:
```bash
cd C:\laragon\www\sim_klinik
php artisan serve
```
> Akan muncul: `Server running on [http://127.0.0.1:8000]`
> **Jangan ditutup! Biarkan berjalan.**

### Terminal 2 — Jalankan Frontend React:
*(Buka terminal baru di Laragon, atau buka CMD baru)*
```bash
cd C:\laragon\www\sim_klinik
npm run react
```
> Akan muncul: `VITE ready in xxx ms → Local: http://localhost:3000/`
> **Jangan ditutup! Biarkan berjalan.**

---

## TAHAP 8: Buka di Browser 🎉

Buka **Google Chrome** atau **Microsoft Edge**, lalu ketik:

```
http://localhost:3000
```

### 🎊 Tampilan Landing Page SIM & CRM Klinik Pratama UNUSA sudah muncul!

Fitur yang langsung terlihat:
- ✅ Landing Page dengan hero animasi, carousel fasilitas
- ✅ 4 Video Profil UNUSA (layout berselang-seling / Bento Grid)
- ✅ Struktur Organisasi dengan foto staff
- ✅ Kalkulator Kesehatan BMI
- ✅ Halaman Login → Dashboard Pasien dengan Chatbot Nusa AI

---

## Akun Login untuk Masuk ke Dashboard

Klik tombol **"Masuk / Login"** di Landing Page, lalu gunakan:

| Role | Email | Password |
| :--- | :--- | :--- |
| 👨‍💼 **Admin** | `admin@unusa.ac.id` | `password` |
| 🩺 **Dokter** | `dokter@unusa.ac.id` | `password` |
| 🧑‍🎓 **Pasien** | `pasien@unusa.ac.id` | `password` |

---

## ❓ Troubleshooting (Jika Ada Masalah)

### Masalah 1: `'php' is not recognized`
**Penyebab:** Terminal dibuka bukan dari Laragon.  
**Solusi:** Tutup terminal, buka **Laragon** → klik tombol **"Terminal"** (terminal bawaan Laragon sudah mengenali PHP).

### Masalah 2: `npm run react` muncul error merah "execution policy"
**Penyebab:** PowerShell memblokir skrip npm.  
**Solusi:** Ketik perintah ini sebagai gantinya:
```bash
cmd /c "npm run react"
```

### Masalah 3: Halaman muncul tapi tanpa warna / CSS (teks biru polos)
**Penyebab:** File `public/hot` mengganggu.  
**Solusi:** Hapus file `public/hot` (jika ada), lalu jalankan:
```bash
npm run build
```
Lalu refresh browser (`Ctrl + F5`).

### Masalah 4: Error `SQLSTATE: Unknown database 'sim_klinik'`
**Penyebab:** Database belum dibuat di phpMyAdmin.  
**Solusi:** Buka `localhost/phpmyadmin` → Klik **New** → Ketik `sim_klinik` → **Create** → Lalu ulangi `php artisan migrate --seed`.

### Masalah 5: `localhost:3000` muncul "This site can't be reached"
**Penyebab:** Terminal 2 (`npm run react`) belum dijalankan atau tertutup.  
**Solusi:** Buka terminal baru → `cd C:\laragon\www\sim_klinik` → jalankan `npm run react`.

---

> **Tim Pengembang SIM & CRM Klinik Pratama UNUSA** — November 2026

