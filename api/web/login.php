<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

/*
 STRUKTUR CONTOH:
 Pertemuan9/
 ├── koneksi/
 │   └── connection.php
 └── api/
     └── web/
         └── login.php  ← FILE INI
*/

// PATH AMAN (ANTI ERROR)
require __DIR__ . '/../../../koneksi/connection.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi!";
    } else {
        $stmt = $database_connection->prepare(
            "SELECT id, username, password FROM data_pendaftar
             WHERE username = ? LIMIT 1"
        );
        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Buat token login
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);

            $upd = $database_connection->prepare(
                "UPDATE data_pendaftar SET token = ? WHERE id = ?"
            );
            $upd->execute([$tokenHash, $user['id']]);

            // Cookie LOGIN (LOCALHOST)
            setcookie('auth_token', $token, [
                'expires'  => time() + 86400,
                'path'     => '/',
                'httponly' => true,
                'secure'   => false, // WAJIB false di XAMPP
                'samesite' => 'Lax'
            ]);

            header("Location: menu.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Penjualan Tas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card">
                <div class="card-body p-4">
                    <h4 class="text-center mb-4">Login Penjualan Tas</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>

                    <p class="text-center mt-3 text-muted" style="font-size:14px;">
                        © 2025 Penjualan Tas
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
