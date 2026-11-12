---
trigger: model_decision
description: "Panduan deploy dan manajemen aplikasi Laravel di Laravel Cloud menggunakan CLI `cloud`. Gunakan saat deploy aplikasi, membuat/mengelola environment, database, cache, object storage, queue, domain, secret, compute, scheduled task, atau infrastruktur Laravel Cloud; serta memeriksa billing dan usage."
---

# Deploying with Laravel Cloud

Gunakan [dokumentasi Laravel Cloud](https://cloud.laravel.com/docs/llms.txt) untuk perilaku fitur terkini. Gunakan Cloud CLI untuk operasi Cloud. Install di proyek dan jalankan sebagai `./vendor/bin/cloud`; gunakan `cloud` global hanya sebagai fallback.

## Application Setup

- Laravel Cloud deploy dari GitHub, GitLab, atau Bitbucket. Memerlukan PHP 8.2+, Laravel 9+, Git provider terhubung, dan region deployment.
- Gunakan environment terpisah: production, staging, dan preview. Setiap environment memiliki compute, resource, dan setting deployment sendiri.
- Simpan compute dan resource yang terpasang di region yang sama.
- Cloud membangun Docker image, menjalankan build dan deploy command, lalu mengalihkan traffic ke deployment sukses tanpa downtime.

## Build dan Deploy

- Build command tipikal: `composer install --no-dev && npm run build`.
- Jalankan optimasi dan cache saat build, bukan saat deploy. Deploy command tipikal: `php artisan migrate --force`.
- Timeout 15 menit untuk build dan deploy command.
- **JANGAN** tambahkan `php artisan queue:restart`, `php artisan horizon:terminate`, `php artisan optimize:clear`, atau `php artisan storage:link` ke deploy command. Cloud mengelola worker restart dan manajemen proses.
- Setelah mengubah environment settings, resource, atau secret, redeploy agar perubahan berlaku.

## Konfigurasi dan Resource

- Database, cache, dan object storage yang terpasang otomatis inject connection variable.
- Gunakan Secrets Manager untuk encrypted values tingkat organisasi yang dibagikan antar environment. Redeploy setelah create, update, link, unlink, atau delete secret.
- Filesystem environment bersifat ephemeral dan tidak dibagikan antar replica.
- Gunakan database atau Laravel Valkey untuk persistent cache/session, dan Cloud Object Storage untuk persistent files.

### Object Storage

- Cloud Object Storage berbasis Cloudflare R2. Visibility diterapkan pada level bucket.
- File privat: `Storage::disk()->put(...)` (disk default, tanpa nama disk).
- File publik: `Storage::disk('public')->put(...)` (bucket terpisah bernama `public`).
- Aplikasi dengan file privat dan publik memerlukan dua bucket: privat (default) dan publik (named `public`).
- **JANGAN** set per-file `visibility: 'public'`. R2 tidak mendukung per-object ACL.
- Install S3 adapter: `composer require league/flysystem-aws-s3-v3 "^3.0" --with-all-dependencies`.

## Queue dan Scheduling

- Managed queue adalah opsi yang direkomendasikan. Mereka provisioning dedicated worker dan autoscale.
- Aktifkan scheduler pada App atau Worker cluster untuk menjalankan `php artisan schedule:run` setiap menit.
- Gunakan `onOneServer` untuk task yang harus jalan sekali saat multiple replica.
- Hanya Flex compute yang bisa scale-to-zero.

## Cloud CLI

### Setup

```shell
composer require --dev laravel/cloud-cli
./vendor/bin/cloud auth -n
```

### Flag CLI

- **Selalu** tambahkan `-n` ke setiap command agar CLI tidak menggantung.
- **Jangan** gunakan `-q` atau `--silent`.

| Operasi | Flag |
|---|---|
| Read (`:list`, `:get`) | `--json -n` |
| Create (`:create`) | `--json -n` |
| Update (`:update`) | `--json -n --force` |
| Delete (`:delete`) | `-n --force` (tanpa `--json`) |
| Environment variables | `-n --force` |
| Deploy / ship | `-n` dengan semua opsi eksplisit |

### Deployment Workflow

- Deploy pertama: inspeksi `cloud ship -h`, lalu `cloud ship -n` dengan semua nilai.
- Deploy existing: `cloud deploy {app} {env} -n --open` → `cloud deploy:monitor -n`.
- Environment variables: `cloud environment:variables -n --force`.
- Secrets: `echo "$VALUE" | cloud secret:create --name=NAME --json -n` → `cloud environment-secret:attach`.

### Aturan CLI

- Selalu gunakan kombinasi flag yang didokumentasikan.
- Deploy → monitor, jangan pernah skip monitoring.
- Perintah destruktif: selalu konfirmasi dengan user terlebih dahulu.
- Error: diagnosa, perbaiki sekali, tanya user jika gagal lagi.
- Selalu jalankan `cloud deploy:monitor -n` setelah setiap deploy.

### Billing & Usage

```shell
cloud usage --json -n
cloud usage --period=previous --json -n
cloud usage --environment=<id> --detailed --json -n
```

Semua amount dalam cents. Key dalam camelCase.

