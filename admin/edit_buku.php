<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ========================
   Ambil ID Buku
======================== */
if (!isset($_GET['id'])) {
    header("Location: buku.php");
    exit;
}

$id = (int)$_GET['id'];

/* ========================
   Ambil Data Buku
======================== */
$stmt = $koneksi->prepare("SELECT * FROM buku WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: buku.php");
    exit;
}

/* ========================
   Update Buku
======================== */
if (isset($_POST['update'])) {

    $judul      = trim($_POST['judul']);
    $pengarang  = trim($_POST['pengarang']);
    $stok       = (int)$_POST['stok'];

    $stmt = $koneksi->prepare("
        UPDATE buku
        SET judul=?, pengarang=?, stok=?
        WHERE id=?
    ");

    $stmt->bind_param("ssii", $judul, $pengarang, $stok, $id);
    $stmt->execute();

    header("Location: buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    min-height:100vh;
}

.container{
    width:420px;
    margin:80px auto;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding:30px;
    border-radius:20px;
    color:white;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    border:none;
    border-radius:10px;
    margin-top:5px;
}

.btn{
    margin-top:20px;
    padding:10px 18px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    background:white;
    font-weight:bold;
    text-decoration:none;
    display:inline-block;
    color:black;
}

.btn:hover{
    opacity:0.9;
}

.btn-secondary{
    background:#dfe6e9;
}
</style>

</head>
<body>

<div class="container">

<h2>Edit Data Buku</h2>

<form method="POST">

<label>Judul Buku</label>
<input type="text" name="judul"
value="<?= htmlspecialchars($data['judul'] ?? '') ?>" required>

<label>Pengarang</label>
<input type="text" name="pengarang"
value="<?= htmlspecialchars($data['pengarang'] ?? '') ?>" required>

<label>Stok</label>
<input type="number" name="stok"
value="<?= $data['stok'] ?? 0 ?>" required>

<button type="submit" name="update" class="btn">Update Buku</button>
<a href="buku.php" class="btn btn-secondary">Batal</a>

</form>

</div>

</body>
</html>
