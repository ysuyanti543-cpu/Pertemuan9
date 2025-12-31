<?php
// Test koneksi database dan statistik
try {
    include 'api/connection.php';
    echo "Koneksi database berhasil!\n\n";

    // Statistik pendaftaran dan login
    $stmt = $database_connection->query("SELECT COUNT(*) as total FROM data_pendaftar");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Jumlah user yang terdaftar: " . $result['total'] . "\n";

    // Untuk login, kita hitung berdasarkan penjualan (aktivitas user)
    $stmt = $database_connection->query("SELECT COUNT(DISTINCT user_id) as total FROM penjualan");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Jumlah user yang aktif (telah melakukan penjualan): " . $result['total'] . "\n";

    // Statistik lainnya
    $stmt = $database_connection->query("SELECT COUNT(*) as total FROM tas");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Jumlah tas tersedia: " . $result['total'] . "\n";

    $stmt = $database_connection->query("SELECT COUNT(*) as total FROM kategori_tas");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Jumlah kategori tas: " . $result['total'] . "\n";

    $stmt = $database_connection->query("SELECT COUNT(*) as total FROM penjualan");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total transaksi penjualan: " . $result['total'] . "\n";

    // Total pendapatan
    $stmt = $database_connection->query("SELECT SUM(total_harga) as total FROM penjualan");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total pendapatan: Rp " . number_format($result['total'] ?? 0, 0, ',', '.') . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
