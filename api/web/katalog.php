<?php
require_once '../../../koneksi/connection.php';

/* ===== PROSES BELI ===== */
if(isset($_POST['beli'])){
    $nama   = $_POST['nama_tas'];
    $harga  = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total  = $harga * $jumlah;

    // Get tas_id from tas table
    $getTas = $database_connection->prepare("SELECT id FROM tas WHERE nama_tas = ? LIMIT 1");
    $getTas->execute([$nama]);
    $tasData = $getTas->fetch(PDO::FETCH_ASSOC);

    if($tasData){
        $simpan = $database_connection->prepare(
            "INSERT INTO penjualan (tas_id, user_id, jumlah, total_harga)
             VALUES (?, 1, ?, ?)" // user_id = 1 for demo, should be from session
        );
        $simpan->execute([$tasData['id'], $jumlah, $total]);
    }

    header("Location: katalog.php");
    exit;
}

/* ===== AMBIL DATA TAS ===== */
$tas = $database_connection
        ->query("SELECT * FROM tas ORDER BY id ASC")
        ->fetchAll(PDO::FETCH_ASSOC);

/* ===== RIWAYAT ===== */
$riwayat = $database_connection
            ->query("SELECT p.*, t.nama_tas, t.harga FROM penjualan p
                     JOIN tas t ON p.tas_id = t.id
                     ORDER BY p.tanggal_penjualan DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog & Pembelian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h4 class="mb-3">👜 Katalog Tas</h4>

<div class="row">
<?php foreach($tas as $t): ?>
<div class="col-md-3 mb-4">
<div class="card shadow-sm h-100">
<div class="card-body d-flex flex-column">

<h6><?= $t['nama_tas'] ?></h6>
<p class="text-danger fw-bold">
Rp <?= number_format($t['harga'],0,',','.') ?>
</p>
<p>Stok: <?= $t['stok'] ?></p>

<form method="POST" class="mt-auto">
<input type="hidden" name="nama_tas" value="<?= $t['nama_tas'] ?>">
<input type="hidden" name="harga" value="<?= $t['harga'] ?>">

<input type="number"
       name="jumlah"
       class="form-control mb-2"
       min="1"
       max="<?= $t['stok'] ?>"
       required>

<button name="beli" class="btn btn-primary w-100">
Beli
</button>
</form>

</div>
</div>
</div>
<?php endforeach; ?>
</div>

<hr>

<h4 class="mb-3">🧾 Riwayat Pembelian</h4>

<table class="table table-bordered bg-white">
<tr class="table-primary">
<th>No</th>
<th>Nama Tas</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Total</th>
<th>Tanggal</th>
</tr>

<?php if($riwayat): $no=1; foreach($riwayat as $r): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['nama_tas'] ?></td>
<td>Rp <?= number_format($r['harga'],0,',','.') ?></td>
<td><?= $r['jumlah'] ?></td>
<td class="fw-bold text-danger">
Rp <?= number_format($r['total_harga'],0,',','.') ?>
</td>
<td><?= $r['tanggal'] ?></td>
</tr>
<?php endforeach; else: ?>
<tr>
<td colspan="6" class="text-center">Belum ada pembelian</td>
</tr>
<?php endif; ?>

</table>

</div>

</body>
</html>
