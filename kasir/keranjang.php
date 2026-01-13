<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../koneksi.php';
include 'navbar.php';

/* =========================
   INIT CART
========================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =========================
   TAMBAH KE KERANJANG (GET)
========================= */
if (isset($_GET['add'])) {
    $id = (int) $_GET['add'];

    $stmt = $koneksi->prepare("
        SELECT id, produk_name, harga, image_produk 
        FROM produk 
        WHERE id = :id
    ");
    $stmt->execute(['id' => $id]);
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produk) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                'nama'  => $produk['produk_name'],
                'harga' => $produk['harga'],
                'qty'   => 1,
                'image' => $produk['image_produk']
            ];
        }
    }

    header("Location: keranjang.php");
    exit;
}

/* =========================
   UPDATE QTY / HAPUS (POST)
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];

    if (isset($_POST['plus'])) {
        $_SESSION['cart'][$id]['qty']++;
    }

    if (isset($_POST['minus'])) {
        $_SESSION['cart'][$id]['qty']--;
        if ($_SESSION['cart'][$id]['qty'] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }

    if (isset($_POST['hapus'])) {
        unset($_SESSION['cart'][$id]);
    }

    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kasir - Keranjang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f6f6fb;
}

.app-wrapper {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 240px;
    background: #ffffff;
    border-right: 1px solid #e5e5e5;
    padding: 20px 15px;
}

.sidebar a {
    display: block;
    padding: 10px 12px;
    border-radius: 8px;
    color: #333;
    text-decoration: none;
    margin-bottom: 6px;
    font-weight: 500;
}

.sidebar a.active,
.sidebar a:hover {
    background: #6A5ACD;
    color: #fff;
}

.content {
    flex: 1;
    padding: 24px;
}

.qty-btn {
    width: 32px;
    height: 32px;
    padding: 0;
}

.total-box {
    background: #6A5ACD;
    color: white;
    border-radius: 14px;
}
</style>
</head>

<body>

<div class="app-wrapper">

<!-- SIDEBAR -->
<aside class="sidebar">
    <a href="index.php">Produk</a>
    <a href="keranjang.php" class="active">Keranjang</a>
    <a href="transaksi.php">Transaksi</a>
</aside>

<!-- CONTENT -->
<main class="content">

<h4 class="mb-4">Keranjang Belanja</h4>

<?php if (!empty($_SESSION['cart'])): ?>

<div class="row">
    <div class="col-lg-8">
        <table class="table bg-white shadow-sm align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th width="160">Qty</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php
            $grand = 0;
            foreach ($_SESSION['cart'] as $id => $item):
                $total = $item['harga'] * $item['qty'];
                $grand += $total;

                $imgPath = !empty($item['image'])
                    ? '../img/' . htmlspecialchars($item['image'])
                    : '../img/no-image.png';
            ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img
                                src="<?= $imgPath; ?>"
                                style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
                                onerror="this.src='../img/no-image.png'"
                            >
                            <div class="fw-semibold">
                                <?= htmlspecialchars($item['nama']); ?>
                            </div>
                        </div>
                    </td>
                    <td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button name="minus" class="btn btn-outline-secondary qty-btn">−</button>
                            <div class="px-2"><?= $item['qty']; ?></div>
                            <button name="plus" class="btn btn-outline-secondary qty-btn">+</button>
                        </form>
                    </td>
                    <td>Rp <?= number_format($total,0,',','.'); ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button name="hapus" class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="col-lg-4">
        <div class="p-4 total-box shadow">
            <h6>Total Bayar</h6>
            <h3 class="fw-bold">
                Rp <?= number_format($grand,0,',','.'); ?>
            </h3>

            <div class="d-grid gap-2 mt-3">
                <a href="checkout.php" class="btn btn-light fw-bold">
                    Proses Pembayaran
                </a>
                <a href="index.php" class="btn btn-outline-light">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
</div>

<?php else: ?>

<div class="alert alert-warning">
    Keranjang masih kosong.
</div>
<a href="index.php" class="btn btn-primary">
    Kembali ke Produk
</a>

<?php endif; ?>

</main>
</div>

</body>
</html>
