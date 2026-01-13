<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$totalProduk    = $koneksi->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalKategori  = $koneksi->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalTransaksi = $koneksi->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
$totalOmzet     = $koneksi->query("SELECT COALESCE(SUM(total),0) FROM transaksi")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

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

.stat-card {
    border:none;
    border-radius:16px;
    box-shadow:0 8px 22px rgba(0,0,0,.08);
}

.stat-card h6 {
    font-size:.75rem;
    color:#777;
}

.stat-card h3 {
    font-weight:700;
    color:#6A5ACD;
}
</style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="mb-4">
            <div class="brand">KasirApp</div>
            <div class="role">Administrator</div>
        </div>

        <div class="menu">
            <a href="index.php" class="active">Dashboard</a>
            <a href="produk.php">Produk</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </div>

        <div class="logout">
            <a href="../auth/logout.php">Logout</a>
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="content">

        <h4 class="mb-4">Dashboard</h4>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <h6>Produk</h6>
                    <h3><?= $totalProduk ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <h6>Kategori</h6>
                    <h3><?= $totalKategori ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <h6>Transaksi</h6>
                    <h3><?= $totalTransaksi ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <h6>Omzet</h6>
                    <h3>Rp <?= number_format($totalOmzet,0,',','.') ?></h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h6>Kelola Produk</h6>
                        <a href="produk.php" class="btn btn-primary btn-sm w-100">Buka</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h6>Kelola Kategori</h6>
                        <a href="kategori.php" class="btn btn-primary btn-sm w-100">Buka</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h6>Laporan</h6>
                        <a href="transaksi.php" class="btn btn-primary btn-sm w-100">Lihat</a>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

</body>
</html>
