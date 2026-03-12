<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Perpustakaan</title>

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
            justify-content: center;
            align-items: center;
        }

        .box {
            background: white;
            padding: 50px 40px;
            border-radius: 15px;
            text-align: center;
            width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        h1 {
            margin-bottom: 20px;
            color: #6a11cb;
        }

        p {
            margin-bottom: 25px;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            margin: 8px;
            padding: 10px 20px;
            background: #8e2de2;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn:hover {
            background: #6a11cb;
        }

        .btn-logout {
            background: #ff4d6d;
        }

        .btn-logout:hover {
            background: #d63384;
        }
    </style>
</head>
<body>

<div class="box">

    <h1> Sistem Perpustakaan</h1>

    <?php if (isset($_SESSION['user_id'])): ?>

        <p>Kamu sudah login sebagai <b><?= htmlspecialchars($_SESSION['role']) ?></b></p>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin/dashboard.php" class="btn">Dashboard Admin</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn">Dashboard</a>
        <?php endif; ?>

        <br>
        <a href="logout.php" class="btn btn-logout">Logout</a>

    <?php else: ?>

        <p>Silakan login atau register untuk melanjutkan.</p>

        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn">Register</a>

    <?php endif; ?>

</div>

</body>
</html>
