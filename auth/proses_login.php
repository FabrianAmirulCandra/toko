<?php
session_start();
require_once '../koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = $koneksi->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
$stmt->execute(['u' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['error'] = 'Username atau password salah';
    header("Location: login.php");
    exit;
}

// SIMPAN SESSION
$_SESSION['user'] = [
    'id'   => $user['id'],
    'nama' => $user['nama'],
    'role' => $user['role']
];

// REDIRECT SESUAI ROLE
if ($user['role'] === 'admin') {
    header("Location: ../admin/admin.php");
    exit;
}

if ($user['role'] === 'kasir') {
    header("Location: ../kasir/index.php");
    exit;
}

// JIKA ROLE TIDAK VALID
session_destroy();
header("Location: login.php");
exit;
