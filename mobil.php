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

$mobilList = $pdo->query("SELECT * FROM mobil ORDER BY id_mobil ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mobil - Rental si Bejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<header class="app-navbar">
    <div class="d-flex align-items-center">
        <a href="index.php" class="app-brand">Rental si Bejo</a>
        <nav class="app-nav">
            <a href="index.php">Transaksi</a>
            <a href="mobil.php" class="active">Data Mobil</a>
            <a href="penyewa.php">Data Penyewa</a>
        </nav>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="text-light small opacity-75"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-light py-1 px-2" style="font-size: 12px; border-radius: 3px;" onclick="return confirm('Keluar dari akun?')">Logout</a>
    </div>
</header>

<main class="app-container">
    <div class="page-title-row">
        <h1>Data Mobil</h1>
        <div class="summary-inline">
            <span>Total Unit: <strong><?= count($mobilList) ?></strong></span>
        </div>
    </div>

    <div class="row g-3">
        <!-- Form Tambah / Edit -->
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head">
                    <?= $editData ? 'Edit Data Mobil' : 'Tambah Mobil Baru' ?>
                </div>
                <div class="panel-body">
                    <form method="POST">
                        <?php if ($editData): ?>
                            <input type="hidden" name="id_mobil" value="<?= $editData['id_mobil'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Model / Merek Mobil</label>
                            <input type="text" name="mobil" class="form-control" placeholder="Contoh: Innova Zenix" value="<?= $editData['mobil'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Plat Nomor</label>
                            <input type="text" name="plat_nomor" class="form-control text-uppercase" placeholder="B 1234 EKA" value="<?= $editData['plat_nomor'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tarif Sewa / Hari (Rp)</label>
                            <input type="number" name="harga_sewa" class="form-control" step="50000" min="0" value="<?= $editData['harga_sewa'] ?? '350000' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Tersedia" <?= ($editData['status'] ?? '') == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="Disewa" <?= ($editData['status'] ?? '') == 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                            </select>
                        </div>
                        <?php if ($editData): ?>
                            <button type="submit" name="update_mobil" class="btn btn-flat w-100 mb-2">Simpan Perubahan</button>
                            <a href="mobil.php" class="btn btn-outline-secondary btn-sm w-100" style="border-radius: 4px;">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan_mobil" class="btn btn-flat w-100">Simpan Mobil</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Mobil -->
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-head">
                    <span>Daftar Armada</span>
                    <span class="text-muted fw-normal" style="font-size: 12.5px;">Total: <?= count($mobilList) ?> baris</span>
                </div>
                <div class="table-responsive">
                    <table class="table-plain">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Model Mobil</th>
                                <th>Plat Nomor</th>
                                <th>Tarif / Hari</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($mobilList)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data mobil.</td></tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($mobilList as $m): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($m['mobil']) ?></td>
                                    <td><span class="plat-text"><?= htmlspecialchars($m['plat_nomor']) ?></span></td>
                                    <td><?= formatRupiah($m['harga_sewa']) ?></td>
                                    <td>
                                        <?php if ($m['status'] == 'Tersedia'): ?>
                                            <span class="status-tag tag-green">Tersedia</span>
                                        <?php else: ?>
                                            <span class="status-tag tag-red">Disewa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="?edit=<?= $m['id_mobil'] ?>" class="btn btn-sm btn-outline-secondary py-0 px-2 me-1" style="border-radius: 3px;">Edit</a>
                                        <a href="?hapus=<?= $m['id_mobil'] ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="border-radius: 3px;" onclick="return confirm('Hapus mobil ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>