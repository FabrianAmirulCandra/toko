<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../koneksi.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Produk</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f6f6fb;
    }

    /* ===== Layout ===== */
    .app-wrapper {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 240px;
      background: #ffffff;
      border-right: 1px solid #e5e5e5;
      padding: 20px 15px;
    }

    .sidebar h6 {
      font-size: 0.75rem;
      color: #888;
      margin-bottom: 10px;
      text-transform: uppercase;
    }

    .sidebar a {
      display: block;
      padding: 10px 12px;
      border-radius: 8px;
      color: #333;
      text-decoration: none;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .sidebar a.active,
    .sidebar a:hover {
      background: #6A5ACD;
      color: #fff;
    }

    /* Content */
    .content {
      flex: 1;
      padding: 20px 24px;
    }

    /* Search */
    #searchInput {
      border-radius: 14px;
      padding: 12px 18px;
      border: 1.5px solid #d3cce3;
    }

    #searchInput:focus {
      border-color: #6A5ACD;
      box-shadow: 0 0 0 0.15rem rgba(106,90,205,.25);
      outline: none;
    }

    /* Card produk */
    .card {
      border: none;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      transition: 0.25s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 28px rgba(106,90,205,0.25);
    }

    .card-img-top {
      height: 180px;
      object-fit: cover;
    }

    .product-name {
      font-size: 0.95rem;
      font-weight: 600;
    }

    .product-category {
      font-size: 0.75rem;
      color: #888;
    }

    .product-price {
      font-size: 1.05rem;
      font-weight: 700;
      color: #6A5ACD;
    }

    .btn-keranjang {
      border-radius: 10px;
      font-size: 0.85rem;
      background: #6A5ACD;
      border: none;
    }

    .btn-keranjang:hover {
      background: #483D8B;
    }
  </style>
</head>
<body>

<div class="app-wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <h6>Kasir</h6>
    <a href="#" class="active">Produk</a>
    <a href="keranjang.php">Keranjang</a>
    <a href="transaksi.php">Transaksi</a>


  </aside>

  <!-- CONTENT -->
  <main class="content">

    <!-- Search -->
    <div class="mb-4">
      <input type="text" id="searchInput" class="form-control"
             placeholder="Cari produk berdasarkan nama atau kategori">
    </div>

    <!-- Produk -->
    <div id="searchResult" class="row g-4">
      <?php
      $sql = "SELECT produk.*, kategori.kategori_name 
              FROM produk 
              JOIN kategori ON produk.kategori_id = kategori.id";
      $stmt = $koneksi->prepare($sql);
      $stmt->execute();
      $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

      foreach ($produk as $p):
        $gambar = !empty($p['image_produk'])
          ? '../img/' . htmlspecialchars($p['image_produk'])
          : '../img/no-image.png';
      ?>
        <div class="col-xl-3 col-lg-4 col-md-6">
          <div class="card h-100">
            <img src="<?= $gambar; ?>" class="card-img-top">

            <div class="card-body">
              <div class="product-name"><?= htmlspecialchars($p['produk_name']); ?></div>
              <div class="product-category"><?= htmlspecialchars($p['kategori_name']); ?></div>
              <div class="product-price mb-2">
                Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
              </div>

              <a href="keranjang.php?add=<?= $p['id']; ?>"
                 class="btn btn-keranjang text-white w-100">
                Tambah ke Keranjang
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const searchResult = document.getElementById("searchResult");

searchInput.addEventListener("keyup", function () {
  fetch("search.php?q=" + encodeURIComponent(this.value))
    .then(res => res.text())
    .then(html => searchResult.innerHTML = html);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
