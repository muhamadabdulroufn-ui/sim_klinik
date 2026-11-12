---
name: "AURA — Smart Home Dashboard"
description: "A premium, glassmorphism-based smart home control interface for managing rooms, connected devices, household notifications, calendar events, and resident wellness activity."
colors:
  primary: "#3478F6"
  primary-strong: "#245FCB"
  secondary: "#36C75A"
  tertiary: "#E25555"
  warning: "#F0A34A"
  background: "#29272B"
  background-deep: "#1D1B1F"
  surface: "rgba(255, 255, 255, 0.18)"
  surface-raised: "rgba(255, 255, 255, 0.24)"
  text-primary: "#FFFFFF"
  text-secondary: "#D1D0D5"
  text-muted: "#A7A5AC"
  border: "rgba(255, 255, 255, 0.16)"
  success: "#36C75A"
  warning-semantic: "#F0A34A"
  error: "#E25555"
  info: "#3478F6"
typography:
  display:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "2rem"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.02em"
  h1:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "1.75rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.02em"
  h2:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.25
    letterSpacing: "-0.01em"
  h3:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 600
    lineHeight: 1.35
  body-md:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
  body-sm:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 400
    lineHeight: 1.45
  label-sm:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.6875rem"
    fontWeight: 500
    lineHeight: 1.3
rounded:
  xs: "4px"
  sm: "8px"
  md: "12px"
  lg: "16px"
  xl: "22px"
  2xl: "28px"
  full: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "12px"
  lg: "16px"
  xl: "24px"
  2xl: "32px"
  3xl: "48px"
elevation:
  glass: "0 12px 40px rgba(0, 0, 0, 0.18)"
  floating: "0 18px 56px rgba(0, 0, 0, 0.26)"
  control: "0 3px 12px rgba(0, 0, 0, 0.14)"
components:
  app-shell:
    background: "rgba(32, 30, 33, 0.76)"
    backdropFilter: "blur(24px)"
    border: "1px solid rgba(255, 255, 255, 0.12)"
    rounded: "{rounded.2xl}"
    shadow: "{elevation.floating}"
  glass-card:
    background: "rgba(255, 255, 255, 0.18)"
    backdropFilter: "blur(20px)"
    border: "1px solid rgba(255, 255, 255, 0.16)"
    rounded: "{rounded.xl}"
    padding: "16px"
  glass-card-raised:
    background: "rgba(255, 255, 255, 0.24)"
    backdropFilter: "blur(22px)"
    border: "1px solid rgba(255, 255, 255, 0.19)"
    rounded: "{rounded.xl}"
    padding: "16px"
  button-primary:
    backgroundColor: "{colors.primary-strong}"
    textColor: "#FFFFFF"
    rounded: "{rounded.full}"
    padding: "10px 18px"
  button-quiet:
    backgroundColor: "rgba(255, 255, 255, 0.14)"
    textColor: "{colors.text-primary}"
    rounded: "{rounded.full}"
    padding: "10px 16px"
  icon-button:
    backgroundColor: "rgba(255, 255, 255, 0.12)"
    textColor: "{colors.text-primary}"
    rounded: "{rounded.full}"
    size: "40px"
  input:
    backgroundColor: "rgba(255, 255, 255, 0.10)"
    textColor: "{colors.text-primary}"
    border: "1px solid rgba(255, 255, 255, 0.18)"
    rounded: "{rounded.md}"
    padding: "10px 14px"
  badge:
    backgroundColor: "rgba(255, 255, 255, 0.12)"
    textColor: "{colors.text-primary}"
    rounded: "{rounded.full}"
    padding: "4px 9px"
---

# AURA — Design System

## Overview
AURA adalah antarmuka Smart Home Dashboard untuk mengontrol perangkat rumah dan melihat ringkasan aktivitas penghuni. Desain mengambil karakter visual dari gambar referensi: sebuah dashboard desktop yang tampak mengambang di atas foto interior rumah modern yang dibuat blur. Panel-panel translucent, frosted glass, kalender, kontrol AC, TV, music player, notifikasi, dan statistik aktivitas menjadi bahasa visual utamanya.

Kepribadian brand: **premium, tenang, modern, dan intuitif**. Gunakan Glassmorphism sebagai bahasa utama dan Bento Grid sebagai pola komposisi pendukung. Hindari tampilan dashboard admin generik yang penuh tabel, garis tegas, atau warna aksen berlebihan.

> Nilai warna, ukuran, dan efek di dokumen ini adalah estimasi design tokens yang diturunkan dari screenshot referensi, bukan token CSS asli dari produk sumber.

## Colors

| Token | Value | Penggunaan |
|---|---|---|
| Primary | `#3478F6` | Active indicator, slider, progress ring, selected date, chart series |
| Primary strong | `#245FCB` | Primary button dengan teks putih agar kontras lebih kuat |
| Secondary / success | `#36C75A` | Status aktif, event positif, indikator perangkat online |
| Tertiary / error | `#E25555` | Alert penting, pulse chart, status error |
| Warning | `#F0A34A` | Label notifikasi dan perhatian |
| Background | `#29272B` | Darkened room backdrop / fallback canvas |
| Background deep | `#1D1B1F` | Scrim dan area di belakang panel |
| Surface | `rgba(255,255,255,0.18)` | Glass card |
| Surface raised | `rgba(255,255,255,0.24)` | Card yang lebih menonjol |
| Text primary | `#FFFFFF` | Heading dan nilai utama |
| Text secondary | `#D1D0D5` | Body text dan label |
| Text muted | `#A7A5AC` | Timestamp dan helper text; jangan gunakan untuk teks penting berukuran kecil tanpa pengecekan kontras |
| Border | `rgba(255,255,255,0.16)` | Hairline border pada glass panel |

### Color usage rules
- Gunakan putih dan abu-abu dingin untuk sebagian besar teks.
- Biru adalah aksen interaksi utama, bukan warna latar seluruh kartu.
- Hijau, merah, dan amber harus memiliki arti fungsional yang konsisten.
- Transparansi glass harus diuji terhadap foto background yang terang maupun gelap. Tambahkan dark scrim di belakang app shell bila keterbacaan menurun.
- Untuk primary CTA gunakan `#245FCB` dengan teks putih. Biru referensi `#3478F6` tetap dipakai untuk ring, chart, slider, dan indikator grafis.

## Typography

Gunakan **Inter** atau system sans-serif yang sangat mirip. Heading dan body menggunakan satu family agar tampil bersih dan konsisten.

| Role | Size | Weight | Line height |
|---|---:|---:|---:|
| Display / angka temperatur | 32–40px | 600–700 | 1.1–1.2 |
| H1 | 28px | 700 | 1.2 |
| H2 | 20px | 600 | 1.25 |
| H3 / card title | 16px | 600 | 1.35 |
| Body | 14px | 400 | 1.5 |
| Secondary body | 13px | 400 | 1.45 |
| Label / caption | 11px | 500 | 1.3 |

Angka statistik seperti suhu, jumlah langkah, durasi tidur, dan BPM harus menggunakan tabular figures agar perubahan nilainya tidak menggeser layout. Hindari terlalu banyak font weight dalam satu card.

## Spacing & Layout

- Base system: **4px grid**, dengan ritme utama 8px.
- Spacing tokens: 4, 8, 12, 16, 24, 32, 48px.
- Desktop artboard utama: 1440 × 900px.
- Max app-shell width: sekitar 1240px; tinggi mengikuti viewport dengan batas aman.
- App shell: floating centered panel, dengan sidebar kiri, area konten utama, dan kolom ringkasan kanan.
- Desktop grid: sidebar 72px; main content sekitar 2fr; right rail sekitar 0.95fr. Jaga gap 16px.
- Card padding: 16–20px. Section gap: 20–24px.
- Isi utama harus tetap terlihat above the fold pada desktop 1440 × 900 tanpa membuat teks terlalu kecil.
- Background interior full-bleed, memakai blur 12–18px dan dark overlay sekitar 35–50% sesuai kebutuhan kontras.

## Shapes

Gunakan rounded geometry yang konsisten:
- App shell: 28px.
- Main cards: 20–22px.
- Secondary cards / controls: 12–16px.
- Buttons dan chips: full pill atau 9999px.
- Input: 12px.

Jangan mencampur card radius yang sangat tajam dengan card pillowy. Konsistensi lebih penting daripada dekorasi.

## Elevation & Depth

Glassmorphism harus terasa melalui kombinasi transparansi, blur, hairline border, dan layer depth — bukan sekadar card putih transparan.

- App shell: `backdrop-filter: blur(24px)`; background gelap translucent.
- Glass card: `backdrop-filter: blur(20px)`; `background: rgba(255,255,255,0.18)`.
- Raised card: opacity sekitar 0.24 dengan border putih sedikit lebih terlihat.
- Shadow: soft dan lebar, misalnya `0 12px 40px rgba(0,0,0,0.18)`.
- Hindari hard shadow dan bevel neumorphic.
- Pastikan panel masih terbaca saat backdrop image berubah.

## Iconography

Gunakan **Lucide** atau icon set outline yang konsisten. Ukuran umum 18–22px, stroke 1.75–2px. Ikon sidebar 22–24px. Gunakan filled icon hanya untuk state aktif jika diperlukan. Jangan mencampur emoji dengan ikon UI utama.

## Imagery

- Gunakan fotografi interior rumah modern yang hangat dan realistis sebagai background full-screen.
- Gunakan foto room preview yang sesuai kategori tab (Kamar Tidur, Ruang Tamu, Dapur, Kamar Mandi, Ruang Kerja).
- Foto harus memiliki crop yang rapi, radius konsisten, dan overlay yang membantu teks tetap terbaca.
- Jangan menggunakan ilustrasi kartun, 3D clay, atau stock photo yang terlalu ramai.
- Jika gambar tidak tersedia, gunakan fallback gradient gelap dengan tekstur lembut; jangan tampilkan broken image.

## Components

### 1. App shell and navigation
- Floating glass container dengan sidebar vertikal di sisi kiri.
- Item navigasi: Dashboard, Pengaturan, Kalender, Profil.
- Item aktif memakai pill / circular highlight dengan primary blue.
- Bagian bawah sidebar berisi theme toggle Terang/Gelap.
- Tooltip tersedia untuk icon-only navigation.

### 2. Room header and room preview
- Room tabs: Kamar Tidur, Ruang Tamu, Dapur, Kamar Mandi, Ruang Kerja.
- Tambahkan tombol `+` untuk menambah atau mengelola ruangan.
- Room preview menjadi visual anchor utama di bagian atas main column.
- Music player compact berada di atas bagian bawah gambar; berisi cover, judul lagu, artis, progress, dan play/pause.

### 3. Air conditioner card
- Tampilkan nama perangkat, nama ruangan, online/offline state, dan power toggle.
- Temperatur aktual menjadi angka paling dominan (contoh: 19°).
- Gunakan circular / semi-circular temperature gauge dengan slider yang dapat diakses.
- Tombol minus dan plus memiliki target sentuh minimal 44×44px.
- Sediakan mode dan timer / schedule sebagai secondary actions.

### 4. Smart TV card
- Tampilkan nama perangkat dan status online.
- Power toggle di kanan atas.
- Shortcut aplikasi streaming berbentuk app tiles; gunakan label yang terbaca dan jangan bergantung pada logo kecil saja.
- Tombol tambah aplikasi atau shortcut.

### 5. Notification list
- Heading `Notifikasi` dengan jumlah unread jika relevan.
- Tiap item berisi ikon/avatar aplikasi, judul singkat, deskripsi satu atau dua baris, dan waktu.
- Contoh konten: `Fitness Bar — Target aktivitas harian belum tercapai.` dan `Smart House — Sistem notifikasi perangkat telah diperbarui.`

### 6. Calendar card
- Header bulan dan tahun dengan navigasi previous/next.
- Grid hari Senin–Minggu dengan selected date blue.
- Event indicators menggunakan dot atau subtle colored circle; jangan menggunakan terlalu banyak warna sekaligus.
- Pada mobile, kalender dapat menjadi section penuh atau sheet.

### 7. Activity widgets
- Langkah: circular progress ring, contoh `8.653` langkah.
- Tidur: bar chart sederhana, contoh `8j`.
- Pulse: line chart, contoh `104 bpm`.
- Beri caption yang jelas dan label waktu. Data merupakan contoh tampilan, bukan diagnosis atau saran medis.

### 8. Settings and profile patterns
- Settings memakai grouped glass panels, label jelas, helper text, toggle, select, dan segmented control.
- Profile memakai avatar, informasi akun, preferensi, akses rumah, dan pengelolaan perangkat terpercaya.
- Gunakan destructive action terpisah dengan konfirmasi.

## Interaction & Motion

- Hover: perubahan surface opacity atau border, bukan scale berlebihan. Durasi 150–200ms, ease-out.
- Press: sedikit perubahan brightness/scale (maksimal 0.98) dengan feedback instan.
- Focus: ring 2px dengan warna primary, offset 2px; harus jelas di atas glass surface.
- Toggle: animasi 150–200ms.
- Navigasi halaman: transisi lembut 180–240ms.
- Chart dan progress ring boleh memiliki animasi masuk yang singkat; hindari animasi terus-menerus.
- Loading: skeleton translucent yang mengikuti bentuk card. Sediakan empty, offline, error, dan success states.

## Responsive Behavior

### Desktop (≥1280px)
- Tampilkan sidebar icon-only, main content, dan right rail dalam satu app shell.
- Pertahankan room image, AC/TV cards, notifications, calendar, dan activity widgets pada satu dashboard composition.

### Tablet (768–1279px)
- Sidebar dapat diciutkan menjadi icon rail.
- Right rail pindah ke bawah main content atau menjadi grid dua kolom.
- Room preview tetap menjadi card utama.

### Mobile (<768px)
- Ganti sidebar dengan bottom navigation (Dashboard, Kalender, Pengaturan, Profil).
- Susun konten satu kolom; kalender dan activity widgets menjadi section terpisah.
- Room tabs dapat horizontal-scroll.
- Semua kontrol sentuh minimal 44×44px.
- Background image tetap subtle; kurangi blur dan gunakan solid-enough scrim agar teks terbaca.
- Hindari mengecilkan desktop dashboard menjadi satu screenshot mini.

## Accessibility

- Target WCAG AA: minimal 4.5:1 untuk teks normal dan 3:1 untuk teks besar / komponen grafis penting.
- Gunakan teks putih atau secondary yang cukup terang di atas panel gelap. Periksa ulang kontras setelah backdrop image diterapkan.
- Primary CTA memakai `#245FCB` dengan teks putih; rasio kontras putih terhadap warna ini sekitar 5.9:1.
- Focus ring harus selalu terlihat.
- Gunakan semantic HTML dan label yang terhubung ke setiap input.
- Jangan menyampaikan status hanya melalui warna; sertakan teks atau ikon.
- Chart memiliki label atau ringkasan tekstual.
- Kontrol power, temperatur, kalender, dan theme toggle harus dapat dioperasikan dengan keyboard.

## Sample Content

- Nama aplikasi: AURA Smart Home.
- Pengguna: Angelina Putri.
- Ruangan aktif: Kamar Tidur.
- Perangkat: AC Kamar Tidur, Samsung Smart TV, Lampu Utama, Tirai Otomatis.
- Suhu: 19°C; target dapat diubah dari 16–28°C.
- Aktivitas: 8.653 langkah, tidur 8 jam, pulse 104 bpm.
- Notifikasi: `Target aktivitas harian belum tercapai.` dan `Semua perangkat rumah tersinkronisasi.`
- Gunakan format tanggal Indonesia dan format angka Indonesia pada UI.

## Rules to Never Break

1. Jangan mengganti visual utama menjadi dashboard admin putih dengan sidebar solid.
2. Jangan menghilangkan background interior blur dan floating glass app shell pada desktop dashboard.
3. Jangan memakai opacity glass terlalu rendah sampai teks kehilangan keterbacaan.
4. Jangan mencampur lebih dari satu gaya icon library.
5. Jangan memakai lebih dari satu aksen dominan dalam satu komponen.
6. Jangan mengandalkan warna saja untuk menunjukkan status perangkat atau aktivitas.
7. Jangan membuat semua card memiliki ukuran dan prioritas visual yang sama; pertahankan hirarki bento.
8. Jangan memakai lorem ipsum; gunakan konten Smart Home berbahasa Indonesia.
9. Jangan membuat kontrol dekoratif yang tidak berfungsi. Semua toggle, tombol, tab, dan navigasi harus memiliki interaksi yang masuk akal.
10. Jangan membuat tampilan mobile dengan mengecilkan layout desktop; susun ulang secara responsif.
11. Selalu gunakan spacing tokens, radius, dan typography dari dokumen ini sebagai shared design system.
12. Statistik langkah, tidur, dan pulse adalah ringkasan aktivitas pengguna, bukan diagnosis medis.
