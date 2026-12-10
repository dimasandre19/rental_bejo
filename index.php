<?php
require 'config/auth.php';
require 'config/database.php';

// CREATE TRANSAKSI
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

// UPDATE SELESAIKAN TRANSAKSI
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

// DELETE TRANSAKSI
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
    ORDER BY t.id_transaksi DESC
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
    <title>Dashboard - Rental Bejo</title>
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
                <a class="nav-link active" href="index.php"><i class="bi bi-grid-1x2 me-1"></i> Dashboard</a>
                <a class="nav-link" href="mobil.php"><i class="bi bi-car-front me-1"></i> Armada Mobil</a>
                <a class="nav-link" href="penyewa.php"><i class="bi bi-people me-1"></i> Data Penyewa</a>
            </div>
            <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold" onclick="return confirm('Keluar dari sistem?')">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="page-hero">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></h3>
            <p class="text-white-50 mb-0 small">Pantau ketersediaan armada dan kelola transaksi penyewaan kendaraan secara real-time.</p>
        </div>
        <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-50 text-white px-3 py-2 rounded-pill">
            <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
        </span>
    </div>
</div>

<div class="container pb-5">
    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="kpi-card">
                <div>
                    <div class="text-muted small fw-semibold">Total Armada</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= $totalMobil ?> <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-car-front-fill"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div>
                    <div class="text-muted small fw-semibold">Siap Disewa</div>
                    <h3 class="fw-bold text-success mb-0 mt-1"><?= $mobilReady ?> <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle-fill"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div>
                    <div class="text-muted small fw-semibold">Total Penyewa</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= $totalPenyewa ?> <span class="fs-6 fw-normal text-muted">Orang</span></h3>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div>
                    <div class="text-muted small fw-semibold">Sewa Berjalan</div>
                    <h3 class="fw-bold text-warning mb-0 mt-1"><?= $trxAktif ?> <span class="fs-6 fw-normal text-muted">Aktif</span></h3>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-history"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Form Transaksi -->
        <div class="col-lg-4">
            <div class="panel-card">
                <div class="panel-header">
                    <span><i class="bi bi-plus-circle-fill text-primary me-2"></i>Buat Transaksi Sewa</span>
                </div>
                <div class="panel-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Pilih Penyewa</label>
                            <select name="id_penyewa" class="form-select" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php foreach ($penyewaList as $p): ?>
                                    <option value="<?= $p['id_penyewa'] ?>"><?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih Armada (Tersedia)</label>
                            <select name="id_mobil" class="form-select" required>
                                <option value="">-- Pilih Mobil Ready --</option>
                                <?php foreach ($mobilTersedia as $m): ?>
                                    <option value="<?= $m['id_mobil'] ?>">
                                        <?= htmlspecialchars($m['mobil']) ?> • <?= htmlspecialchars($m['plat_nomor']) ?> (<?= formatRupiah($m['harga_sewa']) ?>/hr)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-7">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tgl_sewa" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label">Durasi (Hari)</label>
                                <input type="number" name="lama_sewa" class="form-control" min="1" value="1" required>
                            </div>
                        </div>
                        <button type="submit" name="tambah_transaksi" class="btn btn-brand w-100">
                            <i class="bi bi-check2-circle me-1"></i> Proses Peminjaman
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat -->
        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-header">
                    <span><i class="bi bi-receipt-cutoff text-primary me-2"></i>Riwayat Transaksi Rental</span>
                    <span class="badge bg-light text-dark border"><?= count($transaksiList) ?> Transaksi</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Penyewa</th>
                                <th>Armada</th>
                                <th>Tgl & Durasi</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transaksiList)): ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($transaksiList as $t): ?>
                                <tr>
                                    <td class="text-muted fw-semibold">#<?= $t['id_transaksi'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($t['nama_mobil']) ?></div>
                                        <span class="plate-tag mt-1"><?= htmlspecialchars($t['plat_nomor']) ?></span>
                                    </td>
                                    <td>
                                        <div><?= $t['tgl_sewa'] ?></div>
                                        <small class="text-muted"><?= $t['lama_sewa'] ?> Hari</small>
                                    </td>
                                    <td class="fw-bold text-primary"><?= formatRupiah($t['total_biaya_hitung']) ?></td>
                                    <td>
                                        <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                            <span class="pill-status pill-running"><span class="dot"></span> Berjalan</span>
                                        <?php else: ?>
                                            <span class="pill-status pill-ready"><span class="dot"></span> Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                            <a href="?selesai=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-success fw-semibold rounded-3" onclick="return confirm('Selesaikan sewa dan kembalikan unit mobil?')">
                                                <i class="bi bi-check-lg"></i> Selesai
                                            </a>
                                        <?php endif; ?>
                                        <a href="?hapus=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus riwayat transaksi ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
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
</div>

</body>
</html>