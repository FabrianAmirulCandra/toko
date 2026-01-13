<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../koneksi.php';
include 'navbar.php';

// Ambil semua transaksi
$stmt = $koneksi->query("
    SELECT id, tanggal, nama, metode, total
    FROM transaksi
    ORDER BY tanggal DESC
");
$transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kasir - Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f6f6fb; }
.app-wrapper { display:flex; min-height:100vh; }
.sidebar {
    width:240px;
    background:#fff;
    border-right:1px solid #e5e5e5;
    padding:20px 15px;
}
.sidebar a {
    display:block;
    padding:10px 12px;
    border-radius:8px;
    color:#333;
    text-decoration:none;
    margin-bottom:6px;
    font-weight:500;
}
.sidebar a.active,
.sidebar a:hover {
    background:#6A5ACD;
    color:#fff;
}
.content { flex:1; padding:24px; }
.badge-purple { background:#6A5ACD; }
</style>
</head>

<body>
<div class="app-wrapper">

<aside class="sidebar">
    <a href="index.php">Produk</a>
    <a href="keranjang.php">Keranjang</a>
    <a href="transaksi.php" class="active">Transaksi</a>
</aside>

<main class="content">
<h4 class="mb-4">Riwayat Transaksi</h4>

<?php if ($transaksi): ?>
<div class="table-responsive">
<table class="table table-bordered bg-white shadow-sm align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Nama Pembeli</th>
            <th>Metode</th>
            <th>Total</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t['id']; ?></td>
            <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
            <td><?= htmlspecialchars($t['nama']); ?></td>
            <td>
                <span class="badge badge-purple">
                    <?= htmlspecialchars($t['metode']); ?>
                </span>
            </td>
            <td>Rp <?= number_format($t['total'],0,',','.'); ?></td>
            <td>
                <a href="transaksi_detail.php?id=<?= $t['id']; ?>"
                   class="btn btn-sm btn-outline-primary">
                   Detail
                </a>
                <a href="cetak.php?id=<?= $t['id']; ?>"
                   target="_blank"
                   class="btn btn-sm btn-outline-success">
                   Cetak
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php else: ?>
<div class="alert alert-warning">Belum ada transaksi.</div>
<?php endif; ?>

</main>
</div>
</body>
</html>
