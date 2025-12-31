<?php
require_once '../../../koneksi/connection.php';

/* ===== CEK LOGIN ===== */
$token = $_COOKIE['auth_token'] ?? '';
if (!$token) {
    header("Location: login.php");
    exit;
}

$tokenHash = hash('sha256', $token);
$cek = $database_connection->prepare(
    "SELECT id FROM data_pendaftar WHERE token=? LIMIT 1"
);
$cek->execute([$tokenHash]);

if (!$cek->fetch()) {
    header("Location: login.php");
    exit;
}

/* ===== CEK ID ===== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: halaman.php");
    exit;
}

$id = (int)$_GET['id'];
$error = "";
$success = "";

/* ===== AMBIL DATA TAS ===== */
$stmt = $database_connection->prepare(
    "SELECT * FROM tas WHERE id=? LIMIT 1"
);
$stmt->execute([$id]);
$tas = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tas) {
    header("Location: halaman.php");
    exit;
}

/* ===== PROSES UPDATE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tas  = trim($_POST['nama_tas']);
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $gambar    = trim($_POST['gambar']);
    $deskripsi = trim($_POST['deskripsi']);

    $update = $database_connection->prepare(
        "UPDATE tas 
         SET nama_tas=?, harga=?, stok=?, gambar=?, deskripsi=? 
         WHERE id=?"
    );

    if ($update->execute([$nama_tas, $harga, $stok, $gambar, $deskripsi, $id])) {
        $success = "Data tas berhasil diperbarui";

        // refresh data setelah update
        $stmt->execute([$id]);
        $tas = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error = "Gagal memperbarui data";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap (opsional, tapi disarankan) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <style>
        /* PASTE CSS DARI ATAS DI SINI */
    </style>
</head>
<body>
    /* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* BODY */
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CONTAINER */
.edit-container {
    width: 100%;
    max-width: 600px;
    padding: 15px;
}

/* CARD */
.card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    overflow: hidden;
}

/* HEADER */
.card-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    padding: 20px;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
}

/* BODY */
.card-body {
    padding: 25px;
}

/* INPUT */
.form-control {
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #ddd;
    margin-top: 5px;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102,126,234,0.2);
}

/* LABEL */
label {
    font-weight: 600;
    margin-top: 10px;
    display: block;
}

/* BUTTON */
.btn {
    padding: 10px 22px;
    border-radius: 25px;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
}

.btn-primary:hover {
    opacity: 0.9;
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
}

/* ALERT */
.alert {
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.alert-success {
    background: #d1e7dd;
    color: #0f5132;
}

.alert-danger {
    background: #f8d7da;
    color: #842029;
}


<div class="edit-container">
    <div class="card">
        <div class="card-header">
            Edit Data Tas
        </div>

        <div class="card-body">

            <div class="alert alert-success">
                Data siap diedit
            </div>

            <form method="POST">
                <label>Nama Tas</label>
                <input type="text" class="form-control" name="nama_tas" value="Tas Kulit">

                <label>Harga</label>
                <input type="number" class="form-control" name="harga" value="250000">

                <label>Stok</label>
                <input type="number" class="form-control" name="stok" value="10">

                <label>URL Gambar</label>
                <input type="text" class="form-control" name="gambar">

                <label>Deskripsi</label>
                <textarea class="form-control" rows="3" name="deskripsi"></textarea>

                <div class="d-flex justify-content-between mt-4">
                    <a href="halaman.php" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
