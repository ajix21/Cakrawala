# SIGMAP — Sistem Informasi Gerakan Massa dan Aksi Publik

Aplikasi web untuk monitoring dan manajemen data aksi massa di wilayah Jawa Tengah. Dibangun dengan Laravel 12, dilengkapi peta interaktif berbasis Leaflet.js dan panel admin dengan grafik statistik.

## Fitur

- **Peta Interaktif** — visualisasi aksi massa per wilayah dengan marker dan radius zona
- **Panel Admin** — CRUD data aksi, leader, wilayah dengan filter dan sorting
- **Grafik Statistik** — tren bulanan, distribusi kategori, top wilayah (Chart.js)
- **Sistem Alert** — peringatan dini wilayah dengan aktivitas tinggi
- **Dokumentasi Sosmed** — simpan akun, link postingan, gambar, dan caption
- **Multi User** — role admin dan user dengan akses berbeda
- **Manajemen User** — admin dapat tambah, edit, hapus akun pengguna

## Teknologi

- **Backend:** PHP 8.2, Laravel 12, Laravel Breeze
- **Database:** MySQL / MariaDB
- **Frontend:** Blade, Leaflet.js, Chart.js 4.4, Vanilla JS
- **Auth:** Session-based dengan middleware role

## Kebutuhan Sistem

- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `mysqli`, `curl`)
- MySQL / MariaDB
- Composer
- Node.js & NPM (untuk build assets)

## Instalasi

### 1. Clone repository

```bash
git clone https://github.com/ajix21/Cakrawala.git
cd Cakrawala
```

### 2. Install dependensi PHP

```bash
composer install
```

### 3. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sigmap_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat database

Buat database `sigmap_laravel` di MySQL:

```sql
CREATE DATABASE sigmap_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan migrasi dan seeder

```bash
php artisan migrate --force
php artisan db:seed --force
```

Seeder akan membuat:
- 36 data wilayah Kabupaten/Kota se-Jawa Tengah
- Akun admin default
- Akun viewer default

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka browser di `http://localhost:8000`

## Akun Default

| Role  | Email             | Password     |
|-------|-------------------|--------------|
| Admin | admin@sigmap.id   | sigmap2024   |
| User  | viewer@sigmap.id  | viewer2024   |

> **Penting:** Ganti password default setelah login pertama melalui menu Users di panel admin.

## Struktur Akses

| URL        | Akses  | Keterangan                          |
|------------|--------|-------------------------------------|
| `/`        | Auth   | Halaman peta interaktif             |
| `/admin`   | Admin  | Panel manajemen data                |
| `/login`   | Publik | Halaman login                       |

### API Endpoints

| Method | Endpoint              | Akses | Keterangan                  |
|--------|-----------------------|-------|-----------------------------|
| GET    | `/api/aksi`           | Auth  | Daftar aksi (filter/paging) |
| POST   | `/api/aksi`           | Admin | Tambah aksi                 |
| PUT    | `/api/aksi/{id}`      | Admin | Update aksi                 |
| DELETE | `/api/aksi/{id}`      | Admin | Hapus aksi                  |
| POST   | `/api/aksi/bulk`      | Admin | Import bulk CSV/Excel       |
| GET    | `/api/wilayah`        | Auth  | Daftar wilayah              |
| GET    | `/api/leader`         | Auth  | Daftar leader               |
| GET    | `/api/leader/profile/{id}` | Auth | Profil & statistik leader |
| GET    | `/api/alert`          | Auth  | Peringatan dini wilayah     |
| GET    | `/api/stats`          | Auth  | Data grafik statistik       |
| GET    | `/api/sosmed`         | Auth  | Scrape OG tag URL sosmed    |
| GET    | `/api/users`          | Admin | Daftar user                 |
| POST   | `/api/users`          | Admin | Tambah user                 |
| PUT    | `/api/users/{id}`     | Admin | Update user                 |
| DELETE | `/api/users/{id}`     | Admin | Hapus user                  |

## Migrasi dari Versi Lama

Jika memiliki data di database `sigmap` (versi PHP lama), ekspor tabel `aksi`, `wilayah`, dan `leader` lalu import ke `sigmap_laravel` dengan penyesuaian nama kolom sesuai skema baru di `database/migrations/`.

## Lisensi

Untuk keperluan internal. Tidak untuk distribusi publik.
