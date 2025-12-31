<?php
require_once '../../../koneksi/connection.php';

/* === CEK LOGIN === */
$token = $_COOKIE['auth_token'] ?? '';
if (!$token) {
    header("Location: login.php");
    exit;
}

$tokenHash = hash('sha256', $token);

$stmt = $database_connection->prepare(
    "SELECT id FROM data_pendaftar WHERE token=? LIMIT 1"
);
$stmt->execute([$tokenHash]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: login.php");
    exit;
}

/* === AMBIL RIWAYAT PEMBELIAN === */
$data = $database_connection->prepare(
    "SELECT p.*, t.nama_tas, t.harga FROM penjualan p
     JOIN tas t ON p.tas_id = t.id
     WHERE p.user_id = ?
     ORDER BY p.tanggal_penjualan DESC"
);
$data->execute([$user['id']]);
$riwayat = $data->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pembelian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<h4 class="mb-3">
    <i class="fas fa-receipt me-2"></i>Riwayat Pembelian
</h4>

<table class="table table-bordered bg-white">
<thead class="table-primary">
<tr>
    <th>No</th>
    <th>Nama Tas</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Tanggal</th>
</tr>
</thead>
<tbody>

<?php if ($riwayat): $no=1; foreach ($riwayat as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($r['nama_tas']) ?></td>
    <td>Rp <?= number_format($r['harga'],0,',','.') ?></td>
    <td><?= $r['jumlah'] ?></td>
    <td class="fw-bold text-danger">
        Rp <?= number_format($r['total_harga'],0,',','.') ?>
    </td>
    <td><?= $r['tanggal_penjualan'] ?></td>
</tr>
<?php endforeach; else: ?>
<tr>
    <td colspan="6" class="text-center text-muted">
        Belum ada pembelian
    </td>
</tr>
<?php endif; ?>

</tbody>
</table>

<a href="katalog.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-1"></i>Kembali
</a>

</div>
</body>
</html>
