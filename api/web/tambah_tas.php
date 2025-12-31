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

$error = "";
$success = "";

/* Ambil data kategori */
$stmt = $database_connection->query("SELECT * FROM kategori_tas ORDER BY nama_kategori");
$dataKategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Proses tambah tas */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_tas = $_POST['nama_tas'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori_id = $_POST['kategori_id'];
    $gambar = $_POST['gambar'];
    $deskripsi = $_POST['deskripsi'];

    $insert = $database_connection->prepare(
        "INSERT INTO tas (nama_tas, harga, stok, kategori_id, gambar, deskripsi) VALUES (?, ?, ?, ?, ?, ?)"
    );

    if ($insert->execute([$nama_tas, $harga, $stok, $kategori_id, $gambar, $deskripsi])) {
        $success = "Data tas berhasil ditambahkan";
    } else {
        $error = "Gagal menambahkan data tas";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tas | Penjualan Tas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .add-container {
            max-width: 600px;
            margin: 60px auto;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            border-radius: 15px 15px 0 0;
        }
        .btn-add {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
        }
        .btn-add:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container add-container">
    <div class="card">
        <div class="card-header text-center">
            <h4><i class="fas fa-plus me-2"></i>Tambah Data Tas</h4>
        </div>

        <div class="card-body p-4">

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?= $success ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Tas</label>
                    <input type="text" name="nama_tas" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($dataKategori as $kategori): ?>
                            <option value="<?= $kategori['id'] ?>"><?= htmlspecialchars($kategori['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">URL Gambar</label>
                    <input type="url" name="gambar" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="halaman.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button class="btn btn-primary btn-add">
                        <i class="fas fa-save me-2"></i>Tambah
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
