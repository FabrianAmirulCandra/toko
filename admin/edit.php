<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data produk
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id = :id");
$stmt->execute(['id' => $id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    header("Location: produk.php");
    exit;
}

// Ambil kategori
$kategori = $koneksi->query("SELECT * FROM kategori ORDER BY kategori_name")->fetchAll(PDO::FETCH_ASSOC);

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['produk_name']);
    $kategoriId = (int) $_POST['kategori_id'];
    $harga      = (int) $_POST['harga'];
    $gambar     = $produk['image_produk'];

    if (!empty($_FILES['image_produk']['name'])) {
        $ext = pathinfo($_FILES['image_produk']['name'], PATHINFO_EXTENSION);
        $newName = uniqid('produk_') . '.' . $ext;
        move_uploaded_file($_FILES['image_produk']['tmp_name'], "img/" . $newName);
        $gambar = $newName;
    }

    $update = $koneksi->prepare("
        UPDATE produk SET
            produk_name = :nama,
            kategori_id = :kategori,
            harga = :harga,
            image_produk = :gambar
        WHERE id = :id
    ");
    $update->execute([
        'nama'     => $nama,
        'kategori' => $kategoriId,
        'harga'    => $harga,
        'gambar'   => $gambar,
        'id'       => $id
    ]);

    header("Location: produk.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>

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
    color:#6A5ACD;
}

.menu a {
    display:block;
    padding:10px 14px;
    border-radius:10px;
    text-decoration:none;
    color:#333;
    margin-bottom:6px;
    font-weight:500;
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
    background:#dc3545;
    color:#fff;
    text-align:center;
    border-radius:10px;
    text-decoration:none;
    font-size:.85rem;
}

.logout a:hover {
    background:#bb2d3b;
}

/* Content */
.content {
    flex:1;
    padding:32px;
}

.card {
    border:none;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}

.preview {
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:14px;
    box-shadow:0 6px 14px rgba(0,0,0,.15);
}
</style>
</head>

<body>

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="mb-4">
        <div class="brand">TOKO APP</div>
        <small class="text-muted">Administrator</small>
    </div>

    <div class="menu">
        <a href="index.php">Dashboard</a>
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

<h4 class="mb-4">Edit Produk</h4>

<div class="card p-4">
    <form method="post" enctype="multipart/form-data">

        <div class="row g-4">

            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="produk_name"
                           class="form-control"
                           value="<?= htmlspecialchars($produk['produk_name']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>"
                                <?= $k['id']==$produk['kategori_id']?'selected':'' ?>>
                                <?= htmlspecialchars($k['kategori_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga"
                           class="form-control"
                           value="<?= $produk['harga'] ?>"
                           required>
                </div>
            </div>

            <div class="col-md-4 text-center">
                <label class="form-label d-block">Gambar Produk</label>
                <img src="../img/<?= htmlspecialchars($produk['image_produk']) ?>" class="preview mb-3">
                <input type="file" name="image_produk" class="form-control">
                <small class="text-muted">Kosongkan jika tidak diganti</small>
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="produk.php" class="btn btn-secondary">Batal</a>
        </div>

    </form>
</div>

</main>
</div>

</body>
</html>
