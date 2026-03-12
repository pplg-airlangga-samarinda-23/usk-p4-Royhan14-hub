<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== SIMPAN DATA ===== */
if (isset($_POST['simpan'])) {

    $judul = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $stok = (int)$_POST['stok'];

    $stmt = $koneksi->prepare("INSERT INTO buku (judul, pengarang, stok) VALUES (?,?,?)");
    $stmt->bind_param("ssi", $judul, $pengarang, $stok);
    $stmt->execute();
    $stmt->close();

    header("Location: buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Buku</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background: linear-gradient(to right,#4b0082,#2f4f9f);
    color:white;
    padding:40px;
}

.container{
    max-width:600px;
    margin:auto;
    background: rgba(255,255,255,0.1);
    padding:30px;
    border-radius:15px;
}

h2{
    margin-top:0;
}

/* Tombol */
.btn{
    display:inline-block;
    background:white;
    color:#6a00a8;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#6a00a8;
    color:white;
}

.btn-secondary{
    background:#eee;
    color:#6a00a8;
}

.btn-secondary:hover{
    background:#6a00a8;
    color:white;
}

/* Tombol kembali */
.nav-top{
    margin-bottom:25px;
}

/* Form */
label{
    display:block;
    margin-top:15px;
    margin-bottom:5px;
    font-weight:bold;
}

input{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:none;
    margin-bottom:5px;
}

.submit-area{
    margin-top:20px;
}

</style>

</head>
<body>

<div class="container">

<h2>Tambah Buku</h2>

<div class="nav-top">
<a href="buku.php" class="btn btn-secondary">
⬅ Kembali
</a>
</div>

<form method="POST">

<label>Judul Buku</label>
<input type="text" name="judul" required>

<label>Pengarang</label>
<input type="text" name="pengarang" required>

<label>Stok</label>
<input type="number" name="stok" min="0" required>

<div class="submit-area">
<button type="submit" name="simpan" class="btn">
Simpan Buku
</button>
</div>

</form>

</div>

</body>
</html>
