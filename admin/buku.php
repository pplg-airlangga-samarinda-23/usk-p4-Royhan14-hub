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
    $id = (int) $_GET['hapus'];

    $stmt = $koneksi->prepare("DELETE FROM buku WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: buku.php");
    exit;
}

/* =========================
   SEARCH
========================= */
$search = $_GET['search'] ?? '';

if ($search != '') {
    $like = "%$search%";

    $stmt = $koneksi->prepare("
        SELECT * FROM buku
        WHERE judul LIKE ? OR pengarang LIKE ?
        ORDER BY id DESC
    ");

    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();

    $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

} else {
    $data = $koneksi->query("SELECT * FROM buku ORDER BY id DESC")
            ->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>CRUD Data Buku</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    color:white;
    padding:30px;
}

.container{
    background: rgba(255,255,255,0.1);
    padding:25px;
    border-radius:15px;
}

h2,h3{
    margin-top:0;
}

a{
    text-decoration:none;
}

.btn{
    display:inline-block;
    background:white;
    color:#6a00a8;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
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

.btn-delete{
    background:#ffb3b3;
    color:black;
}

.btn-delete:hover{
    background:#ff4d4d;
    color:white;
}

/* SEARCH */
.form-search{
    display:flex;
    gap:10px;
    margin-top:10px;
    flex-wrap:wrap;
}

.form-search input{
    flex:1;
    padding:12px;
    border-radius:8px;
    border:none;
}

.form-search .btn{
    width:120px;
    text-align:center;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
    color:black;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#6a00a8;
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

<h2>CRUD Data Buku</h2>

<a href="dashboard.php" class="btn">⬅ Dashboard</a>

<h3>Cari Buku</h3>

<form method="GET" class="form-search">

<input type="text" name="search"
placeholder="Cari judul / pengarang..."
value="<?= htmlspecialchars($search) ?>">

<button type="submit" class="btn">Cari</button>

<a href="buku.php" class="btn btn-secondary">Reset</a>

</form>

<br>

<a href="tambah_buku.php" class="btn">Tambah Buku</a>

<h3>Daftar Buku</h3>

<table>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php if (!$data): ?>

<tr>
<td colspan="5">Belum ada data</td>
</tr>

<?php else: ?>

<?php $no=1; foreach ($data as $d): ?>

<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['judul'] ?? '') ?></td>
<td><?= htmlspecialchars($d['pengarang'] ?? '') ?></td>
<td><?= $d['stok'] ?? 0 ?></td>

<td>

<a href="edit_buku.php?id=<?= $d['id'] ?>" class="btn">
Edit
</a>

<a href="?hapus=<?= $d['id'] ?>"
onclick="return confirm('Yakin hapus buku ini?')"
class="btn btn-delete">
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
