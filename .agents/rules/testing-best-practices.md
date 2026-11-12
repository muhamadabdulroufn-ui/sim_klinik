---
trigger: glob
globs: "tests/**/*.php, tests/**"
description: "Best practice testing Laravel: desain test, coverage, naming, struktur, assertion, isolasi dependency, HTTP/security boundary, dan performa test suite. Berlaku saat menulis, mereview, atau merefaktor test PHPUnit/Pest di proyek Laravel."
---

# Testing Best Practices (Laravel)

Proyek ini menggunakan PHPUnit. Ikuti panduan yang sesuai.

## Konsistensi Utama

Baca test di sekitar sebelum memilih sintaks dan organisasi. Pola yang berulang di seluruh proyek adalah konvensi, dan **konvensi proyek lebih utama dari skill ini.** Ikuti konvensi yang ada dan berikan test baru struktur yang sama.

Aturan ini mengatur test yang Anda tulis sekarang. Test yang sudah ada mengikuti konvensi proyek bukan merupakan defect hanya karena bertentangan dengan skill ini. Jangan hapus atau tulis ulang.

## Apa yang Harus Ditest

1. **Test observable behavior dan application contract.** Test harus tetap pass setelah perubahan implementasi selama behavior tetap sama.
2. **Cover setiap keputusan yang berubah** dan setiap failure mode bernilai tinggi. Keputusan = branch, validasi, kalkulasi, atau autorisasi.
3. **Exercise deklarasi melalui behavior** daripada mengulang teksnya.
4. **Serahkan behavior framework ke test framework.** Testing konfigurasi proyek ≠ testing framework. Constrained relationship, cast, scope, atau validation rule milik proyek ini.
5. **Simpan setiap test yang bisa mendeteksi defect berbeda.** Jika dua test mendeteksi defect sama, pangkas test layer lebih tinggi ke satu kasus dan laporkan duplikasi. **Jangan hapus test yang ada.**
6. **Tulis feature test terlebih dahulu.** Unit test hanya untuk logika yang tidak menggunakan framework.
7. **Tulis feature test untuk setiap behavior yang reachable melalui request.**
8. **Gunakan tool test yang diinstall proyek.** Jangan tambahkan dependency test baru tanpa diminta user.

## Cara Menerapkan

1. Baca kode yang ditest. Baca test di direktori yang sama. Identifikasi setiap keputusan dalam kode.
2. Pilih setiap cabang yang berlaku dari indeks aturan di bawah.
3. Laporkan setiap defect dalam kode sebelum menulis test (method tanpa body, policy tanpa action, write action tanpa validasi). Test behavior aktual. Laporkan defect ke user.
4. Tulis test. Jalankan set test terkecil yang mencakup perubahan. Test harus pass.
5. Periksa setiap item yang berlaku dari aturan review.

## Indeks Aturan per Subject

| Subject | Panduan |
|---|---|
| **Fitur framework yang mungkin sudah melakukannya** | Periksa apakah Laravel sudah menyediakan assertion/helper bawaan sebelum menulis custom. Gunakan `assertDatabaseHas`, `assertJson`, `assertRedirect`, dll. |
| **Layout file dan penamaan test** | Test class di folder yang mirror struktur app. Nama method deskriptif: `test_user_can_create_appointment()`. Group test terkait. |
| **Arrange-Act-Assert dan assertion yang benar** | Satu act per test. Gunakan assertion paling spesifik yang tersedia. Hindari `assertTrue($result)` jika ada assertion lebih kuat. |
| **Endpoint coverage: auth, authorization, validasi** | Test setiap endpoint: guest ditolak, user authorized berhasil, user unauthorized ditolak, validasi gagal mengembalikan error yang tepat. |
| **Factory, test data, dan input value** | Gunakan factory untuk create test data. Jangan hardcode ID. Satu factory state per variasi behavior. Buat data di test yang membutuhkannya. |
| **Fake, mock, outbound HTTP, time, database** | Gunakan facade `fake()` untuk Mail, Notification, Event, Queue. `Http::fake()` untuk HTTP external. `Carbon::setTestNow()` untuk time-dependent test. `RefreshDatabase` trait. |
| **Security: escaping, injection, cross-tenant, privilege** | Test akses cross-tenant ditolak. Test privilege escalation gagal. Test input sanitization. |
| **Performa test suite** | Gunakan `RefreshDatabase` bukan `DatabaseMigrations`. Minimalkan setup per test. Gunakan `--parallel` jika tersedia. |
| **Reviewing test** | Periksa: test menguji behavior bukan implementasi, naming deskriptif, assertion spesifik, tidak ada logic di test, setup minimal, test independen satu sama lain. |

## Prinsip Utama

- **Test behavior, bukan implementasi.** Test harus survive refactoring selama behavior sama.
- **Satu assertion per concern.** Satu test bisa punya beberapa assertion tapi semuanya harus mengecek satu behavior.
- **Test isolation.** Setiap test independen, tidak bergantung pada urutan atau state dari test lain.
- **Fail fast.** Test yang gagal harus memberikan pesan yang jelas tentang apa yang salah.

