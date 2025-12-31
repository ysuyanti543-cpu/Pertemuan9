<?php
require '../../../koneksi/connection.php';

if (!isset($_COOKIE['auth_token'])) {
    header("Location: login.php");
    exit;
}

$tokenHash = hash('sha256', $_COOKIE['auth_token']);
$stmt = $database_connection->prepare(
    "SELECT * FROM data_pendaftar WHERE token = ?"
);
$stmt->execute([$tokenHash]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: login.php");
    exit;
}

/* Ambil data tas */
$stmt = $database_connection->query("SELECT * FROM tas ORDER BY id DESC");
$dataTas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tas | Penjualan Tas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand mb-0 h1">
            <i class="fas fa-bag-shopping me-2"></i>Penjualan Tas
        </span>
        <a href="logout.php" class="btn btn-light btn-sm">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
    </div>
</nav>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Data Tas</h4>
        <a href="tambah_tas.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Tas
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Tas</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($dataTas) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Data tas belum tersedia
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php $no=1; foreach ($dataTas as $tas): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($tas['nama_tas']) ?></td>
                            <td>Rp <?= number_format($tas['harga'],0,',','.') ?></td>
                            <td class="text-center"><?= $tas['stok'] ?></td>
                            <td class="text-center">
                                <?php if ($tas['gambar']): ?>
                                    <img src="<?= $tas['gambar'] ?>" width="60">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="edit_tas.php?id=<?= $tas['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="hapus_tas.php?id=<?= $tas['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>
