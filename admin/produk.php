<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT produk.*, kategori.kategori_name
        FROM produk
        JOIN kategori ON produk.kategori_id = kategori.id
        ORDER BY produk.id DESC";
$stmt = $koneksi->prepare($sql);
$stmt->execute();
$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin - Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#f6f6fb;
}

.app {
    display:flex;
    min-height:100vh;
}

/* Sidebar */
.sidebar {
    width:260px;
    background:#fff;
    border-right:1px solid #e5e5e5;
    padding:20px;
    display:flex;
    flex-direction:column;
}

.brand {
    font-weight:700;
    font-size:1.1rem;
    color:#6A5ACD;
}

.role {
    font-size:.75rem;
    color:#777;
}

.menu a {
    display:block;
    padding:10px 14px;
    border-radius:10px;
    text-decoration:none;
    color:#333;
    font-weight:500;
    margin-bottom:6px;
}

.menu a.active,
.menu a:hover {
    background:#6A5ACD;
    color:#fff;
}

.logout {
    margin-top:auto;
}

.logout a {
    display:block;
    padding:10px;
    border-radius:10px;
    background:#dc3545;
    color:#fff;
    text-align:center;
    text-decoration:none;
    font-size:.85rem;
}

.logout a:hover {
    background:#bb2d3b;
}

/* Content */
.content {
    flex:1;
    padding:28px;
}

.card {
    border:none;
    border-radius:16px;
    box-shadow:0 10px 26px rgba(0,0,0,.08);
}

.table th {
    font-size:.8rem;
    text-transform:uppercase;
    color:#666;
}

.table td {
    vertical-align:middle;
}

.product-img {
    width:56px;
    height:56px;
    object-fit:cover;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,.15);
}
</style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="mb-4">
            <div class="brand">TOKO APP</div>
            <div class="role">Administrator</div>
        </div>

        <div class="menu">
            <a href="admin.php">Dashboard</a>
            <a href="produk.php" class="active">Produk</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </div>

        <div class="logout">
            <a href="../logout.php">Logout</a>
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Data Produk</h4>
            <a href="tambah.php" class="btn btn-primary btn-sm">
                + Tambah Produk
            </a>
        </div>

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($produk): ?>
                        <?php $no=1; foreach ($produk as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($p['produk_name']) ?></td>
                            <td><?= htmlspecialchars($p['kategori_name']) ?></td>
                            <td>
                                Rp <?= number_format($p['harga'],0,',','.') ?>
                            </td>
                            <td>
                                <img src="../img/<?= htmlspecialchars($p['image_produk']) ?>"
                                     class="product-img">
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $p['id'] ?>"
                                   class="btn btn-warning btn-sm">
                                   Edit
                                </a>
                                <a href="hapus.php?id=<?= $p['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus produk ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada produk
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</body>
</html>
