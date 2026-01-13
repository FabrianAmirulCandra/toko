<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kategori.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $koneksi->prepare("SELECT * FROM kategori WHERE id = :id");
$stmt->execute(['id' => $id]);
$kategori = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kategori) {
    header("Location: kategori.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori_name = trim($_POST['kategori_name']);

    if ($kategori_name === '') {
        $error = "Nama kategori tidak boleh kosong";
    } else {
        $update = $koneksi->prepare(
            "UPDATE kategori SET kategori_name = :name WHERE id = :id"
        );
        $update->execute([
            'name' => $kategori_name,
            'id'   => $id
        ]);

        header("Location: kategori.php?updated=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Kategori</title>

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
}

.menu a:hover,
.menu a.active {
    background:#6A5ACD;
    color:#fff;
}

.content {
    flex:1;
    padding:40px;
}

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
        <a href="index.php">Dashboard</a>
        <a href="produk.php">Produk</a>
        <a href="kategori.php" class="active">Kategori</a>
        <a href="transaksi.php">Transaksi</a>
    </div>

    <div class="mt-auto">
        <a href="../logout.php" class="btn btn-danger btn-sm w-100">Logout</a>
    </div>
</aside>

<!-- CONTENT -->
<main class="content">

<h4 class="mb-4">Edit Kategori</h4>

<div class="card p-4" style="max-width:500px">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="kategori_name"
                   value="<?= htmlspecialchars($kategori['kategori_name']) ?>"
                   class="form-control"
                   required>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="kategori.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

</main>
</div>

</body>
</html>
