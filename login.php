<?php
session_start();
require 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$registered = isset($_GET['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Kredensial tidak valid. Periksa username atau password.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Rentalinaja Cockpit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="auth-split">
    <!-- Kiri: Showcase Branding -->
    <div class="auth-showcase">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-emblem"><i class="bi bi-speedometer2"></i></div>
            <div>
                <div class="font-display fw-bold fs-4">Rentalinaja</div>
                <div class="font-mono text-warning small">FLEET TELEMETRY SYSTEM</div>
            </div>
        </div>

        <div>
            <span class="signal-pill signal-amber mb-3"><span class="pulse-dot"></span> SYSTEM ONLINE v2.0</span>
            <h1 class="display-5 fw-bold mb-3">Kendali Penuh Armada & Transaksi Rental.</h1>
            <p class="text-secondary fs-6" style="max-width: 480px;">
                Platform manajemen operasional penyewaan kendaraan real-time dengan pelacakan unit, kalkulasi tarif otomatis, dan pencatatan pelanggan terpusat.
            </p>
        </div>

        <div class="d-flex gap-4 text-secondary small font-mono">
            <span><i class="bi bi-shield-check text-warning me-1"></i> PDO SECURED</span>
            <span><i class="bi bi-database-check text-success me-1"></i> MYSQL RELATIONAL</span>
        </div>
    </div>

    <!-- Kanan: Form Login -->
    <div class="auth-panel">
        <div class="auth-box">
            <h3 class="fw-bold mb-1">Akses Operator</h3>
            <p class="text-secondary small mb-4">Masuk ke dashboard untuk mengelola armada.</p>

            <?php if ($registered): ?>
                <div class="alert alert-success bg-success bg-opacity-10 border-success text-success py-2 small">
                    <i class="bi bi-check-circle-fill me-1"></i> Akun berhasil dibuat! Silakan login.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-amber w-100 mb-3">
                    Masuk ke Cockpit <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <div class="text-center pt-3 border-top border-secondary border-opacity-25">
                <span class="text-secondary small">Belum punya akun operator?</span>
                <a href="register.php" class="text-warning fw-semibold text-decoration-none small ms-1">Daftar Akun</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>