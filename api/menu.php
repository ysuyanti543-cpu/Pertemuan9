<?php
session_start();

if (!isset($_COOKIE['auth_token'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h3>Login Berhasil 🎉</h3>
<a href="halaman.php" class="btn btn-primary mt-3">Masuk Data Tas</a>
<a href="logout.php" class="btn btn-danger mt-3">Logout</a>

</body>
</html>
