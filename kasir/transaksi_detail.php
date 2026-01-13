<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../koneksi.php';

// =========================
// VALIDASI ID
// =========================
$id = $_GET['id'] ?? '';
if ($id === '' || !is_numeric($id)) {
    header("Location: transaksi.php");
    exit;
}

// =========================
// AMBIL TRANSAKSI
// =========================
$stmt = $koneksi->prepare("
    SELECT *
    FROM transaksi
    WHERE id = :id
");
$stmt->execute(['id' => $id]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

// =========================
// AMBIL DETAIL TRANSAKSI
// =========================
$stmtDetail = $koneksi->prepare("
    SELECT *
    FROM transaksi_detail
    WHERE transaksi_id = :id
");
$stmtDetail->execute(['id' => $id]);
$detail = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f6f6fb; }
.box {
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:24px;
    border-radius:14px;
    box-shadow:0 10px 28px rgba(0,0,0,.1);
}
.total {
    font-size:1.4rem;
    font-weight:700;
    color:#6A5ACD;
}
</style>
</head>

<body>

<div class="box">
    <h4 class="mb-3">Detail Transaksi</h4>

    <!-- INFO TRANSAKSI -->
    <div class="row mb-4">
        <div class="col-md-6">
            <strong>Nama Pembeli</strong><br>
            <?= htmlspecialchars($transaksi['nama']); ?><br><br>

            <strong>Alamat</strong><br>
            <?= nl2br(htmlspecialchars($transaksi['alamat'])); ?><br><br>

            <strong>Telepon</strong><br>
            <?= htmlspecialchars($transaksi['telepon']); ?>
        </div>

        <div class="col-md-6">
            <strong>Tanggal</strong><br>
            <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])); ?><br><br>

            <strong>Metode Pembayaran</strong><br>
            <?= htmlspecialchars($transaksi['metode']); ?>
        </div>
    </div>

    <!-- TABEL PRODUK -->
    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th width="140">Harga</th>
                    <th width="80">Qty</th>
                    <th width="160">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($detail as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['produk_nama']); ?></td>
                    <td>Rp <?= number_format($d['harga'],0,',','.'); ?></td>
                    <td><?= $d['qty']; ?></td>
                    <td>Rp <?= number_format($d['subtotal'],0,',','.'); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- TOTAL -->
    <div class="text-end mb-4">
        <strong>Total Bayar</strong><br>
        <span class="total">
            Rp <?= number_format($transaksi['total'],0,',','.'); ?>
        </span>
    </div>

    <!-- AKSI -->
    <div class="d-flex gap-2">
        <a href="transaksi.php" class="btn btn-secondary">
            Kembali
        </a>
        <a href="cetak.php?id=<?= $transaksi['id']; ?>" 
           target="_blank"
           class="btn btn-success">
           Cetak Struk
        </a>
    </div>
</div>

</body>
</html>
