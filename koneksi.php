<?php
$user = 'root';
$pass = 'Fabrian';

try {
    $koneksi = new PDO(
        'mysql:host=localhost;dbname=toko;charset=utf8mb4',
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    // Jangan tampilkan detail error ke user
    die('Koneksi database gagal.');
}

