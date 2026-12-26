# Deploy BengkelCaurz ke Railway (Free Plan + SQLite Persisten)

Presentasi & aplikasi ini bisa dijalankan gratis di **Railway Free** ($0/bulan, kredit $5/bulan, tanpa kartu kredit).
SQLite dipilih agar tidak perlu database berbayar; file database disimpan di **Volume persisten `/data`** supaya booking & work order tidak hilang saat service sleep/redeploy.

## 1. Siapkan Project
1. Login ke https://railway.com dengan akun GitHub yang memiliki repo `rehanifakram/BengkelCaurz`.
2. **New Project → Deploy from GitHub repo → pilih `rehanifakram/BengkelCaurz`**.
3. Railway otomatis mendeteksi `Dockerfile` + `railway.json`.

## 2. Tambah Volume (wajib, gratis 0,5 GB)
1. Di halaman project (**Architecture**) klik **Add → Volume**, lalu pilih service `BengkelCaurz`.
2. **Mount Path: `/data`** (Free plan maksimal 1 volume per project — pakai hanya untuk ini).
3. Volume ini menyimpan `/data/database.sqlite` beserta sesi/cache/queue database.

## 3. Set Environment Variables
Buka **Variables → Raw Editor** lalu isi:

```dotenv
APP_NAME=BengkelCaurz
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:PASTE_GENERATED_KEY_HERE
APP_URL=https://bengkelcaurz-production.up.railway.app

DB_CONNECTION=sqlite
DB_DATABASE=/data/database.sqlite

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stderr
PHP_CLI_SERVER_WORKERS=4
```

> `APP_KEY` **jangan di-commit** ke GitHub (repo ini public). Generate lokal dengan
> `php artisan key:generate` atau gunakan kunci yang sudah disiapkan di chat.

## 4. Generate Domain & Verifikasi
1. **Settings → Networking → Generate Domain** → salin link `https://....up.railway.app` dan masukkan ke `APP_URL` di atas, lalu **Redeploy** sekali.
2. Tunggu deploy selesai (build Docker + `migrate --force` + seed pertama kali).
3. Buka link, lalu cek:
   - `/login` → tampil halaman login BengkelCaurz
   - `/register` → tampil halaman register pelanggan
   - Login sebagai `pemilik@bengkelcaurz.test` / `password` → `/dashboard`, `/customers`, `/services`, `/suppliers`, `/users`, `/spareparts`, `/work-orders`, `/work-orders/1`, `/reports`
   - Logout, login sebagai `pelanggan@bengkelcaurz.test` / `password` → `/my-motorcycles`, `/my-bookings`
   - Refresh/redeploy ulang → data tetap ada (dibaca dari `/data/database.sqlite`)

## Catatan
- **Cold start:** Free plan sleep setelah 5–10 menit tanpa traffic; request pertama bangun container (beberapa detik) dan menjalankan `migrate --force` (idempoten), seed **hanya jika tabel `users` kosong**.
- **Backup data:** unduh `/data/database.sqlite` via `railway volume files` / `railway ssh`, atau ekspor laporan lewat `/reports/export-csv`.
- **Keamanan demo:** ketiga akun demo memakai password `password` sesuai permintaan; jangan dipakai untuk data produksi nyata.
- **Biaya:** kredit $5/bulan Railway Free jauh lebih dari cukup untuk demo ini; service serverless berhenti ditagih saat sleep.
