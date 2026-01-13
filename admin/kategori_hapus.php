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

/**
 * CEK APAKAH KATEGORI MASIH DIPAKAI PRODUK
 */
$cek = $koneksi->prepare(
    "SELECT COUNT(*) FROM produk WHERE kategori_id = :id"
);
$cek->execute(['id' => $id]);
$jumlahProduk = $cek->fetchColumn();

if ($jumlahProduk > 0) {
    header("Location: kategori.php?error=digunakan");
    exit;
}

/**
 * HAPUS KATEGORI
 */
$hapus = $koneksi->prepare(
    "DELETE FROM kategori WHERE id = :id"
);
$hapus->execute(['id' => $id]);

header("Location: kategori.php?deleted=1");
exit;
