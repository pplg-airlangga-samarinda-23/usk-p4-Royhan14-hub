<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<style>

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

/* ===== BACKGROUND ===== */
body{
    min-height:100vh;
    background: linear-gradient(to right,#4b0082,#2f4f9f);
    color:white;
    padding:40px 20px;
}

/* ===== JUDUL ===== */
h1{
    text-align:center;
    margin-bottom:10px;
}

p{
    text-align:center;
    margin-bottom:40px;
}

/* ===== CONTAINER MENU ===== */
.menu-container{
    max-width:900px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

/* ===== CARD MENU ===== */
.menu-card{
    background: rgba(255,255,255,0.15);
    padding:25px;
    border-radius:15px;
    text-align:center;
    transition:0.3s;
}

.menu-card:hover{
    transform:translateY(-5px);
    background: rgba(255,255,255,0.25);
}

/* ===== JUDUL CARD ===== */
.menu-card h3{
    margin-bottom:15px;
}

/* ===== BUTTON LINK ===== */
.menu-card a{
    display:inline-block;
    padding:10px 18px;
    background:white;
    color:#6a00a8;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.menu-card a:hover{
    background:#6a00a8;
    color:white;
}

/* ===== LOGOUT ===== */
.logout{
    text-align:center;
    margin-top:40px;
}

.logout a{
    display:inline-block;
    background:white;
    padding:10px 20px;
    border-radius:8px;
    color:#6a00a8;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.logout a:hover{
    background:#6a00a8;
    color:white;
}


</style>

</head>
<body>

<h1>Dashboard Admin</h1>
<p>Login sebagai <b><?= $_SESSION['username'] ?></b></p>

<div class="menu-container">

    <div class="menu-card">
        <h3>Data User</h3>
        <a href="users.php">Kelola User</a>
    </div>

    <div class="menu-card">
        <h3>Data Buku</h3>
        <a href="buku.php">Kelola Buku</a>
    </div>

    <div class="menu-card">
        <h3>Data Peminjaman</h3>
        <a href="peminjaman.php">Lihat Peminjaman</a>
    </div>

    <div class="menu-card">
        <h3>Data Pengembalian</h3>
        <a href="pengembalian.php">Lihat Pengembalian</a>
    </div>

</div>

<div class="logout">
    <a href="../logout.php">Logout</a>
</div>

</body>
</html>
