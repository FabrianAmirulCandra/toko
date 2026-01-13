<?php
require_once '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KasirApp</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ===== NAVBAR ===== */
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e6e6e6;
            height: 60px;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.1rem;
            color: #6A5ACD;
            text-decoration: none;
        }

        .navbar-brand span {
            font-size: 0.75rem;
            color: #777;
            font-weight: 500;
        }

        /* Icon kanan */
        .nav-icon {
            font-size: 1.3rem;
            color: #333;
            text-decoration: none;
            margin-right: 18px;
        }

        .nav-icon:hover {
            color: #6A5ACD;
        }

        /* Logout */
        .btn-logout {
            border: none;
            border-radius: 8px;
            font-size: 0.8rem;
            padding: 6px 14px;
        }

        .btn-logout:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-custom px-4">
    <!-- Brand -->
    <a class="navbar-brand" href="index.php">
        KasirApp <span>• Kasir</span>
    </a>

    <!-- Right Action -->
    <div class="ms-auto d-flex align-items-center">
        <a href="keranjang.php" class="nav-icon" title="Keranjang">
            🛒
        </a>

        <a href="../auth/logout.php" class="btn btn-danger btn-logout">
            Logout
        </a>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
