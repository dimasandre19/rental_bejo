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
        $error = "Konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 5) {
        $error = "Password minimal 5 karakter.";
    } else {
        // Cek apakah username sudah dipakai
        $cek = $pdo->prepare("SELECT id_user FROM users WHERE username = ?");
        $cek->execute([$username]);

        if ($cek->fetch()) {
            $error = "Username sudah terdaftar, gunakan username lain.";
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
    <title>Daftar Akun - Rentalinaja Cockpit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="auth-split">
    <div class="auth-showcase">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-emblem"><i class="bi bi-speedometer2"></i></div>
            <div>
                <div class="font-display fw-bold fs-4">Rentalinaja</div>
                <div class="font-mono text-warning small">FLEET TELEMETRY SYSTEM</div>
            </div>
        </div>

        <div>
            <span class="signal-pill signal-ready mb-3"><span class="pulse-dot"></span> REGISTRASI OPERATOR BARU</span>
            <h1 class="display-5 fw-bold mb-3">Buat Akun Pengelola Armada.</h1>
            <p class="text-secondary fs-6" style="max-width: 480px;">
                Daftarkan akun admin atau staf operasional untuk mulai mencatat unit kendaraan, data pelanggan, dan transaksi penyewaan.
            </p>
        </div>

        <div class="text-secondary small font-mono">
            RENTALINAJA &bull; WEB PROGRAMMING PROJECT
        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-box">
            <h3 class="fw-bold mb-1">Daftar Akun Baru</h3>
            <p class="text-secondary small mb-4">Lengkapi data operator di bawah ini.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Dimas Andre Prasetya" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: dimas_admin" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn btn-amber w-100 mb-3">
                    Buat Akun Sekarang <i class="bi bi-person-check-fill ms-1"></i>
                </button>
            </form>

            <div class="text-center pt-3 border-top border-secondary border-opacity-25">
                <span class="text-secondary small">Sudah memiliki akun?</span>
                <a href="login.php" class="text-warning fw-semibold text-decoration-none small ms-1">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>