<?php
require 'config/auth.php';
require 'config/database.php';

if (isset($_POST['simpan_mobil'])) {
    $stmt = $pdo->prepare("INSERT INTO mobil (mobil, plat_nomor, harga_sewa, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['mobil'], strtoupper($_POST['plat_nomor']), (int)$_POST['harga_sewa'], $_POST['status']]);
    header("Location: mobil.php");
    exit;
}

if (isset($_POST['update_mobil'])) {
    $stmt = $pdo->prepare("UPDATE mobil SET mobil = ?, plat_nomor = ?, harga_sewa = ?, status = ? WHERE id_mobil = ?");
    $stmt->execute([$_POST['mobil'], strtoupper($_POST['plat_nomor']), (int)$_POST['harga_sewa'], $_POST['status'], $_POST['id_mobil']]);
    header("Location: mobil.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM mobil WHERE id_mobil = ?");
    $stmt->execute([$_GET['hapus']]);
    header("Location: mobil.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM mobil WHERE id_mobil = ?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

$mobilList = $pdo->query("SELECT * FROM mobil ORDER BY id_mobil DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armada Mobil - Rental Bejo</title>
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
                <a class="nav-link active" href="mobil.php"><i class="bi bi-car-front me-1"></i> Armada Mobil</a>
                <a class="nav-link" href="penyewa.php"><i class="bi bi-people me-1"></i> Data Penyewa</a>
            </div>
            <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold" onclick="return confirm('Keluar dari sistem?')">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="page-hero">
    <div class="container">
        <h3 class="fw-bold mb-1">Manajemen Armada Mobil</h3>
        <p class="text-white-50 mb-0 small">Tambah unit kendaraan baru, atur tarif sewa harian, dan perbarui status ketersediaan unit.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-header">
                    <span>
                        <i class="bi <?= $editData ? 'bi-pencil-square text-warning' : 'bi-plus-circle-fill text-primary' ?> me-2"></i>
                        <?= $editData ? 'Edit Unit Mobil' : 'Tambah Armada Baru' ?>
                    </span>
                </div>
                <div class="panel-body">
                    <form method="POST">
                        <?php if ($editData): ?>
                            <input type="hidden" name="id_mobil" value="<?= $editData['id_mobil'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Nama / Merek Mobil</label>
                            <input type="text" name="mobil" class="form-control" placeholder="Contoh: Innova Zenix" value="<?= $editData['mobil'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Plat Nomor</label>
                            <input type="text" name="plat_nomor" class="form-control text-uppercase" placeholder="Contoh: B 1234 EKA" value="<?= $editData['plat_nomor'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tarif Sewa / Hari (Rp)</label>
                            <input type="number" name="harga_sewa" class="form-control" step="50000" min="0" value="<?= $editData['harga_sewa'] ?? '350000' ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Status Ketersediaan</label>
                            <select name="status" class="form-select">
                                <option value="Tersedia" <?= ($editData['status'] ?? '') == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="Disewa" <?= ($editData['status'] ?? '') == 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                            </select>
                        </div>
                        <?php if ($editData): ?>
                            <button type="submit" name="update_mobil" class="btn btn-warning w-100 fw-semibold mb-2">Simpan Perubahan</button>
                            <a href="mobil.php" class="btn btn-outline-secondary w-100">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan_mobil" class="btn btn-brand w-100">Simpan Armada</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-header">
                    <span><i class="bi bi-car-front-fill text-primary me-2"></i>Daftar Unit Kendaraan</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25"><?= count($mobilList) ?> Unit</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kendaraan</th>
                                <th>Plat Nomor</th>
                                <th>Tarif / Hari</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mobilList as $m): ?>
                            <tr>
                                <td class="text-muted fw-semibold">#<?= $m['id_mobil'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($m['mobil']) ?></td>
                                <td><span class="plate-tag"><?= htmlspecialchars($m['plat_nomor']) ?></span></td>
                                <td class="fw-semibold text-primary"><?= formatRupiah($m['harga_sewa']) ?></td>
                                <td>
                                    <?php if ($m['status'] == 'Tersedia'): ?>
                                        <span class="pill-status pill-ready"><span class="dot"></span> Tersedia</span>
                                    <?php else: ?>
                                        <span class="pill-status pill-rented"><span class="dot"></span> Disewa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="?edit=<?= $m['id_mobil'] ?>" class="btn btn-sm btn-warning fw-semibold rounded-3 me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="?hapus=<?= $m['id_mobil'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus unit mobil ini?')"><i class="bi bi-trash"></i></a>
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