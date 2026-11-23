-- Database praktikum: latihan1
CREATE DATABASE IF NOT EXISTS latihan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang  INT AUTO_INCREMENT PRIMARY KEY,
    kategori   VARCHAR(30)  NOT NULL,
    nama       VARCHAR(100) NOT NULL,
    harga_beli DECIMAL(12,0) NOT NULL DEFAULT 0,
    harga_jual DECIMAL(12,0) NOT NULL DEFAULT 0,
    stok       INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO data_barang (kategori, nama, harga_beli, harga_jual, stok) VALUES
('Elektronik', 'Mouse Wireless', 85000, 120000, 25),
('Elektronik', 'Keyboard Mekanik', 250000, 350000, 12),
('Alat Tulis', 'Pulpen Gel Hitam', 3000, 5000, 200),
('Aksesoris', 'Tas Laptop 14 inci', 120000, 175000, 8);
