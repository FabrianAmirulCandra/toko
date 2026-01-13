<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'kasir') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../koneksi.php';

// =========================
// VALIDASI ID
// =========================
$id = $_GET['id'] ?? '';
if ($id === '' || !is_numeric($id)) {
    die("ID transaksi tidak valid.");
}

// =========================
// AMBIL TRANSAKSI
// =========================
$stmt = $koneksi->prepare("
    SELECT *
    FROM transaksi
    WHERE id = :id
");
$stmt->execute(['id' => $id]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

// =========================
// AMBIL DETAIL TRANSAKSI
// =========================
$stmtDetail = $koneksi->prepare("
    SELECT *
    FROM transaksi_detail
    WHERE transaksi_id = :id
");
$stmtDetail->execute(['id' => $id]);
$items = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Struk</title>

<style>
body {
    font-family: monospace;
    background: #fff;
}
.struk {
    width: 300px;
    margin: auto;
}
.center {
    text-align: center;
}
.line {
    border-top: 1px dashed #000;
    margin: 8px 0;
}
table {
    width: 100%;
    border-collapse: collapse;
}
td {
    padding: 2px 0;
    vertical-align: top;
}
.total {
    font-weight: bold;
}
@media print {
    body { margin: 0; }
}
</style>
</head>

<body onload="window.print()">

<div class="struk">

    <div class="center">
        <strong>KASIR TOKO</strong><br>
        Jl. Temanggung No. 123
    </div>

    <div class="line"></div>

    Tanggal : <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])); ?><br>
    Kasir   : Admin

    <div class="line"></div>

    <table>
        <?php foreach ($items as $item): ?>
        <tr>
            <td colspan="2"><?= htmlspecialchars($item['produk_nama']); ?></td>
        </tr>
        <tr>
            <td><?= $item['qty']; ?> x <?= number_format($item['harga'],0,',','.'); ?></td>
            <td style="text-align:right">
                <?= number_format($item['subtotal'],0,',','.'); ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>

    <table>
        <tr class="total">
            <td>Total</td>
            <td style="text-align:right">
                Rp <?= number_format($transaksi['total'],0,',','.'); ?>
            </td>
        </tr>
    </table>

    <div class="line"></div>

    Pembayaran : <?= htmlspecialchars($transaksi['metode']); ?>

    <div class="line"></div>

    <div class="center">
        TERIMA KASIH<br>
        BARANG YANG SUDAH DIBELI<br>
        TIDAK DAPAT DIKEMBALIKAN
    </div>

</div>

</body>
</html>
