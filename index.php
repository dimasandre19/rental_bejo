<?php
require 'config/auth.php';
require 'config/database.php';

if (isset($_POST['tambah_transaksi'])) {
    $id_penyewa = $_POST['id_penyewa'];
    $id_mobil   = $_POST['id_mobil'];
    $tgl_sewa   = $_POST['tgl_sewa'];
    $lama_sewa  = (int) $_POST['lama_sewa'];

    $stmtHarga = $pdo->prepare("SELECT harga_sewa FROM mobil WHERE id_mobil = ?");
    $stmtHarga->execute([$id_mobil]);
    $mobil = $stmtHarga->fetch();

    if ($mobil) {
        $total_bayar = $mobil['harga_sewa'] * $lama_sewa;
        $stmt = $pdo->prepare("INSERT INTO transaksi (id_mobil, id_penyewa, tgl_sewa, lama_sewa, total_bayar, status_transaksi) VALUES (?, ?, ?, ?, ?, 'Berjalan')");
        $stmt->execute([$id_mobil, $id_penyewa, $tgl_sewa, $lama_sewa, $total_bayar]);
        $pdo->prepare("UPDATE mobil SET status = 'Disewa' WHERE id_mobil = ?")->execute([$id_mobil]);
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['selesai'])) {
    $id_transaksi = $_GET['selesai'];
    $stmtTrx = $pdo->prepare("SELECT id_mobil FROM transaksi WHERE id_transaksi = ?");
    $stmtTrx->execute([$id_transaksi]);
    $trx = $stmtTrx->fetch();

    if ($trx) {
        $pdo->prepare("UPDATE transaksi SET status_transaksi = 'Selesai' WHERE id_transaksi = ?")->execute([$id_transaksi]);
        $pdo->prepare("UPDATE mobil SET status = 'Tersedia' WHERE id_mobil = ?")->execute([$trx['id_mobil']]);
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id_transaksi = $_GET['hapus'];
    $stmtTrx = $pdo->prepare("SELECT id_mobil, status_transaksi FROM transaksi WHERE id_transaksi = ?");
    $stmtTrx->execute([$id_transaksi]);
    $trx = $stmtTrx->fetch();

    if ($trx && $trx['status_transaksi'] === 'Berjalan') {
        $pdo->prepare("UPDATE mobil SET status = 'Tersedia' WHERE id_mobil = ?")->execute([$trx['id_mobil']]);
    }
    $pdo->prepare("DELETE FROM transaksi WHERE id_transaksi = ?")->execute([$id_transaksi]);
    header("Location: index.php");
    exit;
}

$penyewaList = $pdo->query("SELECT * FROM penyewa ORDER BY nama ASC")->fetchAll();
$mobilTersedia = $pdo->query("SELECT * FROM mobil WHERE status = 'Tersedia' ORDER BY mobil ASC")->fetchAll();

$transaksiList = $pdo->query("
    SELECT 
        t.id_transaksi,
        p.nama AS nama_penyewa,
        m.mobil AS nama_mobil,
        m.plat_nomor,
        t.tgl_sewa,
        t.lama_sewa,
        (t.lama_sewa * m.harga_sewa) AS total_biaya_hitung,
        t.status_transaksi
    FROM transaksi t
    JOIN penyewa p ON t.id_penyewa = p.id_penyewa
    JOIN mobil m ON t.id_mobil = m.id_mobil
    ORDER BY t.id_transaksi ASC
")->fetchAll();

$totalMobil   = $pdo->query("SELECT COUNT(*) FROM mobil")->fetchColumn();
$mobilReady   = $pdo->query("SELECT COUNT(*) FROM mobil WHERE status = 'Tersedia'")->fetchColumn();
$totalPenyewa = $pdo->query("SELECT COUNT(*) FROM penyewa")->fetchColumn();
$trxAktif     = $pdo->query("SELECT COUNT(*) FROM transaksi WHERE status_transaksi = 'Berjalan'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental si Bejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="cockpit-shell">
    <!-- Sidebar -->
    <aside class="side-rail">
        <div>
            <a href="index.php" class="brand-cockpit">
                <span class="brand-emblem"><i class="bi bi-car-front-fill"></i></span>
                <div>
                    <div class="fw-bold fs-6 lh-1">Rental si Bejo</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Admin Panel</small>
                </div>
            </a>

            <div class="rail-label">Menu</div>
            <nav>
                <a href="index.php" class="rail-link active"><i class="bi bi-house-door"></i> Dashboard</a>
                <a href="mobil.php" class="rail-link"><i class="bi bi-car-front"></i> Data Mobil</a>
                <a href="penyewa.php" class="rail-link"><i class="bi bi-people"></i> Data Penyewa</a>
            </nav>
        </div>

        <div class="pt-3 border-top">
            <div class="px-2 mb-2">
                <div class="text-muted" style="font-size: 0.72rem;">Masuk sebagai</div>
                <div class="fw-semibold small text-truncate"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></div>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 rounded-3" onclick="return confirm('Keluar dari akun?')">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="main-deck">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Dashboard</h4>
                <p class="text-muted small mb-0">Kelola data mobil, penyewa, dan transaksi sewa.</p>
            </div>
            <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y') ?></span>
        </div>

        <!-- Ringkasan Angka -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="telemetry-tile">
                    <div class="label-stat">Total Mobil</div>
                    <div class="value-stat"><?= $totalMobil ?> <span class="fs-6 fw-normal text-muted">unit</span></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="telemetry-tile">
                    <div class="label-stat">Mobil Tersedia</div>
                    <div class="value-stat"><?= $mobilReady ?> <span class="fs-6 fw-normal text-muted">unit</span></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="telemetry-tile">
                    <div class="label-stat">Total Penyewa</div>
                    <div class="value-stat"><?= $totalPenyewa ?> <span class="fs-6 fw-normal text-muted">orang</span></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="telemetry-tile">
                    <div class="label-stat">Sewa Berjalan</div>
                    <div class="value-stat"><?= $trxAktif ?> <span class="fs-6 fw-normal text-muted">transaksi</span></div>
                </div>
            </div>
        </div>

        <!-- Form Tambah Transaksi (Full Width Horizontal) -->
        <div class="bento-box mb-4">
            <div class="bento-header">
                <span>Tambah Transaksi Baru</span>
            </div>
            <div class="bento-body">
                <form method="POST" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Penyewa</label>
                        <select name="id_penyewa" class="form-select" required>
                            <option value="">-- Pilih Penyewa --</option>
                            <?php foreach ($penyewaList as $p): ?>
                                <option value="<?= $p['id_penyewa'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mobil (Tersedia)</label>
                        <select name="id_mobil" class="form-select" required>
                            <option value="">-- Pilih Mobil --</option>
                            <?php foreach ($mobilTersedia as $m): ?>
                                <option value="<?= $m['id_mobil'] ?>">
                                    <?= htmlspecialchars($m['mobil']) ?> - <?= htmlspecialchars($m['plat_nomor']) ?> (<?= formatRupiah($m['harga_sewa']) ?>/hr)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tanggal Sewa</label>
                        <input type="date" name="tgl_sewa" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Hari</label>
                        <input type="number" name="lama_sewa" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="tambah_transaksi" class="btn btn-amber w-100">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi (Full Width) -->
        <div class="bento-box">
            <div class="bento-header">
                <span>Riwayat Transaksi</span>
                <span class="text-muted small fw-normal"><?= count($transaksiList) ?> data</span>
            </div>
            <div class="table-responsive">
                <table class="table table-cockpit">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Penyewa</th>
                            <th>Mobil</th>
                            <th>Pelat Nomor</th>
                            <th>Tanggal & Durasi</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksiList)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($transaksiList as $t): ?>
                            <tr>
                                <td class="text-muted"><?= $no++ ?>.</td>
                                <td class="fw-medium"><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                                <td><?= htmlspecialchars($t['nama_mobil']) ?></td>
                                <td><span class="plate-chassis"><?= htmlspecialchars($t['plat_nomor']) ?></span></td>
                                <td>
                                    <span><?= $t['tgl_sewa'] ?></span>
                                    <span class="text-muted small d-block"><?= $t['lama_sewa'] ?> hari</span>
                                </td>
                                <td class="fw-semibold"><?= formatRupiah($t['total_biaya_hitung']) ?></td>
                                <td>
                                    <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                        <span class="signal-pill signal-amber">Berjalan</span>
                                    <?php else: ?>
                                        <span class="signal-pill signal-ready">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                        <a href="?selesai=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-outline-success rounded-3 me-1" onclick="return confirm('Tandai sewa ini sudah selesai?')">Selesai</a>
                                    <?php endif; ?>
                                    <a href="?hapus=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>