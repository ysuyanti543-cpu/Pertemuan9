-- Database: penjualan_tas

CREATE DATABASE IF NOT EXISTS penjualan_tas;
USE penjualan_tas;

-- Tabel users (menggunakan data_pendaftar yang sudah ada)
-- Asumsikan tabel data_pendaftar sudah ada dengan kolom: id, username, password, nama_depan, nama_belakang, email, token

-- Tabel kategori tas
CREATE TABLE IF NOT EXISTS kategori_tas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel tas
CREATE TABLE IF NOT EXISTS tas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_tas VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    kategori_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_tas(id) ON DELETE SET NULL
);

-- Tabel penjualan
CREATE TABLE IF NOT EXISTS penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tas_id INT NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    tanggal_penjualan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES data_pendaftar(id) ON DELETE CASCADE,
    FOREIGN KEY (tas_id) REFERENCES tas(id) ON DELETE CASCADE
);

-- Insert data contoh
INSERT INTO kategori_tas (nama_kategori, deskripsi) VALUES
('Tas Sekolah', 'Tas untuk keperluan sekolah'),
('Tas Kerja', 'Tas untuk profesional'),
('Tas Olahraga', 'Tas untuk aktivitas olahraga'),
('Tas Travel', 'Tas untuk perjalanan');

INSERT INTO tas (nama_tas, deskripsi, harga, stok, kategori_id) VALUES
('Tas Sekolah Hitam', 'Tas sekolah berkualitas tinggi', 150000, 50, 1),
('Tas Kerja Kulit', 'Tas kerja elegan', 300000, 20, 2),
('Tas Olahraga Nike', 'Tas olahraga ringan', 200000, 30, 3),
('Tas Travel Besar', 'Tas travel kapasitas besar', 400000, 15, 4);
