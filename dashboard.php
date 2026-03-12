<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Jika admin, redirect ke admin dashboard
if ($_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Perpustakaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
             background: linear-gradient(135deg, #6a0076, #2a5298);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
        }

        .user-info {
            font-size: 14px;
        }

        .btn-logout {
            margin-left: 10px;
            padding: 6px 12px;
            background: white;
            color: #6a11cb;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #ddd;
        }

        /* CONTAINER */
        .container {
            width: 100%;
            max-width: 1000px;
            text-align: center;
            margin-top: 60px;
            color: white;
        }

        .container h2 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        .container p {
            margin-bottom: 40px;
            opacity: 0.9;
        }

        /* CARD */
        .card-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            color: #333;
            width: 280px;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card h3 {
            margin-bottom: 15px;
            color: #6a11cb;
        }

        .card p {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #8e2de2;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #6a11cb;
        }
    </style>

</head>
<body>

<div class="navbar">
    <div class="logo"> Perpustakaan</div>
    <div class="user-info">
        <?= htmlspecialchars($_SESSION['username']) ?> (Anggota)
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Dashboard Anggota</h2>
    <p>Selamat datang di sistem perpustakaan.</p>

    <div class="card-container">

        <div class="card">
            <h3> Peminjaman</h3>
            <p>peminjaman buku.</p>
            <a href="anggota/peminjaman.php" class="btn">Buka</a>
        </div>

        <div class="card">
            <h3> Pengembalian</h3>
            <p>pengembalian buku.</p>
            <a href="anggota/pengembalian.php" class="btn">Buka</a>
        </div>

    </div>
</div>

</body>
</html>
