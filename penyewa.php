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

$penyewaList = $pdo->query("SELECT * FROM penyewa ORDER BY id_penyewa ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewa - Rentalinaja</title>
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
                <a href="mobil.php" class="rail-link"><i class="bi bi-car-front-fill"></i> Garasi Armada</a>
                <a href="penyewa.php" class="rail-link active"><i class="bi bi-person-vcard-fill"></i> Data Penyewa</a>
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
            <h3 class="fw-bold mb-1">Database Pelanggan & Penyewa</h3>
            <p class="text-secondary small mb-0">Verifikasi identitas KTP, kontak WhatsApp, dan alamat domisili penyewa.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bento-box">
                    <div class="bento-header">
                        <span class="fw-bold">
                            <i class="bi <?= $editData ? 'bi-pencil-square text-warning' : 'bi-person-plus-fill text-warning' ?> me-2"></i>
                            <?= $editData ? 'Edit Profil Penyewa' : 'Registrasi Penyewa Baru' ?>
                        </span>
                    </div>
                    <div class="bento-body">
                        <form method="POST">
                            <?php if ($editData): ?>
                                <input type="hidden" name="id_penyewa" value="<?= $editData['id_penyewa'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Sesuai identitas KTP" value="<?= $editData['nama'] ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor HP / WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control font-mono" placeholder="08xxxxxxxxxx" value="<?= $editData['no_hp'] ?? '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NIK (16 Digit KTP)</label>
                                <input type="text" name="nik" class="form-control font-mono" placeholder="3276xxxxxxxxxxxx" value="<?= $editData['nik'] ?? '' ?>" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Alamat Domisili</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap saat ini" required><?= $editData['alamat'] ?? '' ?></textarea>
                            </div>
                            <?php if ($editData): ?>
                                <button type="submit" name="update_penyewa" class="btn btn-amber w-100 mb-2">Simpan Perubahan</button>
                                <a href="penyewa.php" class="btn btn-outline-secondary w-100 rounded-3">Batal</a>
                            <?php else: ?>
                                <button type="submit" name="simpan_penyewa" class="btn btn-amber w-100">Simpan Penyewa</button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="bento-box">
                    <div class="bento-header">
                        <span class="fw-bold"><i class="bi bi-people-fill text-warning me-2"></i>Daftar Penyewa Terverifikasi</span>
                        <span class="font-mono small text-secondary"><?= count($penyewaList) ?> PROFILES</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-cockpit">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Penyewa</th>
                                    <th>WhatsApp</th>
                                    <th>NIK</th>
                                    <th>Alamat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($penyewaList)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada data penyewa terdaftar.</td></tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($penyewaList as $p): ?>
                                    <tr>
                                        <td class="font-mono text-secondary"><?= $no++ ?>.</td>
                                        <td class="fw-bold"><?= htmlspecialchars($p['nama']) ?></td>
                                        <td class="font-mono small text-info"><?= htmlspecialchars($p['no_hp']) ?></td>
                                        <td class="font-mono small text-secondary"><?= htmlspecialchars($p['nik'] ?: '-') ?></td>
                                        <td><small class="text-secondary"><?= htmlspecialchars($p['alamat']) ?></small></td>
                                        <td class="text-end text-nowrap">
                                            <a href="?edit=<?= $p['id_penyewa'] ?>" class="btn btn-sm btn-outline-warning rounded-3 me-1"><i class="bi bi-pencil"></i> Edit</a>
                                            <a href="?hapus=<?= $p['id_penyewa'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus data penyewa ini?')"><i class="bi bi-trash"></i></a>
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