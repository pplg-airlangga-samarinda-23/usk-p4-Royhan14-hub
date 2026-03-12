<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* HAPUS */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $koneksi->query("DELETE FROM peminjaman WHERE id=$id");
    header("Location: peminjaman.php");
    exit;
}

/* KEMBALIKAN */
if (isset($_GET['kembali'])) {
    $id = (int)$_GET['kembali'];
    $koneksi->query(
        "UPDATE peminjaman 
        SET status='kembali', tanggal_kembali=CURDATE()
        WHERE id=$id"
    );
    header("Location: peminjaman.php");
    exit;
}

$data = $koneksi->query("SELECT * FROM peminjaman ORDER BY id DESC")
                ->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Peminjaman</title>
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
    max-width:1000px;
    margin:auto;
    background:rgba(255,255,255,0.12);
    padding:25px;
    border-radius:18px;
    backdrop-filter: blur(10px);
}

/* Judul */
h2{
    margin-bottom:15px;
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
    margin-right:5px;
}

.btn:hover{
    transform:scale(1.05);
}

/* Variasi tombol */
.btn-tambah{
    background:#2ecc71;
    color:white;
}

.btn-danger{
    background:#ff6b6b;
    color:white;
}

.btn-success{
    background:#3498db;
    color:white;
}

/* Table */
table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

th{
    background:#7e3ff2;
    padding:12px;
}

td{
    background:rgba(255,255,255,0.9);
    color:black;
    padding:10px;
    text-align:center;
}

/* Badge status */
.badge-success{
    background:#2ecc71;
    padding:5px 14px;
    border-radius:20px;
    color:white;
    font-size:14px;
}

.badge-danger{
    background:#ff6b6b;
    padding:5px 14px;
    border-radius:20px;
    color:white;
    font-size:14px;
}

</style>
</head>
<body>

<div class="container">

<h2>Data Peminjaman</h2>

<a href="dashboard.php" class="btn">⬅ Dashboard</a>
<a href="tambah_peminjaman.php" class="btn btn-tambah">+ Tambah Peminjaman</a>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Judul</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($data as $d): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['nama_peminjam']) ?></td>
<td><?= htmlspecialchars($d['judul_buku']) ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['tanggal_kembali'] ?: '-' ?></td>
<td>
<?= $d['status']=='kembali'
? '<span class="badge-success">Kembali</span>'
: '<span class="badge-danger">Dipinjam</span>' ?>
</td>
<td>

<?php if($d['status']=='dipinjam'): ?>
<a href="?kembali=<?= $d['id'] ?>" class="btn btn-success">Kembalikan</a>
<?php endif; ?>

<a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger">Hapus</a>

</td>
</tr>
<?php endforeach; ?>

</table>

</div>
</body>
</html>
