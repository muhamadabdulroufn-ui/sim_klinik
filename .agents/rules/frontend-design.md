---
trigger: model_decision
description: "Standar desain frontend, estetika UI/UX, tata letak layar, tipografi, micro-interactions, dan pedoman anti-slop saat membuat, mendesain ulang, atau memodifikasi tampilan halaman web, template Blade, CSS, dan komponen antarmuka pengguna."
---

# Frontend Design & UI/UX Standards (Anti-Slop Design System)

Aturan ini menetapkan standar kualitas visual dan arsitektur frontend tingkat tinggi (setara dengan figma.com dan x.ai): copy yang lugas, konsistensi sistem, satu bagian per layar, batas konten simetris, aset visual nyata, dan micro-interaction yang halus.

---

## 1. Sembilan Aturan Utama (House Rules)

Aturan-aturan berikut wajib dipatuhi di atas instruksi lainnya:

1. **Tanpa Keterangan Gambar (No Captions):** Jangan pernah menaruh keterangan/penjelasan (caption) di bawah gambar, visual, atau render. Kredit lisensi diletakkan pada satu baris footer.
2. **Visual Selalu Ter-render:** Setiap visual harus tampil sempurna tanpa area kosong pada breakpoint 1440px, 1024px, 768px, dan 390px.
3. **Satu Bagian per Layar (One Section per Screen):**
   - Hero section berdiri sendiri di layar pertama.
   - Setiap section berukuran tepat 1 atau 2 layar tinggi viewport pada 1440x900.
   - Tidak boleh ada heading dari section berikutnya yang mengintip di bawah layar.
4. **Batas Konten Simetris (Equal Edges):** Batas kiri dan kanan konten harus seimbang dan sejajar dengan grid/wrapper.
5. **Micro-Animations Halus:**
   - Card dengan tautan naik 2px saat hover (`translateY(-2px)`).
   - Foto zoom halus 1.02–1.03x di dalam bingkai saat hover.
   - Tombol bereaksi saat hover dan menekan saat klik (`active`).
   - Loop kartu/carousel berdurasi 2.5–4 detik.
   - Tidak ada efek tilt miring berlebihan atau carousel otomatis berkecepatan tinggi.
   - Hero masuk sekali saat load (`data-enter`).
6. **Fotografi Nyata & Relevan:** Gunakan foto nyata berkualitas tinggi. Hindari gambar vektor generik AI atau 3D jika tidak diminta secara spesifik.
7. **Ikon Berwarna Asli (Real Full-Colour Icons):** Gunakan ikon asli dari tool/aplikasi yang dikenal; visual diagram dibuat terstruktur dan bersih.
8. **Efek Shader & Scene Hanya untuk Bidang Teknis:** Efek shader/partikel canggih hanya untuk situs bertema teknologi, AI, software, atau gaming. Untuk layanan umum, klinik, kafe, atau toko fisik, gunakan fotografi dan warna flat yang solid.
9. **Standar Alamat & Kontak:** Format alamat hanya nama jalan dan distrik/kota. Kontak gunakan format standar atau domain `.example` untuk demo, jangan gunakan data palsu acak yang menyerupai data pribadi asli.

---

## 2. Klasifikasi Jenis Bisnis (Business Kind)

Setiap halaman harus disesuaikan dengan jenis industrinya:

| Jenis Bisnis | Kategori (`kind`) | Fokus Visual & Layout |
|---|---|---|
| **Layanan / Jasa / Medis** (Klinik, RS, Agensi, Profesional) | `service` | Foto fasilitas nyata, tim dokter/staf profesional, alur layanan jelas, tombol aksi reservasi/kontak yang menonjol. Warna bersih, tanpa efek animasi berlebihan. |
| **Aplikasi / Software / SaaS / SIM** | `software` | UI aplikasi nyata (tabel data, kartu ringkasan, alur kerja sistem), palet warna fungsional, rasio kontras tinggi, navigasi cepat. |
| **Produk Fisik / Hardware** | `product` / `tech` | Foto produk beresolusi tinggi dari berbagai sudut pandang, spesifikasi nyata, fitur utama yang divisualisasikan. |
| **Tempat Fisik** (Kafe, Restoran, Apotek) | `place` | Foto suasana ruangan, menu/katalog unggulan, lokasi, jam operasional, dan petunjuk arah. |

---

## 3. Struktur Layout & Viewport

- **Layar Pertama (The Hero):**
  - Menyampaikan dengan jelas: apa yang ditawarkan, untuk siapa, dan satu fakta konkret.
  - Memiliki maksimal dua tombol aksi utama (Call to Action / CTA) yang diletakkan di atas fold.
  - Heading (H1) harus memiliki kata benda yang jelas, bukan sekadar kata sifat metaforis.
- **Rhythm & Grid:**
  - Setiap section dibungkus dalam container wrapper yang konsisten (`.wrap` / `.container`).
  - H2 selalu menjadi elemen pembuka di bagian atas section.
  - Dua tingkat nesting maksimal per card/container untuk mencegah layout yang terlalu padat.
- **Responsivitas:**
  - **1440px (Desktop):** Layout penuh, padding seimbang, rasio visual optimal.
  - **1024px & 768px (Tablet):** Kolom bertumpuk rapi, teks tetap proporsional.
  - **390px & 320px (Mobile):** Satu kolom penuh, tombol berukuran penuh (full-width), target sentuh (touch target) minimal tinggi 44px dengan jarak antar elemen minimal 8px, tanpa horizontal scrolling (`overflow-x: hidden`).

---

## 4. Tipografi & Copywriting

1. **Tanpa Kata Klise / AI Slop:** Hindari frasa generik seperti *"Unlock your potential"*, *"Revolutionize your workflow"*, *"Next-gen solution"*. Tulis copy yang lugas, spesifik, dan membumi.
2. **Heading & Subheading:**
   - H1 menyatakan kategori solusi dan target pengguna atau nama entitas.
   - H2, H3 menggunakan kata benda yang mendeskripsikan fitur nyata.
   - Jika heading memiliki teks abu-abu/sekunder, pastikan teks tersebut berupa kalimat utuh yang terstruktur.
3. **Label Tombol (Button Copy):**
   - Gunakan format **Kata Kerja + Kata Benda** (contoh: *"Daftar Pasien"*, *"Cetak Rekam Medis"*, *"Buat Janji Temu"*).
   - Hindari tombol ambigu satu kata seperti *"Kirim"* atau *"Klik Disini"*.

---

## 5. Komponen & Desain Sistem

- **Satu Sistem Tombol:** Tentukan satu varian tombol utama (Primary) dan satu tombol sekunder (Secondary/Outline) yang konsisten di seluruh halaman.
- **Satu Sistem Kartu (Card Family):** Radius sudut (border-radius) konsisten di seluruh elemen (gunakan preset `soft` 6-8px atau `round` 12-16px, jangan mencampur keduanya secara acak).
- **Kontras Warna:** Pastikan teks memenuhi standar aksesibilitas WCAG AA (rasio kontras minimal 4.5:1 untuk teks normal).
- **Formulir:** Setiap input harus memiliki label eksplisit yang terlihat, pesan validasi/error berada tepat di bawah field terkait, dan tombol submit memiliki status loading/disabled saat diproses.

---

## 6. Daftar Pantangan Mutlak (Never)

- **DILARANG** menggunakan efek fade-in otomatis per baris yang terpicu saat scroll hingga memperlambat pengguna membaca konten.
- **DILARANG** menggunakan efek parallax berlebihan pada teks atau manipulasi scroll pengguna (scroll-jacking).
- **DILARANG** menggunakan foto stok palsu beresolusi rendah yang jelas-jelas tidak mencerminkan layanan/produk klien.
- **DILARANG** menggunakan warna aksen violet/lavender saturasi tinggi yang sering diidentifikasi sebagai template AI default.
- **DILARANG** menciptakan ulasan (review/testimoni) palsu atau statistik buatan tanpa sumber data nyata.
- **DILARANG** membiarkan elemen visual kosong atau broken images (`alt` text tanpa fallback styling).

