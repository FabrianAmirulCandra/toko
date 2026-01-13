<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: auth/login.php");
    exit;
}

require_once '../koneksi.php';

// =========================
// VALIDASI KERANJANG
// =========================
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// =========================
// VALIDASI INPUT
// =========================
$nama    = trim($_POST['nama'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$metode  = trim($_POST['metode'] ?? '');

if ($nama === '' || $alamat === '' || $telepon === '' || $metode === '') {
    header("Location: checkout.php");
    exit;
}

// =========================
// HITUNG TOTAL
// =========================
$grandTotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $grandTotal += $item['harga'] * $item['qty'];
}

try {
    $koneksi->beginTransaction();

    // =========================
    // SIMPAN TRANSAKSI
    // =========================
    $stmt = $koneksi->prepare("
        INSERT INTO transaksi (tanggal, nama, alamat, telepon, metode, total)
        VALUES (NOW(), :nama, :alamat, :telepon, :metode, :total)
    ");
    $stmt->execute([
        'nama'     => $nama,
        'alamat'   => $alamat,
        'telepon'  => $telepon,
        'metode'   => $metode,
        'total'    => $grandTotal
    ]);

    $transaksiId = $koneksi->lastInsertId();

    // =========================
    // SIMPAN DETAIL TRANSAKSI
    // =========================
    $stmtDetail = $koneksi->prepare("
        INSERT INTO transaksi_detail
        (transaksi_id, produk_nama, harga, qty, subtotal)
        VALUES (:tid, :nama, :harga, :qty, :subtotal)
    ");

    foreach ($_SESSION['cart'] as $item) {
        $stmtDetail->execute([
            'tid'      => $transaksiId,
            'nama'     => $item['nama'],
            'harga'    => $item['harga'],
            'qty'      => $item['qty'],
            'subtotal' => $item['harga'] * $item['qty']
        ]);
    }

    $koneksi->commit();

    // =========================
    // SIMPAN UNTUK CETAK
    // =========================
    $_SESSION['last_transaction_id'] = $transaksiId;

    // =========================
    // KOSONGKAN KERANJANG
    // =========================
    unset($_SESSION['cart']);

} catch (Exception $e) {
    $koneksi->rollBack();
    die("Transaksi gagal: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Berhasil</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f6f6fb; }
.box {
    max-width:600px;
    margin:80px auto;
    background:#fff;
    padding:32px;
    border-radius:16px;
    text-align:center;
}
.total {
    font-size:1.6rem;
    font-weight:700;
    color:#6A5ACD;
}
</style>
</head>
<body>

<div class="box shadow">
    <h3>Transaksi Berhasil</h3>
    <p class="text-muted">Data transaksi telah tersimpan</p>

    <div class="mb-3"><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></div>
    <div class="mb-3"><strong>Metode:</strong> <?= htmlspecialchars($metode) ?></div>
    <div class="mb-3">
        <strong>Total:</strong><br>
        <span class="total">Rp <?= number_format($grandTotal,0,',','.') ?></span>
    </div>

    <div class="d-grid gap-2 mt-4">
        <a href="cetak.php?id=<?= $transaksiId ?>" target="_blank"
           class="btn btn-outline-secondary fw-semibold">
            Cetak Struk
        </a>
        <a href="index.php" class="btn btn-primary fw-semibold">
            Transaksi Baru
        </a>
    </div>
</div>

</body>
</html>
