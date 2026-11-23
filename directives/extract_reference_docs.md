# Directive: Ekstraksi Dokumen Referensi

## 1. Objective
Mengekstrak isi dokumen spesifikasi dan acuan (seperti DPPL, SKPL, Business Case) dari folder `dokumen&referensi/` menjadi teks bersih di folder `.tmp/` untuk analisis kebutuhan sistem SIM Klinik.

## 2. Required Inputs
- File target `.docx` di folder `dokumen&referensi/`.
- Interpreter Python yang terkonfigurasi.

## 3. Authorized Scripts
- `execution/parse_docx.py`
  - Argument `--input`: path ke file `.docx`.
  - Argument `--output`: path tujuan file `.txt` di `.tmp/`.

## 4. Expected Outputs
- File teks hasil ekstraksi tersimpan di `.tmp/<nama_dokumen>.txt`.
- Karakter teks terbaca dengan encoding UTF-8.

## 5. Edge Cases & Error Handling
- Jika dokumen mengandung tabel kompleks atau gambar, skrip mengekstrak teks paragraf. Jika format XML tidak standar, skrip akan menampilkan pesan error validasi XML yang perlu dianalisis sesuai Auto-Correction Protocol.

