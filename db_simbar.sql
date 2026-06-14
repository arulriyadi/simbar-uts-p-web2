-- ============================================================
-- db_simbar.sql — MySQL schema untuk SIMBAR
-- Otomatis dijalankan saat container MySQL pertama kali start.
-- ============================================================

USE db_simbar;

-- Tabel users (autentikasi admin)
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Tabel barang (data inventaris)
CREATE TABLE IF NOT EXISTS barang (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(10)  UNIQUE NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    kategori    VARCHAR(50)  NOT NULL,
    stok        INT          NOT NULL DEFAULT 0,
    harga       DECIMAL(10,2) NOT NULL DEFAULT 0
);

-- Seed users: admin/admin123, staff/staff123 (password_hash bcrypt)
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$UrTFTlVJ6/rZKqiTUBN77uXlmlRHL1eP1uOsAhhiZpKlZM8ynXDJK'),
('staff', '$2y$10$XVs.6zQLq06gpbCtLAhwVeP4g29nikqDT013bigmwX3d31Virpgg.');

-- Seed data barang contoh
INSERT INTO barang (kode_barang, nama_barang, kategori, stok, harga) VALUES
('BRG001', 'Laptop Asus Vivobook',      'Elektronik', 12, 8500000.00),
('BRG002', 'Kaos Polos Cotton',         'Pakaian',    80, 75000.00),
('BRG003', 'Kopi Arabika 250gr',        'Makanan',    45, 65000.00),
('BRG004', 'Mouse Wireless Logitech',   'Elektronik', 30, 220000.00),
('BRG005', 'Jaket Hoodie Fleece',       'Pakaian',    25, 185000.00);
