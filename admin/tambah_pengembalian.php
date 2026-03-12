<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $nama   = $_POST['nama'];
    $judul  = $_POST['judul'];
    $tgl_p  = $_POST['tgl_pinjam'];
    $tgl_k  = $_POST['tgl_kembali'];

    $stmt = $koneksi->prepare("
        INSERT INTO peminjaman
        (nama_peminjam, judul_buku, tanggal_pinjam, tanggal_kembali, status)
        VALUES (?, ?, ?, ?, 'kembali')
    ");

    $stmt->bind_param("ssss", $nama, $judul, $tgl_p, $tgl_k);
    $stmt->execute();

    header("Location: pengembalian.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Pengembalian</title>

<style>

body{
    font-family: Arial, sans-serif;
    margin:0;
    padding:0;
    height:100vh;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card Form */
.form-box{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding:40px;
    border-radius:20px;
    width:420px;
    color:white;
}

/* Title */
.form-box h2{
    margin-bottom:20px;
}

/* Input */
.form-box input{
    width:100%;
    padding:12px;
    margin:10px 0 20px;
    border-radius:10px;
    border:none;
}

/* Button Simpan */
.btn-save{
    background:#2ecc71;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

.btn-save:hover{
    opacity:0.9;
}

/* Tombol kembali */
.btn-back{
    display:inline-block;
    background:white;
    color:black;
    padding:8px 15px;
    border-radius:10px;
    text-decoration:none;
    margin-bottom:20px;
}

</style>

</head>
<body>

<div class="form-box">

<h2>Tambah Pengembalian</h2>

<a href="pengembalian.php" class="btn-back">⬅ Kembali</a>

<form method="POST">

<label>Nama</label>
<input type="text" name="nama" required>

<label>Judul Buku</label>
<input type="text" name="judul" required>

<label>Tanggal Pinjam</label>
<input type="date" name="tgl_pinjam" required>

<label>Tanggal Kembali</label>
<input type="date" name="tgl_kembali" required>

<button name="simpan" class="btn-save">Simpan</button>

</form>

</div>

</body>
</html>
