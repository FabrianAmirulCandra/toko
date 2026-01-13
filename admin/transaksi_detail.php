<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: transaksi.php");
    exit;
}

// ================= TRANSAKSI =================
$stmt = $koneksi->prepare("SELECT * FROM transaksi WHERE id = :id");
$stmt->execute([':id' => $id]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    die("Transaksi tidak ditemukan");
}

// ================= DETAIL =================
$stmtDetail = $koneksi->prepare("
    SELECT * FROM transaksi_detail
    WHERE transaksi_id = :id
");
$stmtDetail->execute([':id' => $id]);
$items = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f6f6fb; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<h4 class="mb-3">🧾 Detail Transaksi #<?= $transaksi['id'] ?></h4>

<div class="card shadow-sm mb-4">
<div class="card-body">
    <p><strong>Nama:</strong> <?= htmlspecialchars($transaksi['nama']) ?></p>
    <p><strong>Metode:</strong> <?= htmlspecialchars($transaksi['metode']) ?></p>
    <p><strong>Tanggal:</strong> <?= $transaksi['tanggal'] ?></p>
    <p><strong>Total:</strong>
       Rp <?= number_format($transaksi['total'],0,',','.') ?>
    </p>
</div>
</div>

<div class="table-responsive">
<table class="table table-bordered bg-white shadow-sm">
<thead class="table-light">
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach ($items as $i): ?>
<tr>
    <td><?= htmlspecialchars($i['produk_nama']) ?></td>
    <td>Rp <?= number_format($i['harga'],0,',','.') ?></td>
    <td><?= $i['qty'] ?></td>
    <td>Rp <?= number_format($i['subtotal'],0,',','.') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<a href="transaksi.php" class="btn btn-secondary mt-3">
    ← Kembali
</a>

</div>
</body>
</html>
