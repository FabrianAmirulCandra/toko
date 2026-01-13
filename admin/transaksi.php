<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';

// ================= FILTER TANGGAL =================
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$where = "";
$params = [];

if ($from && $to) {
    $where = "WHERE DATE(tanggal) BETWEEN :from AND :to";
    $params = [
        ':from' => $from,
        ':to'   => $to
    ];
}

// ================= QUERY TRANSAKSI =================
$sql = "SELECT * FROM transaksi $where ORDER BY tanggal DESC";
$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ================= HITUNG TOTAL =================
$totalOmzet = 0;
foreach ($transaksi as $t) {
    $totalOmzet += $t['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f6f6fb; }
.card-summary {
    background:#6A5ACD;
    color:#fff;
    border-radius:14px;
}
</style>
</head>
<body>

<div class="container mt-4">

<h4 class="mb-3">📊 Data Transaksi</h4>

<!-- FILTER -->
<form method="get" class="row g-2 mb-4">
    <div class="col-md-3">
        <input type="date" name="from" value="<?= $from ?>" class="form-control">
    </div>
    <div class="col-md-3">
        <input type="date" name="to" value="<?= $to ?>" class="form-control">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<!-- SUMMARY -->
<div class="card card-summary mb-4 shadow-sm">
    <div class="card-body">
        <strong>Total Omzet:</strong>
        <h3 class="mb-0">Rp <?= number_format($totalOmzet,0,',','.') ?></h3>
    </div>
</div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered bg-white shadow-sm align-middle">
<thead class="table-light text-center">
<tr>
    <th>ID</th>
    <th>Tanggal</th>
    <th>Nama</th>
    <th>Metode</th>
    <th>Total</th>
    <th width="180">Aksi</th>
</tr>
</thead>
<tbody>
<?php if ($transaksi): foreach ($transaksi as $t): ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
    <td><?= htmlspecialchars($t['nama']) ?></td>
    <td><?= htmlspecialchars($t['metode']) ?></td>
    <td>Rp <?= number_format($t['total'],0,',','.') ?></td>
    <td class="text-center">
        <a href="transaksi_detail.php?id=<?= $t['id'] ?>"
           class="btn btn-sm btn-outline-primary">
           Detail
        </a>
        <a href="../cetak.php?id=<?= $t['id'] ?>"
           target="_blank"
           class="btn btn-sm btn-outline-success">
           Cetak
        </a>
    </td>
</tr>
<?php endforeach; else: ?>
<tr>
    <td colspan="6" class="text-center text-muted">
        Tidak ada transaksi
    </td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

<div class="d-flex justify-content-between mt-4">
    <a href="admin.php" class="btn btn-secondary">
        ← Kembali ke Halaman
    </a>
</div>


</div>
</body>
</html>
