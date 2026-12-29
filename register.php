<?php
session_start();
require 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $konfirmasi   = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (strlen($password) < 5) {
        $error = "Password minimal 5 karakter.";
    } else {
        $cek = $pdo->prepare("SELECT id_user FROM users WHERE username = ?");
        $cek->execute([$username]);

        if ($cek->fetch()) {
            $error = "Username sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, $nama_lengkap]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Rental si Bejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="auth-page">

<div class="auth-card">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Daftar Akun</h4>
        <p class="text-muted small mb-0">Buat akun baru untuk Rental si Bejo.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn btn-flat w-100 mt-1">Daftar</button>
    </form>

    <div class="text-center mt-3 pt-3 border-top">
        <span class="text-muted small">Sudah punya akun?</span>
        <a href="login.php" class="small fw-semibold text-decoration-none ms-1">Login</a>
    </div>
</div>

</body>
</html>