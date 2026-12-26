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
    <title>Command Center - Rentalinaja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="cockpit-shell">
    <!-- Sidebar Rail -->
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
                <a href="index.php" class="rail-link active"><i class="bi bi-grid-1x2-fill"></i> Command Center</a>
                <a href="mobil.php" class="rail-link"><i class="bi bi-car-front-fill"></i> Garasi Armada</a>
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

    <!-- Main Deck -->
    <main class="main-deck">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Command Center</h3>
                <p class="text-secondary small mb-0">Ringkasan telemetri armada & pencatatan sewa kendaraan.</p>
            </div>
            <span class="signal-pill signal-amber"><span class="pulse-dot"></span> <?= date('d M Y') ?></span>
        </div>

        <!-- Bento KPI Row -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="telemetry-tile">
                    <div class="text-secondary small fw-semibold">TOTAL ARMADA</div>
                    <div class="font-mono fs-3 fw-bold mt-1"><?= $totalMobil ?> <span class="fs-6 text-secondary fw-normal">UNIT</span></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="telemetry-tile emerald">
                    <div class="text-secondary small fw-semibold">SIAP JALAN</div>
                    <div class="font-mono fs-3 fw-bold text-success mt-1"><?= $mobilReady ?> <span class="fs-6 text-secondary fw-normal">UNIT</span></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="telemetry-tile blue">
                    <div class="text-secondary small fw-semibold">PELANGGAN</div>
                    <div class="font-mono fs-3 fw-bold text-info mt-1"><?= $totalPenyewa ?> <span class="fs-6 text-secondary fw-normal">ORANG</span></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="telemetry-tile rose">
                    <div class="text-secondary small fw-semibold">SEWA AKTIF</div>
                    <div class="font-mono fs-3 fw-bold text-warning mt-1"><?= $trxAktif ?> <span class="fs-6 text-secondary fw-normal">KONTRAK</span></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Form Kontrak Sewa -->
            <div class="col-lg-4">
                <div class="bento-box">
                    <div class="bento-header">
                        <span class="fw-bold"><i class="bi bi-key-fill text-warning me-2"></i>Kontrak Sewa Baru</span>
                    </div>
                    <div class="bento-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Pelanggan / Penyewa</label>
                                <select name="id_penyewa" class="form-select" required>
                                    <option value="">-- Pilih Penyewa --</option>
                                    <?php foreach ($penyewaList as $p): ?>
                                        <option value="<?= $p['id_penyewa'] ?>"><?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Unit Tersedia</label>
                                <select name="id_mobil" class="form-select" required>
                                    <option value="">-- Pilih Armada Ready --</option>
                                    <?php foreach ($mobilTersedia as $m): ?>
                                        <option value="<?= $m['id_mobil'] ?>">
                                            <?= htmlspecialchars($m['mobil']) ?> [<?= htmlspecialchars($m['plat_nomor']) ?>] - <?= formatRupiah($m['harga_sewa']) ?>/hr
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
                                    <input type="number" name="lama_sewa" class="form-control font-mono" min="1" value="1" required>
                                </div>
                            </div>
                            <button type="submit" name="tambah_transaksi" class="btn btn-amber w-100">
                                <i class="bi bi-lightning-charge-fill me-1"></i> Terbitkan Sewa
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Log Transaksi -->
            <div class="col-lg-8">
                <div class="bento-box">
                    <div class="bento-header">
                        <span class="fw-bold"><i class="bi bi-activity text-warning me-2"></i>Log Transaksi Rental</span>
                        <span class="font-mono small text-secondary"><?= count($transaksiList) ?> RECORDS</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-cockpit">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Penyewa</th>
                                    <th>Unit & Pelat</th>
                                    <th>Jadwal</th>
                                    <th>Total Biaya</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($transaksiList)): ?>
                                    <tr><td colspan="7" class="text-center py-4 text-secondary">Belum ada catatan transaksi.</td></tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($transaksiList as $t): ?>
                                    <tr>
                                        <td class="font-mono text-secondary"><?= $no++ ?>.</td>
                                        <td class="fw-semibold"><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                                        <td>
                                            <div class="fw-semibold mb-1"><?= htmlspecialchars($t['nama_mobil']) ?></div>
                                            <span class="plate-chassis"><?= htmlspecialchars($t['plat_nomor']) ?></span>
                                        </td>
                                        <td>
                                            <div class="font-mono small"><?= $t['tgl_sewa'] ?></div>
                                            <small class="text-secondary"><?= $t['lama_sewa'] ?> Hari</small>
                                        </td>
                                        <td class="font-mono fw-bold text-warning"><?= formatRupiah($t['total_biaya_hitung']) ?></td>
                                        <td>
                                            <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                                <span class="signal-pill signal-amber"><span class="pulse-dot"></span> BERJALAN</span>
                                            <?php else: ?>
                                                <span class="signal-pill signal-ready"><span class="pulse-dot"></span> SELESAI</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                                <a href="?selesai=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-success fw-semibold rounded-3" onclick="return confirm('Unit sudah kembali dan sewa selesai?')">
                                                    <i class="bi bi-check2"></i> Selesai
                                                </a>
                                            <?php endif; ?>
                                            <a href="?hapus=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Hapus log transaksi ini?')">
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
    </main>
</div>

</body>
</html>