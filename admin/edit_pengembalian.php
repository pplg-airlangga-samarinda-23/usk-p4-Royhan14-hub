<?php
session_start();
include __DIR__ . '/../koneksi.php';

$id = (int)$_GET['id'];

$data = $koneksi->query("
SELECT * FROM peminjaman 
WHERE id=$id AND status='kembali'
")->fetch_assoc();

if (isset($_POST['update'])) {

$stmt = $koneksi->prepare("
UPDATE peminjaman SET
nama_peminjam=?,
judul_buku=?,
tanggal_pinjam=?,
tanggal_kembali=?
WHERE id=?
");

$stmt->bind_param("ssssi",
$_POST['nama'],
$_POST['judul'],
$_POST['tgl_pinjam'],
$_POST['tgl_kembali'],
$id
);

$stmt->execute();
header("Location: pengembalian.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pengembalian</title>

<style>

body{
    font-family: Arial, sans-serif;
    margin:0;
    height:100vh;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    display:flex;
    justify-content:center;
    align-items:center;
}

.form-box{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding:40px;
    border-radius:20px;
    width:420px;
    color:white;
}

.form-box input{
    width:100%;
    padding:12px;
    margin:10px 0 20px;
    border-radius:10px;
    border:none;
}

.btn-save{
    background:#2ecc71;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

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

<h2>Edit Pengembalian</h2>

<a href="pengembalian.php" class="btn-back">⬅ Kembali</a>

<form method="POST">

<label>Nama</label>
<input type="text" name="nama"
value="<?= $data['nama_peminjam'] ?>" required>

<label>Judul Buku</label>
<input type="text" name="judul"
value="<?= $data['judul_buku'] ?>" required>

<label>Tanggal Pinjam</label>
<input type="date" name="tgl_pinjam"
value="<?= $data['tanggal_pinjam'] ?>" required>

<label>Tanggal Kembali</label>
<input type="date" name="tgl_kembali"
value="<?= $data['tanggal_kembali'] ?>" required>

<button name="update" class="btn-save">Update</button>

</form>

</div>

</body>
</html>
