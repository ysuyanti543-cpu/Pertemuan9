<?php
$host = 'localhost';
$dbname = 'penjualan_tas';
$username = 'root';
$password = 'SecurePass123!';

try {
    // Connect without specifying database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '$dbname' created successfully.\n";

    // Select the database
    $pdo->exec("USE `$dbname`");

    // Create tables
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
        echo "Table created successfully.\n";
    }

    // Insert sample data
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
        echo "Sample data inserted successfully.\n";
    }

    echo "Database setup completed successfully!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
