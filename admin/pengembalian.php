<?php
session_start();
include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* =========================
   HAPUS
========================= */
if (isset($_GET['hapus'])) {

    $id = (int)$_GET['hapus'];

    $stmt = $koneksi->prepare("DELETE FROM peminjaman WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: pengembalian.php");
    exit;
}

/* =========================
   SEARCH
========================= */
$search = $_GET['search'] ?? '';

if ($search != '') {

    $like = "%$search%";

    $stmt = $koneksi->prepare("
        SELECT * FROM peminjaman
        WHERE status='kembali'
        AND (nama_peminjam LIKE ? OR judul_buku LIKE ?)
        ORDER BY id DESC
    ");

    $stmt->bind_param("ss",$like,$like);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

} else {

    $data = $koneksi->query("
        SELECT * FROM peminjaman
        WHERE status='kembali'
        ORDER BY id DESC
    ")->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pengembalian</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    min-height:100vh;
}

/* container */
.container{
    width:85%;
    margin:40px auto;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding:30px;
    border-radius:20px;
    color:white;
}

/* tombol */
.btn{
    padding:8px 16px;
    border-radius:10px;
    text-decoration:none;
    border:none;
    cursor:pointer;
    background:white;
    color:black;
    font-weight:bold;
    display:inline-block;
}

.btn:hover{
    opacity:0.9;
}

.btn-danger{
    background:#ff7675;
    color:white;
}

/* form */
input{
    padding:10px;
    border-radius:10px;
    border:none;
    margin-right:10px;
}

/* tabel */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
    color:black;
    border-radius:15px;
    overflow:hidden;
}

th{
    background:#7d2ae8;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
}

tr:nth-child(even){
    background:#f2f2f2;
}

</style>

</head>
<body>

<div class="container">

<h2>CRUD Data Pengembalian</h2>

<a href="dashboard.php" class="btn">⬅ Dashboard</a>
<a href="tambah_pengembalian.php" class="btn">+ Tambah Pengembalian</a>

<br><br>

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search"
    placeholder="Cari nama / judul..."
    value="<?= htmlspecialchars($search) ?>">

    <button class="btn">Cari</button>
    <a href="pengembalian.php" class="btn">Reset</a>
</form>

<!-- TABEL -->
<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Judul</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Aksi</th>
</tr>

<?php if(!$data): ?>
<tr>
<td colspan="6">Belum ada data</td>
</tr>

<?php else: ?>
<?php $no=1; foreach($data as $d): ?>

<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['nama_peminjam']) ?></td>
<td><?= htmlspecialchars($d['judul_buku']) ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['tanggal_kembali'] ?></td>

<td>
<a href="edit_pengembalian.php?id=<?= $d['id'] ?>" class="btn">Edit</a>

<a href="?hapus=<?= $d['id'] ?>"
onclick="return confirm('Hapus data?')"
class="btn btn-danger">
Hapus
</a>
</td>

</tr>

<?php endforeach; ?>
<?php endif; ?>

</table>

</div>

</body>
</html>
