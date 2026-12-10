<?php
require 'config/auth.php';
require 'config/database.php';

if (isset($_POST['simpan_penyewa'])) {
    $stmt = $pdo->prepare("INSERT INTO penyewa (nama, no_hp, nik, alamat) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['nama'], $_POST['no_hp'], $_POST['nik'], $_POST['alamat']]);
    header("Location: penyewa.php");
    exit;
}

if (isset($_POST['update_penyewa'])) {
    $stmt = $pdo->prepare("UPDATE penyewa SET nama = ?, no_hp = ?, nik = ?, alamat = ? WHERE id_penyewa = ?");
    $stmt->execute([$_POST['nama'], $_POST['no_hp'], $_POST['nik'], $_POST['alamat'], $_POST['id_penyewa']]);
    header("Location: penyewa.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM penyewa WHERE id_penyewa = ?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: penyewa.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM penyewa WHERE id_penyewa = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$penyewaList = $pdo->query("SELECT * FROM penyewa ORDER BY id_penyewa DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewa - Rental Bejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg topbar sticky-top">
    <div class="container">
        <a class="brand-wrap" href="index.php">
            <span class="brand-badge"><i class="bi bi-car-front-fill"></i></span>
            <div>
                <div class="brand-title">Rental Bejo</div>
                <div class="brand-sub">Fleet Management</div>
            </div>
        </a>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <div class="navbar-nav nav-menu flex-row">
                <a class="nav-link" href="index.php"><i class="bi bi-grid-1x2 me-1"></i> Dashboard</a>
                <a class="nav-link" href="mobil.php"><i class="bi bi-car-front me-1"></i> Armada Mobil</a>
                <a class="nav-link active" href="penyewa.php"><i class="bi bi-people me-1"></i> Data Penyewa</a>
            </div>
            <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold" onclick="return confirm('Keluar dari sistem?')">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="page-hero">
    <div class="container">
        <h3 class="fw-bold mb-1">Database Pelanggan & Penyewa</h3>
        <p class="text-white-50 mb-0 small">Kelola identitas penyewa, nomor kontak WhatsApp, NIK KTP, dan alamat domisili.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-header">
                    <span>
                        <i class="bi <?= $editData ? 'bi-pencil-square text-warning' : 'bi-person-plus-fill text-primary' ?> me-2"></i>
                        <?= $editData ? 'Edit Data Penyewa' : 'Registrasi Penyewa Baru' ?>
                    </span>
                </div>
                <div class="panel-body">
                    <form method="POST">
                        <?php if ($editData): ?>
                            <input type="hidden" name="id_penyewa" value="<?= $editData['id_penyewa'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Sesuai KTP" value="<?= $editData['nama'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= $editData['no_hp'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NIK (16 Digit KTP)</label>
                            <input type="text" name="nik" class="form-control" placeholder="3276xxxxxxxxxxxx" value="<?= $editData['nik'] ?? '' ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat domisili saat ini" required><?= $editData['alamat'] ?? '' ?></textarea>
                        </div>
                        <?php if ($editData): ?>
                            <button type="submit" name="update_penyewa" class="btn btn-warning w-100 fw-semibold mb-2">Simpan Perubahan</button>
                            <a href="penyewa.php" class="btn btn-outline-secondary w-100">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan_penyewa" class="btn btn-brand w-100">Simpan Penyewa</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-header">
                    <span><i class="bi bi-people-fill text-primary me-2"></i>Daftar Penyewa Terdaftar</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25"><?= count($penyewaList) ?> Orang</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Lengkap</th>
                                <th>Kontak</th>
                                <th>NIK</th>
                                <th>Alamat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($penyewaList as $p): ?>
                            <tr>
                                <td class="text-muted fw-semibold">#<?= $p['id_penyewa'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($p['nama']) ?></td>
                                <td><span class="badge bg-light text-dark border"><i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($p['no_hp']) ?></span></td>
                                <td class="font-monospace small"><?= htmlspecialchars($p['nik'] ?: '-') ?></td>
                                <td><small class="text-muted"><?= htmlspecialchars($p['alamat']) ?></small></td>
                                <td class="text-end text-nowrap">
                                    <a href="?edit=<?= $p['id_penyewa'] ?>" class="btn btn-sm btn-warning fw-semibold rounded-3 me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="?hapus=<?= $p['id_penyewa'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus penyewa ini?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>