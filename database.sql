-- =========================================================
-- Database: inventaris_telkomsel
-- Sistem Manajemen Inventaris Berbasis Web - Laravel 11
-- =========================================================

CREATE DATABASE IF NOT EXISTS inventaris_telkomsel;
USE inventaris_telkomsel;

-- ---------------------------------------------------------
-- Tabel: roles
-- ---------------------------------------------------------
CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    label VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

INSERT INTO roles (name, label, created_at, updated_at) VALUES
('admin', 'Administrator', NOW(), NOW()),
('staff', 'Staff Gudang', NOW(), NOW()),
('manager', 'Manager', NOW(), NOW());

-- ---------------------------------------------------------
-- Tabel: users
-- Password default untuk semua akun testing: password123
-- (hash bcrypt, di-generate ulang otomatis oleh Laravel saat seeding)
-- ---------------------------------------------------------
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

INSERT INTO users (role_id, name, email, email_verified_at, password, created_at, updated_at) VALUES
(1, 'Admin Inventaris', 'admin@telkomsel.test', NOW(), '$2y$12$examplebcrypthashplaceholderxxxxxxxxxxxxxxxxxxxxxxxxxxx', NOW(), NOW()),
(2, 'Staff Gudang', 'staff@telkomsel.test', NOW(), '$2y$12$examplebcrypthashplaceholderxxxxxxxxxxxxxxxxxxxxxxxxxxx', NOW(), NOW()),
(3, 'Manager Operasional', 'manager@telkomsel.test', NOW(), '$2y$12$examplebcrypthashplaceholderxxxxxxxxxxxxxxxxxxxxxxxxxxx', NOW(), NOW());

-- CATATAN: Jalankan `php artisan db:seed` agar password ter-hash dengan benar,
-- karena hash di atas hanya placeholder. File .sql ini menggambarkan struktur data.

-- ---------------------------------------------------------
-- Tabel: categories
-- ---------------------------------------------------------
CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    slug VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

INSERT INTO categories (name, slug, created_at, updated_at) VALUES
('Elektronik', 'elektronik', NOW(), NOW()),
('Furniture', 'furniture', NOW(), NOW()),
('Alat Tulis Kantor', 'alat-tulis-kantor', NOW(), NOW()),
('Perangkat Jaringan', 'perangkat-jaringan', NOW(), NOW()),
('Kendaraan Operasional', 'kendaraan-operasional', NOW(), NOW());

-- ---------------------------------------------------------
-- Tabel: products (Master Data Barang)
-- ---------------------------------------------------------
CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    location VARCHAR(255) NULL,
    `condition` ENUM('baik','rusak_ringan','rusak_berat') NOT NULL DEFAULT 'baik',
    image VARCHAR(255) NULL,
    description TEXT NULL,
    minimum_stock INT NOT NULL DEFAULT 5,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO products (code, name, category_id, stock, location, `condition`, minimum_stock, created_at, updated_at) VALUES
('BRG-0001', 'Laptop Dell Latitude 5420', 1, 12, 'Gudang A - Rak 1', 'baik', 3, NOW(), NOW()),
('BRG-0002', 'Proyektor Epson EB-X06', 1, 4, 'Gudang A - Rak 2', 'baik', 2, NOW(), NOW()),
('BRG-0003', 'Kursi Kantor Ergonomis', 2, 25, 'Gudang B - Rak 1', 'baik', 5, NOW(), NOW()),
('BRG-0004', 'Meja Rapat Lipat', 2, 8, 'Gudang B - Rak 2', 'rusak_ringan', 2, NOW(), NOW()),
('BRG-0005', 'Router Mikrotik RB1100', 4, 3, 'Ruang Server', 'baik', 2, NOW(), NOW()),
('BRG-0006', 'Switch Cisco 24 Port', 4, 6, 'Ruang Server', 'baik', 2, NOW(), NOW()),
('BRG-0007', 'Printer Epson L3210', 1, 5, 'Gudang A - Rak 3', 'baik', 2, NOW(), NOW()),
('BRG-0008', 'Stapler Besar', 3, 40, 'Gudang C - Rak 1', 'baik', 10, NOW(), NOW());

-- ---------------------------------------------------------
-- Tabel: borrowings (Peminjaman Barang)
-- ---------------------------------------------------------
CREATE TABLE borrowings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    borrower_name VARCHAR(255) NOT NULL,
    handled_by BIGINT UNSIGNED NULL,
    borrow_date DATE NOT NULL,
    return_date DATE NULL,
    actual_return_date DATE NULL,
    status ENUM('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------
-- Tabel: borrowing_details
-- ---------------------------------------------------------
CREATE TABLE borrowing_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    borrowing_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (borrowing_id) REFERENCES borrowings(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
