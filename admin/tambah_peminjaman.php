<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['tambah'])) {

    $nama  = $_POST['nama'];
    $judul = $_POST['judul'];
    $tgl   = $_POST['tanggal'];

    $stmt = $koneksi->prepare(
        "INSERT INTO peminjaman 
        (nama_peminjam, judul_buku, tanggal_pinjam, status)
        VALUES (?, ?, ?, 'dipinjam')"
    );

    $stmt->bind_param("sss",$nama,$judul,$tgl);
    $stmt->execute();

    header("Location: peminjaman.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Peminjaman</title>
<style>
html, body {
    height: 100%;
    margin: 0;
}

body {
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    min-height: 100vh;
    background-attachment: fixed;
    padding: 30px;
    color: white;
}


/* Container */
.container{
    max-width:500px;
    margin:auto;
    background:rgba(255,255,255,0.12);
    padding:25px;
    border-radius:18px;
    backdrop-filter: blur(10px);
}

/* Input */
input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:none;
    margin-bottom:15px;
    font-size:15px;
}

/* Label */
label{
    font-weight:600;
}

/* Tombol */
.btn{
    display:inline-block;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    background:white;
    color:#5b2ddb;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.05);
}

.btn-tambah{
    background:#2ecc71;
    color:white;
}

</style>
</head>
<body>

<div class="container">

<h2>Tambah Peminjaman</h2>

<a href="peminjaman.php" class="btn">⬅ Kembali</a>

<form method="POST">

<label>Nama Peminjam</label>
<input type="text" name="nama" required>

<label>Judul Buku</label>
<input type="text" name="judul" required>

<label>Tanggal Pinjam</label>
<input type="date" name="tanggal" required>

<button name="tambah" class="btn btn-tambah">Simpan</button>

</form>

</div>
</body>
</html>
