<div align="center">

# BengkelCaurz

**Sistem Informasi Manajemen Bengkel Motor Berbasis Web**

Aplikasi pencatatan pelanggan, booking servis, pengerjaan work order, stok sparepart, dan laporan keuangan bengkel.
Dibangun dengan **Laravel** dan **MySQL** untuk Tugas Besar Praktikum Pemrograman Aplikasi Web (PAW).

[![Live Demo](https://img.shields.io/badge/Live%20Demo-bengkelcaurz--production.up.railway.app-2ea44f?style=flat-square&logo=railway&logoColor=white)](https://bengkelcaurz-production.up.railway.app)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)

</div>

---

## Tentang Proyek

BengkelCaurz membantu bengkel motor mengelola operasional harian dalam satu aplikasi: dari pelanggan mendaftar dan booking servis sendiri, mekanik/staf mencatat pengerjaan, hingga pemilik memantau pendapatan lewat dashboard dan laporan yang bisa diekspor.

Aplikasi memiliki **tiga peran pengguna** dengan hak akses berbeda: **Pemilik**, **Staf**, dan **Pelanggan**.

### Tampilan Aplikasi

| Dashboard | Pengerjaan & Booking |
| :---: | :---: |
| ![Dashboard](docs/screenshots/dashboard.png) | ![Pengerjaan & Booking](docs/screenshots/work-orders.png) |

| Laporan & Export |
| :---: |
| ![Laporan](docs/screenshots/reports.png) |

## Fitur Utama

### Pemilik
- Dashboard ringkasan pengerjaan dan pendapatan
- Kelola data pelanggan beserta motornya
- Kelola layanan & harga jasa
- Kelola sparepart, stok, dan catat pembelian
- Kelola supplier / rekanan
- Kelola pengguna (staf & pelanggan)
- Kelola work order: ubah status, biaya bubut, tambah/hapus jasa dan sparepart
- Laporan pendapatan dengan filter, export CSV, dan cetak

### Staf
- Dashboard ringkasan pengerjaan
- Tambah dan kelola data pelanggan & motor
- Buat dan kelola work order
- Catat pembelian sparepart

### Pelanggan
- Registrasi akun dan login
- Kelola daftar motor pribadi
- Buat booking servis
- Lihat detail dan batalkan booking

## Teknologi

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL (utf8mb4)
- **Frontend:** Blade, Tailwind CSS 4, Vite, Lucide Icons
- **Deployment:** Railway (Docker)
- **Autentikasi:** Session-based dengan role middleware (`pemilik`, `staf`, `pelanggan`)

## Akun Demo

| Peran | Email | Password |
| --- | --- | --- |
| Pemilik | `pemilik@bengkelcaurz.test` | `password` |
| Staf | `staf@bengkelcaurz.test` | `password` |
| Pelanggan | `pelanggan@bengkelcaurz.test` | `password` |

> Akun demo hanya untuk keperluan pengujian dan presentasi.

## Instalasi Lokal

**Prasyarat:** PHP 8.3+, Composer, Node.js 20+, MySQL

```bash
# 1. Clone repositori
git clone https://github.com/rehanifakram/BengkelCaurz.git
cd BengkelCaurz

# 2. Install dependensi
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan koneksi database di .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=bengkelcaurz
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Buat database lalu jalankan migrasi dan seeder
php artisan migrate --seed

# 6. Build aset frontend
npm run build

# 7. Jalankan aplikasi
php artisan serve
```

Buka `http://localhost:8000` lalu login menggunakan salah satu akun demo di atas.

## Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/     # Auth, Dashboard, Customer, WorkOrder, Sparepart, Service, Supplier, Report, User, CustomerPortal
│   └── Middleware/      # RoleMiddleware
├── Models/              # Customer, Motorcycle, Service, Sparepart, WorkOrder, User, dll.
database/
├── migrations/          # Skema tabel aplikasi
└── seeders/             # DatabaseSeeder (akun demo & data contoh)
resources/views/
├── auth/                # Login & register
├── customer-portal/     # Halaman pelanggan
├── work-orders/         # Daftar, buat, dan detail work order
├── reports/             # Laporan & cetak
└── layouts/             # Layout utama
routes/web.php           # Semua route aplikasi
```

## Skema Database

Tabel utama aplikasi: `users`, `customers`, `motorcycles`, `services`, `spareparts`, `suppliers`, `work_orders`, `work_order_services`, `work_order_spareparts`, `sparepart_purchases`.

## Deployment

Aplikasi produksi berjalan di Railway: **https://bengkelcaurz-production.up.railway.app**

Lihat [DEPLOY_RAILWAY.md](DEPLOY_RAILWAY.md) untuk panduan deployment.

## Lisensi

Dirilis di bawah [MIT License](https://opensource.org/licenses/MIT).
