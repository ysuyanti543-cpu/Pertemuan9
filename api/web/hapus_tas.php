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

if (!isset($_GET['id'])) {
    header("Location: halaman.php");
    exit;
}

$id = $_GET['id'];

$stmt = $database_connection->prepare("DELETE FROM tas WHERE id = ?");
$stmt->execute([$id]);

header("Location: Halaman.php");
exit;
?>
