# Sistem Manajemen Inventaris Berbasis Web — PT Telkomsel

Aplikasi prototype manajemen inventaris kantor dibangun menggunakan **Laravel 11**, **MySQL**, dan **Tailwind CSS**, dibuat untuk memenuhi Challenge Seleksi Magang Sistem Informasi.

---

## ✨ Fitur

- **Authentication**: Login, Register, Logout, Forgot Password (reset via email)
- **Role Management** (3 role): Admin (Full Access), Staff (kelola inventaris), Manager (lihat laporan)
- **Master Data Barang**: Tambah/Edit/Hapus/Detail, Pencarian, Pagination, Upload Foto
- **Peminjaman Barang**: Catat peminjaman (multi-barang), Pengembalian (stok otomatis kembali), Riwayat, Status
- **Dashboard**: Total barang, barang dipinjam, barang tersedia, grafik peminjaman per bulan (Chart.js), notifikasi stok menipis
- **REST API** (Laravel Sanctum): endpoint produk, peminjaman, ringkasan dashboard
- **Manajemen User** (khusus Admin): ubah role, tambah/hapus user

## 🧱 Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 11, PHP 8.2+ |
| Database | MySQL / PostgreSQL |
| Frontend | Blade + Tailwind CSS (CDN) + Chart.js |
| Auth | Laravel Session Auth + Sanctum (untuk API) |
| Versioning | Git / GitHub |

## 🗄️ Struktur Database

```
roles              (id, name, label)
users              (id, role_id, name, email, password, ...)
categories         (id, name, slug)
products           (id, code, name, category_id, stock, location, condition, image, minimum_stock)
borrowings         (id, borrower_name, handled_by, borrow_date, return_date, actual_return_date, status, notes)
borrowing_details  (id, borrowing_id, product_id, quantity)
```

Relasi utama:
- `products.category_id` → `categories.id`
- `borrowings.handled_by` → `users.id`
- `borrowing_details.borrowing_id` → `borrowings.id`
- `borrowing_details.product_id` → `products.id`

Saat peminjaman dibuat, stok produk otomatis berkurang (`decrement`). Saat barang dikembalikan, stok otomatis bertambah kembali (`increment`) — dibungkus dalam **DB transaction** dan **row locking** (`lockForUpdate`) untuk mencegah race condition stok.

---

## 🚀 Cara Instalasi

> **Catatan penting:** Karena keterbatasan akses jaringan pada lingkungan pembuatan file ini, dependency Composer (`vendor/`) **belum ter-install**. Ikuti langkah berikut untuk menjalankan project di komputer Anda (dengan akses internet normal).

### 1. Siapkan skeleton Laravel 11 dan salin file project ini

```bash
composer create-project laravel/laravel:^11.0 inventaris-telkomsel
cd inventaris-telkomsel
```

Salin (timpa/overwrite) folder & file berikut dari hasil unduhan ini ke dalam folder project Laravel yang baru dibuat:

```
app/
bootstrap/app.php
bootstrap/providers.php
database/migrations/
database/seeders/
resources/views/
routes/web.php
routes/api.php
routes/console.php
.env.example
```

### 2. Install dependency tambahan (opsional/bonus)

```bash
composer require laravel/sanctum barryvdh/laravel-dompdf maatwebsite/excel
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`, sesuaikan kredensial database:

```
DB_CONNECTION=mysql
DB_DATABASE=inventaris_telkomsel
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat database & jalankan migrasi + seeder

```bash
mysql -u root -p -e "CREATE DATABASE inventaris_telkomsel"
php artisan migrate --seed
php artisan storage:link
```

Seeder akan otomatis membuat:
- 3 role (admin, staff, manager)
- 3 akun testing (lihat di bawah)
- 5 kategori & 8 contoh barang

### 5. Jalankan server

```bash
php artisan serve
```

Buka `http://localhost:8000` di browser.

---

## 🔑 Akun Login Testing

| Role | Email | Password |
|---|---|---|
| Admin | admin@telkomsel.test | password123 |
| Staff | staff@telkomsel.test | password123 |
| Manager | manager@telkomsel.test | password123 |

## 🔗 Dokumentasi REST API (ringkas)

Base URL: `/api` — Autentikasi via Laravel Sanctum (Bearer Token).

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/dashboard/summary` | Ringkasan statistik dashboard |
| GET | `/api/products` | Daftar barang (mendukung `?q=` & `?category_id=`) |
| POST | `/api/products` | Tambah barang baru |
| GET | `/api/products/{id}` | Detail barang |
| PUT | `/api/products/{id}` | Update barang |
| DELETE | `/api/products/{id}` | Hapus barang |
| GET | `/api/borrowings` | Daftar peminjaman (`?status=`) |
| GET | `/api/borrowings/{id}` | Detail peminjaman |

## 📁 File yang Disertakan

- `database.sql` — struktur tabel + data awal (referensi skema; jalankan `migrate --seed` untuk hasil paling akurat karena password perlu di-hash oleh Laravel)
- Source code lengkap Laravel (app, routes, views, migrations, seeders)

## 🏗️ Ringkasan Arsitektur (untuk sesi presentasi)

1. **MVC + Route Middleware**: Setiap role dibatasi lewat middleware `role:admin,staff,manager` yang didaftarkan di `bootstrap/app.php` dan diimplementasikan di `RoleMiddleware`.
2. **Alur Peminjaman**: `BorrowingController@store` membuat 1 record `borrowings` + N record `borrowing_details` dalam satu DB transaction, sekaligus mengurangi stok produk terkait secara atomik.
3. **Alur Pengembalian**: `BorrowingController@returnItem` mengembalikan stok dan mengubah status menjadi `dikembalikan`.
4. **Dashboard**: Query agregasi (`SUM`, `COUNT`, `GROUP BY DATE_FORMAT`) untuk grafik peminjaman 6 bulan terakhir, divisualisasikan dengan Chart.js.
5. **REST API**: Dipisah dari web routes (`routes/api.php`), diamankan dengan Sanctum, mengembalikan JSON terstruktur (`success`, `message`, `data`) agar mudah dikonsumsi aplikasi mobile/eksternal di masa depan.

---

## 📝 Pengembangan Selanjutnya (Bonus Features)

Struktur project ini sudah siap untuk ditambahkan:
- Export PDF (barryvdh/laravel-dompdf) & Export Excel (maatwebsite/excel)
- Dark mode (tinggal toggle class Tailwind `dark:`)
- Notifikasi stok menipis (bisa via Laravel Notification + Queue)
- Docker (`Dockerfile` + `docker-compose.yml` untuk PHP-FPM, Nginx, MySQL)
- Deployment ke VPS/hosting (railway.app, Hostinger, atau VPS Ubuntu + Nginx + Supervisor)
