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
    <title>Garasi Armada - Rentalinaja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="cockpit-shell">
    <aside class="side-rail">
        <div>
            <a href="index.php" class="brand-cockpit">
                <span class="brand-emblem"><i class="bi bi-speedometer2"></i></span>
                <div>
                    <div class="font-display fw-bold fs-5 lh-1">Rentalinaja</div>
                    <small class="font-mono text-warning" style="font-size: 0.68rem;">COCKPIT v2.0</small>
                </div>
            </a>

            <div class="rail-label">Menu Operasional</div>
            <nav>
                <a href="index.php" class="rail-link"><i class="bi bi-grid-1x2-fill"></i> Command Center</a>
                <a href="mobil.php" class="rail-link active"><i class="bi bi-car-front-fill"></i> Garasi Armada</a>
                <a href="penyewa.php" class="rail-link"><i class="bi bi-person-vcard-fill"></i> Data Penyewa</a>
            </nav>
        </div>

        <div class="pt-3 border-top border-secondary border-opacity-25">
            <div class="px-2 mb-3">
                <div class="small text-secondary">Operator Aktif</div>
                <div class="fw-semibold text-truncate"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></div>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 rounded-3 fw-semibold" onclick="return confirm('Keluar dari sistem?')">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar Sesi
            </a>
        </div>
    </aside>

    <main class="main-deck">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Garasi Armada Kendaraan</h3>
            <p class="text-secondary small mb-0">Kelola spesifikasi unit, nomor pelat, tarif harian, dan status ketersediaan.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bento-box">
                    <div class="bento-header">
                        <span class="fw-bold">
                            <i class="bi <?= $editData ? 'bi-pencil-square text-warning' : 'bi-plus-square-fill text-warning' ?> me-2"></i>
                            <?= $editData ? 'Modifikasi Unit' : 'Registrasi Unit Baru' ?>
                        </span>
                    </div>
                    <div class="bento-body">
                        <form method="POST">
                            <?php if ($editData): ?>
                                <input type="hidden" name="id_mobil" value="<?= $editData['id_mobil'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Model / Merek Mobil</label>
                                <input type="text" name="mobil" class="form-control" placeholder="Contoh: Innova Zenix" value="<?= $editData['mobil'] ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Pelat</label>
                                <input type="text" name="plat_nomor" class="form-control font-mono text-uppercase" placeholder="B 1234 EKA" value="<?= $editData['plat_nomor'] ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tarif Sewa / Hari (Rp)</label>
                                <input type="number" name="harga_sewa" class="form-control font-mono" step="50000" min="0" value="<?= $editData['harga_sewa'] ?? '350000' ?>" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Status Unit</label>
                                <select name="status" class="form-select">
                                    <option value="Tersedia" <?= ($editData['status'] ?? '') == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                    <option value="Disewa" <?= ($editData['status'] ?? '') == 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                                </select>
                            </div>
                            <?php if ($editData): ?>
                                <button type="submit" name="update_mobil" class="btn btn-amber w-100 mb-2">Simpan Perubahan</button>
                                <a href="mobil.php" class="btn btn-outline-secondary w-100 rounded-3">Batal</a>
                            <?php else: ?>
                                <button type="submit" name="simpan_mobil" class="btn btn-amber w-100">Masukkan ke Garasi</button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="bento-box">
                    <div class="bento-header">
                        <span class="fw-bold"><i class="bi bi-car-front-fill text-warning me-2"></i>Daftar Unit Terdaftar</span>
                        <span class="font-mono small text-secondary"><?= count($mobilList) ?> UNITS</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-cockpit">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Model Kendaraan</th>
                                    <th>Pelat Nomor</th>
                                    <th>Tarif / Hari</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($mobilList)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada unit kendaraan di garasi.</td></tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($mobilList as $m): ?>
                                    <tr>
                                        <td class="font-mono text-secondary"><?= $no++ ?>.</td>
                                        <td class="fw-bold"><?= htmlspecialchars($m['mobil']) ?></td>
                                        <td><span class="plate-chassis"><?= htmlspecialchars($m['plat_nomor']) ?></span></td>
                                        <td class="font-mono text-warning fw-semibold"><?= formatRupiah($m['harga_sewa']) ?></td>
                                        <td>
                                            <?php if ($m['status'] == 'Tersedia'): ?>
                                                <span class="signal-pill signal-ready"><span class="pulse-dot"></span> TERSEDIA</span>
                                            <?php else: ?>
                                                <span class="signal-pill signal-busy"><span class="pulse-dot"></span> DISEWA</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="?edit=<?= $m['id_mobil'] ?>" class="btn btn-sm btn-outline-warning rounded-3 me-1"><i class="bi bi-pencil"></i> Edit</a>
                                            <a href="?hapus=<?= $m['id_mobil'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus unit ini dari garasi?')"><i class="bi bi-trash"></i></a>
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
</div>

</body>
</html>