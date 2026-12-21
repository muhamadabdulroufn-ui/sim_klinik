---
trigger: glob
globs: "*.blade.php, resources/views/**/*.blade.php, resources/css/*.css, resources/js/**"
description: "Panduan development Tailwind CSS v4: utility class, responsive layout, dark mode, spacing, tipografi, dan migrasi dari v3 ke v4. Berlaku saat menulis atau memperbaiki class Tailwind di template HTML/Blade/JSX/Vue."
---

# Tailwind CSS v4 Development

## Penggunaan Dasar

- Gunakan class Tailwind CSS untuk styling HTML. Periksa dan ikuti konvensi Tailwind yang sudah ada di proyek.
- Tawarkan ekstraksi pola yang berulang ke komponen sesuai konvensi proyek (Blade, JSX, Vue).
- Perhatikan penempatan class, urutan, prioritas, dan default. Hapus class redundan, tambahkan class ke parent/child secara hati-hati untuk mengurangi repetisi.

## Spesifik Tailwind CSS v4

- **Selalu** gunakan Tailwind CSS v4 dan hindari utility yang deprecated.
- `corePlugins` **tidak didukung** di Tailwind v4.

### Konfigurasi CSS-First

Di v4, konfigurasi menggunakan directive `@theme` — tanpa file `tailwind.config.js` terpisah:

```css
@theme {
  --color-brand: oklch(0.72 0.11 178);
}
```

### Sintaks Import

Di v4, import Tailwind dengan statement CSS `@import` biasa:

```css
/* v4 — BENAR */
@import "tailwindcss";

/* v3 — JANGAN GUNAKAN */
/* @tailwind base; */
/* @tailwind components; */
/* @tailwind utilities; */
```

### Utility yang Diganti

| Deprecated (v3) | Pengganti (v4) |
|---|---|
| `bg-opacity-*` | `bg-{color}/*` (contoh: `bg-blue-500/50`) |
| `text-opacity-*` | `text-{color}/*` (contoh: `text-white/75`) |
| `border-opacity-*` | `border-{color}/*` |
| `divide-opacity-*` | `divide-{color}/*` |
| `ring-opacity-*` | `ring-{color}/*` |
| `placeholder-opacity-*` | `placeholder-{color}/*` |
| `flex-shrink-*` | `shrink-*` |
| `flex-grow-*` | `grow-*` |
| `overflow-ellipsis` | `text-ellipsis` |
| `decoration-slice` | `box-decoration-slice` |
| `decoration-clone` | `box-decoration-clone` |

## Spacing

Gunakan utility `gap` untuk jarak antar sibling, bukan margin:

```html
<div class="flex gap-8">
    <div>Item 1</div>
    <div>Item 2</div>
</div>
```

## Dark Mode

Jika halaman dan komponen yang ada mendukung dark mode, halaman/komponen baru **wajib** mendukungnya dengan cara yang sama, biasanya menggunakan variant `dark:`:

```html
<div class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
    Konten menyesuaikan skema warna
</div>
```

## Kesalahan Umum yang Harus Dihindari

1. ❌ Menggunakan utility v3 yang deprecated (`bg-opacity-*`, `flex-shrink-*`, dll.)
2. ❌ Menggunakan directive `@tailwind` daripada `@import "tailwindcss"`
3. ❌ Menggunakan `tailwind.config.js` daripada directive CSS `@theme`
4. ❌ Menggunakan margin untuk spacing antar sibling daripada `gap`
5. ❌ Lupa menambahkan variant dark mode saat proyek menggunakan dark mode

