---
trigger: glob
globs: "*.php, app/**/*.php, routes/*.php, database/migrations/*.php, config/*.php"
description: "Best practice Laravel untuk menulis, mereview, atau merefaktor kode PHP backend: controller, model, migration, form request, policy, job, command, service class, dan Eloquent query. Mencakup performa query, caching, autorisasi, validasi, error handling, queue/job, route, dan keputusan arsitektur."
---

# Laravel Best Practices

## Konsistensi Utama

Sebelum menerapkan aturan apapun, periksa apa yang sudah dilakukan aplikasi. Laravel menawarkan banyak pendekatan valid, dan pilihan terbaik adalah yang sudah digunakan codebase, meskipun pola lain secara teoritis lebih baik. **Inkonsistensi lebih buruk dari pola suboptimal.**

Periksa file sibling, controller terkait, model, atau test untuk pola yang sudah ada. Jika ada, ikuti. Jangan perkenalkan cara kedua.

## Cara Menerapkan

1. Periksa file yang berubah, kode di sekitarnya, konfigurasi proyek, dan test terkait untuk pola yang sudah ada. Deviate hanya untuk defect correctness atau security, dan sebutkan deviasinya.
2. Petakan setiap concern yang terpengaruh ke indeks aturan di bawah.
3. Buat perubahan terkecil yang koheren. Pertahankan arsitektur dan penamaan aplikasi.
4. Verifikasi API Laravel yang sensitif terhadap versi untuk versi yang terinstall.
5. Jalankan test yang paling relevan terlebih dahulu.
6. Baca ulang diff terhadap setiap aturan yang dipetakan sebelum selesai.

## Indeks Aturan per Concern

| Concern | Panduan |
|---|---|
| **Query count, eager loading, indexes, dataset besar** | Selalu eager-load relasi (`with()`). Gunakan `chunk()` / `cursor()` untuk dataset besar. Pastikan kolom yang di-filter/sort memiliki index. |
| **Subquery, aggregate, complex ordering** | Gunakan subquery Eloquent daripada query mentah jika memungkinkan. Hindari N+1 di resource/serialization. |
| **Model, relationship, scope, cast** | Definisikan relasi eksplisit. Gunakan scope untuk query yang sering dipakai. Gunakan `casts()` method (Laravel 11+). |
| **Auth, authorization, input safety** | Gunakan Policy untuk autorisasi. Jangan trust input user. Simpan secret di `.env`. Validasi upload file. |
| **Form Request dan validasi** | Gunakan Form Request untuk validasi kompleks. Pisahkan aturan store vs update. |
| **Controller, route binding, resource, middleware** | Gunakan route model binding implicit. Controller single-responsibility. Resource class untuk API response. |
| **Schema, kolom, foreign key, index** | Satu migration per perubahan logis. Selalu tambahkan foreign key constraint. Jangan drop/rename kolom dalam satu deployment. |
| **Job, retry, uniqueness, batch, Horizon** | Implement `ShouldQueue`. Set `$tries`, `$timeout`, `$backoff`. Gunakan `UniqueJob` jika perlu. |
| **Cache lifetime, invalidation, lock** | Set TTL eksplisit. Gunakan cache tag untuk invalidation grup. Gunakan atomic lock untuk operasi concurrent. |
| **HTTP client, retry, timeout** | Set timeout eksplisit. Gunakan `retry()`. Gunakan `Http::fake()` di test. |
| **Exception, reporting, rendering** | Jangan catch-all generic exception. Gunakan custom exception class. Log konteks yang berguna. |
| **Event dan notification** | Gunakan event untuk decouple. Notification untuk multi-channel (mail, SMS, database). |
| **Scheduled task, overlap protection** | Gunakan `withoutOverlapping()`. Gunakan `onOneServer()` untuk multi-instance. |
| **Collection, lazy iteration** | Gunakan `LazyCollection` untuk file besar. Hindari `->get()` di collection besar. |
| **Blade component, attribute** | Gunakan Blade component untuk UI reusable. Pass data via props eksplisit. |
| **Config dan environment** | Jangan panggil `env()` di luar file config. Gunakan `config()` helper. |
| **Naming, helper, file boundary, PHP style** | Ikuti konvensi PSR-12. Nama class dan method deskriptif. |
| **Architecture: action, service, dependency** | Hindari abstraksi spekulatif. Extract hanya saat membuat boundary domain, menghilangkan duplikasi, atau membuat behavior testable secara independen. |

## Aturan Keputusan

1. **Pilih fitur framework** dan abstraksi aplikasi yang sudah ada di atas helper baru atau dependency baru.
2. **Hindari abstraksi spekulatif.** Extract kode hanya saat membuat boundary domain yang jelas, menghilangkan duplikasi bermakna, atau membuat behavior testable secara independen.
3. **Jauhkan akses database dari Blade views** dan cegah hidden N+1 query di controller, resource, job, dan serialization.

