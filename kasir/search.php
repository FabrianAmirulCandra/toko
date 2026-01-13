<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../koneksi.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';

$sql = "SELECT produk.*, kategori.kategori_name 
        FROM produk 
        JOIN kategori ON produk.kategori_id = kategori.id
        WHERE produk.produk_name LIKE :q OR kategori.kategori_name LIKE :q";
$stmt = $koneksi->prepare($sql);
$stmt->execute([':q' => "%$q%"]);
$hasil = $stmt->fetchAll();

if ($hasil) {
    foreach ($hasil as $p) {
        echo '
        <div class="col-md-3">
          <div class="card">
            <img src="../img/'.$p['image_produk'].'" class="card-img-top" alt="'.$p['produk_name'].'">
            <div class="card-body">
              <p class="card-text">'.$p['produk_name'].'</p>
              <h6 class="fw-bold text-primary">Kategori: '.$p['kategori_name'].'</h6>
              <a href="keranjang.php?add='.$p['id'].'" class="btn btn-keranjang text-white w-100">
              🛒 Tambah ke Keranjang
            </a>
              </div>
          </div>
        </div>';
    }
} else {
    echo "<div class='alert alert-warning'>Produk tidak ditemukan.</div>";
}
