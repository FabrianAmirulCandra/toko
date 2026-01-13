<?php
session_start();
require_once '../koneksi.php';
include 'navbar.php';

/* =========================
   VALIDASI KERANJANG
========================= */
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kasir - Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f6f6fb;
}

.checkout-wrapper {
    max-width: 1100px;
    margin: 30px auto;
}

.card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}

.card-header {
    background: #6A5ACD;
    color: white;
    font-weight: 600;
    border-radius: 14px 14px 0 0;
}

.total-box {
    background: #6A5ACD;
    color: white;
    border-radius: 14px;
}

.btn-primary-custom {
    background: #6A5ACD;
    border: none;
}

.btn-primary-custom:hover {
    background: #483D8B;
}
</style>
</head>

<body>

<div class="checkout-wrapper">

<h4 class="mb-4">Checkout & Pembayaran</h4>

<div class="row g-4">

<!-- RINGKASAN -->
<div class="col-lg-7">
    <div class="card">
        <div class="card-header">
            Ringkasan Belanja
        </div>
        <div class="card-body p-0">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $grand = 0;
                foreach ($_SESSION['cart'] as $item):
                    $total = $item['harga'] * $item['qty'];
                    $grand += $total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama']); ?></td>
                        <td><?= $item['qty']; ?></td>
                        <td class="text-end">
                            Rp <?= number_format($total,0,',','.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2">Total Bayar</td>
                        <td class="text-end">
                            Rp <?= number_format($grand,0,',','.'); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- FORM PEMBELI -->
<div class="col-lg-5">
    <div class="card">
        <div class="card-header">
            Data Pembeli
        </div>
        <div class="card-body">
            <form action="proses_checkout.php" method="post">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="telepon" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode" class="form-select" required>
                        <option value="">Pilih Metode</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="COD">COD</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-custom text-white fw-semibold">
                        Konfirmasi & Bayar
                    </button>
                    <a href="keranjang.php" class="btn btn-outline-secondary">
                        Kembali ke Keranjang
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
