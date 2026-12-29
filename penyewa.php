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
    <title>Data Penyewa - Rental si Bejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<header class="app-navbar">
    <div class="d-flex align-items-center">
        <a href="index.php" class="app-brand">Rental si Bejo</a>
        <nav class="app-nav">
            <a href="index.php">Transaksi</a>
            <a href="mobil.php">Data Mobil</a>
            <a href="penyewa.php" class="active">Data Penyewa</a>
        </nav>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="text-light small opacity-75"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-light py-1 px-2" style="font-size: 12px; border-radius: 3px;" onclick="return confirm('Keluar dari akun?')">Logout</a>
    </div>
</header>

<main class="app-container">
    <div class="page-title-row">
        <h1>Data Penyewa</h1>
        <div class="summary-inline">
            <span>Total Penyewa: <strong><?= count($penyewaList) ?></strong></span>
        </div>
    </div>

    <div class="row g-3">
        <!-- Form Tambah / Edit -->
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head">
                    <?= $editData ? 'Edit Data Penyewa' : 'Tambah Penyewa Baru' ?>
                </div>
                <div class="panel-body">
                    <form method="POST">
                        <?php if ($editData): ?>
                            <input type="hidden" name="id_penyewa" value="<?= $editData['id_penyewa'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Sesuai identitas KTP" value="<?= $editData['nama'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= $editData['no_hp'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NIK (16 Digit KTP)</label>
                            <input type="text" name="nik" class="form-control" placeholder="3276xxxxxxxxxxxx" value="<?= $editData['nik'] ?? '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap saat ini" required><?= $editData['alamat'] ?? '' ?></textarea>
                        </div>
                        <?php if ($editData): ?>
                            <button type="submit" name="update_penyewa" class="btn btn-flat w-100 mb-2">Simpan Perubahan</button>
                            <a href="penyewa.php" class="btn btn-outline-secondary btn-sm w-100" style="border-radius: 4px;">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan_penyewa" class="btn btn-flat w-100">Simpan Penyewa</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Penyewa -->
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-head">
                    <span>Daftar Penyewa</span>
                    <span class="text-muted fw-normal" style="font-size: 12.5px;">Total: <?= count($penyewaList) ?> baris</span>
                </div>
                <div class="table-responsive">
                    <table class="table-plain">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama</th>
                                <th>No. HP</th>
                                <th>NIK</th>
                                <th>Alamat</th>
                                <th class="text-end" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($penyewaList)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data penyewa.</td></tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($penyewaList as $p): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
                                    <td><?= htmlspecialchars($p['no_hp']) ?></td>
                                    <td><?= htmlspecialchars($p['nik'] ?: '-') ?></td>
                                    <td><small class="text-muted"><?= htmlspecialchars($p['alamat']) ?></small></td>
                                    <td class="text-end text-nowrap">
                                        <a href="?edit=<?= $p['id_penyewa'] ?>" class="btn btn-sm btn-outline-secondary py-0 px-2 me-1" style="border-radius: 3px;">Edit</a>
                                        <a href="?hapus=<?= $p['id_penyewa'] ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="border-radius: 3px;" onclick="return confirm('Hapus data penyewa ini?')">Hapus</a>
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