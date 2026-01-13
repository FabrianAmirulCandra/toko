<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "
SELECT k.id, k.kategori_name, COUNT(p.id) AS total_produk
FROM kategori k
LEFT JOIN produk p ON p.kategori_id = k.id
GROUP BY k.id
ORDER BY k.kategori_name
";
$data = $koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f6f6fb; }

.app { display:flex; min-height:100vh; }

.sidebar {
    width:260px;
    background:#fff;
    border-right:1px solid #e5e5e5;
    padding:20px;
    display:flex;
    flex-direction:column;
}

.menu a {
    display:block;
    padding:10px 14px;
    border-radius:10px;
    color:#333;
    text-decoration:none;
    margin-bottom:6px;
    font-weight:500;
}

.menu a.active,
.menu a:hover {
    background:#6A5ACD;
    color:#fff;
}

.content { flex:1; padding:32px; }

.card {
    border:none;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}
</style>
</head>

<body>

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h5 class="mb-4">ADMIN PANEL</h5>
    <div class="menu">
        <a href="admin.php">Dashboard</a>
        <a href="produk.php">Produk</a>
        <a href="kategori.php" class="active">Kategori</a>
        <a href="transaksi.php">Transaksi</a>
    </div>

    <div class="mt-auto">
        <a href="../logout.php" class="btn btn-danger w-100 btn-sm">Logout</a>
    </div>
</aside>

<!-- CONTENT -->
<main class="content">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Manajemen Kategori</h4>
    <a href="kategori_tambah.php" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
</div>

<div class="card p-4">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Total Produk</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['kategori_name']) ?></td>
                <td>
                    <span class="badge bg-secondary">
                        <?= $row['total_produk'] ?> produk
                    </span>
                </td>
                <td>
                    <a href="kategori_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="kategori_hapus.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Hapus kategori ini?')"
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</main>
</div>

</body>
</html>
