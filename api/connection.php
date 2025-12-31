<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'penjualan_tas';
$username = 'root';
$password = 'SecurePass123!';

try {
    // Coba koneksi ke database yang sudah ada
    $database_connection = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    // Jika database belum ada, buat database dan tabel secara otomatis
    if (strpos($e->getMessage(), 'Unknown database') !== false || strpos($e->getMessage(), 'doesn\'t exist') !== false) {
        try {
            // Koneksi tanpa database
            $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Buat database
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            echo "Database '$dbname' dibuat secara otomatis.\n";

            // Pilih database
            $pdo->exec("USE `$dbname`");

            // Buat tabel
            $tables = [
                "CREATE TABLE IF NOT EXISTS data_pendaftar (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nama_depan VARCHAR(50) NOT NULL,
                    nama_belakang VARCHAR(50),
                    email VARCHAR(100) UNIQUE NOT NULL,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    token VARCHAR(255),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )",

                "CREATE TABLE IF NOT EXISTS kategori_tas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nama_kategori VARCHAR(100) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )",

                "CREATE TABLE IF NOT EXISTS tas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nama_tas VARCHAR(100) NOT NULL,
                    deskripsi TEXT,
                    harga DECIMAL(10,2) NOT NULL,
                    stok INT NOT NULL DEFAULT 0,
                    gambar VARCHAR(255),
                    kategori_id INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (kategori_id) REFERENCES kategori_tas(id) ON DELETE SET NULL
                )",

                "CREATE TABLE IF NOT EXISTS penjualan (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    tas_id INT NOT NULL,
                    user_id INT NOT NULL,
                    jumlah INT NOT NULL,
                    total_harga DECIMAL(10,2) NOT NULL,
                    tanggal_penjualan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (tas_id) REFERENCES tas(id) ON DELETE CASCADE,
                    FOREIGN KEY (user_id) REFERENCES data_pendaftar(id) ON DELETE CASCADE
                )"
            ];

            foreach ($tables as $table) {
                $pdo->exec($table);
            }
            echo "Tabel-tabel database dibuat secara otomatis.\n";

            // Insert data contoh
            $sampleData = [
                "INSERT IGNORE INTO kategori_tas (nama_kategori) VALUES
                ('Tas Sekolah'), ('Tas Kerja'), ('Tas Olahraga'), ('Tas Travel')",

                "INSERT IGNORE INTO data_pendaftar (nama_depan, nama_belakang, email, username, password) VALUES
                ('Admin', 'User', 'admin@example.com', 'admin', SHA1('admin123'))",

                "INSERT IGNORE INTO tas (nama_tas, deskripsi, harga, stok, kategori_id) VALUES
                ('Tas Sekolah Hitam', 'Tas sekolah berkualitas tinggi dengan bahan tahan lama', 150000, 50, 1),
                ('Tas Kerja Kulit', 'Tas kerja elegan untuk profesional', 300000, 25, 2),
                ('Tas Olahraga Nike', 'Tas olahraga ringan dan tahan air', 200000, 30, 3),
                ('Tas Travel Besar', 'Tas travel kapasitas besar untuk perjalanan jauh', 400000, 15, 4)"
            ];

            foreach ($sampleData as $data) {
                $pdo->exec($data);
            }
            echo "Data contoh dimasukkan secara otomatis.\n";

            // Koneksi ulang ke database yang sudah dibuat
            $database_connection = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            echo "Koneksi database berhasil!\n";

        } catch (PDOException $setupError) {
            die("Gagal membuat database otomatis: " . $setupError->getMessage());
        }
    } else {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}
