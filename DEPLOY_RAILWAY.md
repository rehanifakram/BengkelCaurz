# Deploy BengkelCaurz ke Railway (MySQL)

Aplikasi produksi berjalan di Railway dengan **MySQL** sebagai database dan Docker (`Dockerfile` + `railway.json`) sebagai builder.

## 1. Siapkan Project

1. Login ke [railway.com](https://railway.com) dengan akun GitHub yang memiliki repo `rehanifakram/BengkelCaurz`.
2. **New Project → Deploy from GitHub repo → pilih `rehanifakram/BengkelCaurz`**.
3. Railway otomatis mendeteksi `Dockerfile` + `railway.json`.
4. Di project yang sama, tambahkan **New → Database → MySQL**.

## 2. Environment Variables

Buka service aplikasi → **Variables → Raw Editor**, lalu isi:

```dotenv
APP_NAME=BengkelCaurz
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:PASTE_GENERATED_KEY_HERE
APP_URL=https://bengkelcaurz-production.up.railway.app

DB_CONNECTION=mysql
DB_HOST=mysql.railway.internal
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=ISI_PASSWORD_MYSQL_RAILWAY

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stderr
PHP_CLI_SERVER_WORKERS=4
```

> `APP_KEY` dan `DB_PASSWORD` **jangan di-commit** ke GitHub (repo ini public).
> Generate `APP_KEY` lokal dengan `php artisan key:generate`.
> Nilai `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` diambil dari service MySQL Railway (tab Variables).

## 3. Generate Domain & Verifikasi

1. Service aplikasi → **Settings → Networking → Generate Domain** → salin URL `https://....up.railway.app` ke `APP_URL`, lalu **Redeploy**.
2. Tunggu deploy selesai. `railway/start.sh` akan menunggu MySQL siap, menjalankan `php artisan migrate --force`, dan seed data demo hanya jika tabel `users` masih kosong.
3. Buka link, lalu cek:
   - `/login` → tampil halaman login BengkelCaurz
   - `/register` → tampil halaman register pelanggan
   - Login sebagai `pemilik@bengkelcaurz.test` / `password` → `/dashboard`, `/customers`, `/services`, `/suppliers`, `/users`, `/spareparts`, `/work-orders`, `/reports`
   - Logout, login sebagai `pelanggan@bengkelcaurz.test` / `password` → `/my-motorcycles`, `/my-bookings`
   - Redeploy ulang → data tetap tersimpan di MySQL.

## Catatan

- **Cold start:** request pertama setelah service sleep bisa lebih lambat karena container perlu bangun kembali.
- **Akses database dari luar Railway:** aktifkan **TCP Proxy** pada service MySQL, lalu gunakan host/port publik tersebut untuk tools seperti phpMyAdmin, DBeaver, atau TablePlus. Kredensial tetap memakai user/password MySQL Railway.
- **Backup data:** lakukan dari service MySQL Railway (tab Data/Backups) atau ekspor laporan lewat `/reports/export-csv`.
- **Keamanan demo:** ketiga akun demo memakai password `password` sesuai kebutuhan presentasi; jangan dipakai untuk data produksi nyata.
