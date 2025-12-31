<?php
// Script untuk memasukkan data contoh tambahan ke database
try {
    include 'api/connection.php';
    echo "Memasukkan data tambahan ke database...\n\n";

    // Insert kategori tambahan
    $kategoriTambahan = [
        "INSERT IGNORE INTO kategori_tas (nama_kategori) VALUES
        ('Tas Wanita'), ('Tas Anak'), ('Tas Laptop'), ('Tas Kulit')",

        "INSERT IGNORE INTO data_pendaftar (nama_depan, nama_belakang, email, username, password) VALUES
        ('John', 'Doe', 'john@example.com', 'johndoe', SHA1('password123')),
        ('Jane', 'Smith', 'jane@example.com', 'janesmith', SHA1('password123')),
        ('Bob', 'Wilson', 'bob@example.com', 'bobwilson', SHA1('password123'))",

        "INSERT IGNORE INTO tas (nama_tas, deskripsi, harga, stok, kategori_id) VALUES
        ('Tas Wanita Elegan', 'Tas wanita dengan desain elegan dan modern', 250000, 20, 5),
        ('Tas Anak Sekolah', 'Tas anak yang aman dan nyaman untuk sekolah', 120000, 35, 6),
        ('Tas Laptop Business', 'Tas laptop dengan perlindungan maksimal', 350000, 15, 7),
        ('Tas Kulit Premium', 'Tas kulit asli dengan kualitas tinggi', 450000, 10, 8),
        ('Tas Travel Ringan', 'Tas travel yang ringan dan praktis', 280000, 25, 4),
        ('Tas Olahraga Adidas', 'Tas olahraga dengan bahan tahan air', 220000, 40, 3)"
    ];

    foreach ($kategoriTambahan as $query) {
        $database_connection->exec($query);
        echo "Data berhasil dimasukkan.\n";
    }

    // Insert beberapa transaksi penjualan
    $penjualanData = [
        "INSERT IGNORE INTO penjualan (user_id, tas_id, jumlah, total_harga) VALUES
        (1, 1, 2, 300000),
        (2, 3, 1, 200000),
        (3, 2, 1, 300000),
        (1, 4, 1, 400000)"
    ];

    foreach ($penjualanData as $query) {
        $database_connection->exec($query);
        echo "Transaksi penjualan berhasil dimasukkan.\n";
    }

    echo "\nData tambahan berhasil dimasukkan ke database!\n";
    echo "Sekarang database memiliki lebih banyak data untuk testing.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
