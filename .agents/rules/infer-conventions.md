---
trigger: model_decision
description: "Menganalisis dan menyimpulkan konvensi koding Laravel yang berlaku di proyek ini. Gunakan saat user ingin mendeteksi, menyimpulkan, mendokumentasikan, atau menstandarkan konvensi proyek, menyelesaikan pola yang bertentangan (misalnya Form Request vs validasi inline), atau onboarding developer baru terhadap standar koding proyek."
---

# Infer Conventions

Pelajari bagaimana aplikasi ini menulis kode Laravel, lalu catat sebagai aturan yang tahan lama dan bercakupan path. Anda mendokumentasikan realitas, bukan memperbaikinya.

## Aturan Dasar

1. **Konsistensi di atas segalanya.** Gaya mayoritas di codebase adalah konvensi. Jangan menilai, jangan mengusulkan pola "lebih baik", jangan mencatat apa yang seharusnya dilakukan kode. Jika aplikasi validasi inline di mana-mana, itu aturannya.
2. **Skip yang dikelola tool, simpan yang tool akan lawan.** Periksa konfigurasi Pint, Rector, dan PHPStan terlebih dahulu. Jika kode sudah di bentuk target tool aktif, tool yang mengelola — jangan catat. Tapi jika kode sengaja mempertahankan bentuk yang tool akan refactor (misalnya `getXxxAttribute()` legacy), itu persis yang harus dicatat.
3. **Catat keputusan, bukan default.** Pola konsisten layak aturan hanya jika mencerminkan pilihan: aplikasi mengambil satu opsi valid dari beberapa yang ditawarkan. Lewati default framework: anonymous migration, `$signature` command, `ShouldQueue` job, `casts()` di Laravel 11+.
4. **Pilihan arsitektur adalah emas.** Catat keberadaan DAN ketidakhadiran yang disengaja. Pola struktural yang dikomitmen aplikasi adalah sinyal tertinggi: Action classes, service objects, dedicated query objects, DTOs, Form Request vs inline, event/listener spine vs panggilan langsung, folder domain/modul.
5. **Evidence atau diam.** Konvensi butuh minimal 3 contoh konsisten tanpa rival berarti.
6. **Aturan yang dicatat menyatakan konvensi, tidak ada yang lain.** Satu atau dua baris imperatif. Tidak ada hitungan, rasio, daftar file, atau path contoh.

## Proses

### Step 0: Orientasi
- Baca `composer.json`, konfigurasi Pint/PHPStan/Rector, `.ai/rules/index.md` jika ada.
- Petakan pohon `app/`: setiap direktori di luar skeleton default Laravel (Http, Models, Providers, Console, Exceptions) adalah pola struktural — Actions, Services, Data/DTO, Queries, Repositories, ViewModels, Support, Enums, Contracts, Observers, Domain/modul.

### Step 1: Sweep Predefined
Berikan setiap dimensi tepat satu putusan:
- **Pattern** — Melewati bar, <20% rival, mencerminkan pilihan nyata. Kandidat pencatatan.
- **Conflict** — Kedua gaya ada dalam jumlah signifikan. Laporkan split, jangan catat pemenang.
- **Default** — Konsisten tapi default framework/praktik umum. Skip.
- **No signal** — Di bawah bar atau fitur tidak digunakan. Skip.
- **Tooling-owned / Already-recorded** — Skip.

### Step 2: Pass Open-ended
- Konfirmasi setiap direktori non-default `app/` dari Step 0.
- Temukan base/abstract class, trait yang dipakai di mana-mana, tenancy/authorization scoping, naming scheme, custom helper.
- Cap temuan house findings di ~5 agar tetap high-signal.

### Step 3: Konfirmasi
Presentasikan setiap kandidat dalam satu batch. Default: catat hanya yang user setujui. Mode "yolo": catat semua kandidat pola tanpa bertanya, kecuali conflict.

### Step 4: Catat
Satu panggilan `record-rule` per glob per konvensi yang disetujui. Pilih glob paling spesifik yang mencakup evidence.

### Step 5: Ringkasan
List aturan yang dicatat, conflict yang ditunda, no-signal yang notable.

## Glob Mapping

Pasang setiap aturan ke path paling spesifik:

| Konteks | Glob |
|---|---|
| Models | `app/Models/**` atau `app/Modules/*/Models/**` |
| Controllers, routing, validasi | `app/Http/**` atau `app/Modules/*/Http/**` |
| Actions, Services, DTOs | `app/Actions/**`, `app/Services/**`, `app/Data/**` |
| Tests | `tests/**` |
| Migrations | `database/migrations/**` |
| App-wide (jarang) | `app/**` |

## Edge Cases

- **Rules disabled**: Step 0-3 tetap jalan, pencatatan fallback ke manual.
- **Tiny/fresh app**: Sebagian besar dimensi no-signal — jangan catat apapun.
- **Huge app**: Sample file representatif per dimensi, jangan baca semua.
- **Re-runs**: Membaca `.ai/rules` di Step 0 membuat re-run incremental.

