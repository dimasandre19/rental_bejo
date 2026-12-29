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
    <title>Transaksi - Rental si Bejo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<header class="app-navbar">
    <div class="d-flex align-items-center">
        <a href="index.php" class="app-brand">Rental si Bejo</a>
        <nav class="app-nav">
            <a href="index.php" class="active">Transaksi</a>
            <a href="mobil.php">Data Mobil</a>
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
        <h1>Transaksi Sewa Mobil</h1>
        <div class="summary-inline">
            <span>Mobil: <strong><?= $totalMobil ?></strong> (<?= $mobilReady ?> tersedia)</span>
            <span>|</span>
            <span>Penyewa: <strong><?= $totalPenyewa ?></strong></span>
            <span>|</span>
            <span>Sewa Aktif: <strong><?= $trxAktif ?></strong></span>
        </div>
    </div>

    <!-- Form Tambah Transaksi -->
    <div class="panel">
        <div class="panel-head">Input Transaksi Baru</div>
        <div class="panel-body">
            <form method="POST" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Penyewa</label>
                    <select name="id_penyewa" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach ($penyewaList as $p): ?>
                            <option value="<?= $p['id_penyewa'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mobil (Tersedia)</label>
                    <select name="id_mobil" class="form-select" required>
                        <option value="">-- Pilih --</option>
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
                    <button type="submit" name="tambah_transaksi" class="btn btn-flat w-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="panel">
        <div class="panel-head">
            <span>Daftar Transaksi</span>
            <span class="text-muted fw-normal" style="font-size: 12.5px;">Total: <?= count($transaksiList) ?> baris</span>
        </div>
        <div class="table-responsive">
            <table class="table-plain">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Penyewa</th>
                        <th>Mobil</th>
                        <th>Plat Nomor</th>
                        <th>Tanggal</th>
                        <th>Lama</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksiList)): ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($transaksiList as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                            <td><?= htmlspecialchars($t['nama_mobil']) ?></td>
                            <td><span class="plat-text"><?= htmlspecialchars($t['plat_nomor']) ?></span></td>
                            <td><?= $t['tgl_sewa'] ?></td>
                            <td><?= $t['lama_sewa'] ?> hari</td>
                            <td class="fw-semibold"><?= formatRupiah($t['total_biaya_hitung']) ?></td>
                            <td>
                                <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                    <span class="status-tag tag-yellow">Berjalan</span>
                                <?php else: ?>
                                    <span class="status-tag tag-green">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($t['status_transaksi'] == 'Berjalan'): ?>
                                    <a href="?selesai=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-outline-success py-0 px-2 me-1" style="border-radius: 3px;" onclick="return confirm('Tandai sewa ini selesai?')">Selesai</a>
                                <?php endif; ?>
                                <a href="?hapus=<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="border-radius: 3px;" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>