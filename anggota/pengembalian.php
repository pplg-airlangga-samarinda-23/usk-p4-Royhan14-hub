<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['username'];

/* =========================
   PROSES KEMBALIKAN BUKU
========================= */
if (isset($_POST['kembalikan'])) {
    $id = $_POST['id'];

    $update = $koneksi->prepare(
        "UPDATE peminjaman 
         SET status='kembali', tanggal_kembali=CURDATE()
         WHERE id=? AND nama_peminjam=?"
    );
    $update->bind_param("is", $id, $user);
    $update->execute();

    header("Location: pengembalian.php");
    exit;
}

/* =========================
   AMBIL DATA
========================= */
$data = $koneksi->prepare(
    "SELECT * FROM peminjaman
     WHERE nama_peminjam = ?
     ORDER BY id DESC"
);
$data->bind_param("s", $user);
$data->execute();
$result = $data->get_result();
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../koneksi.php';

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION['username'];


/* =========================
   PROSES KEMBALIKAN BUKU
========================= */
if (isset($_POST['kembalikan'])) {

    $id = $_POST['id'];

    $update = $koneksi->prepare(
        "UPDATE peminjaman 
         SET status='kembali', tanggal_kembali=CURDATE()
         WHERE id=? AND nama_peminjam=?"
    );

    $update->bind_param("is", $id, $user);
    $update->execute();

    header("Location: pengembalian.php");
    exit;
}


/* =========================
   AMBIL DATA PEMINJAMAN
========================= */
$data = $koneksi->prepare(
    "SELECT * FROM peminjaman
     WHERE nama_peminjam=?
     ORDER BY id DESC"
);

$data->bind_param("s", $user);
$data->execute();
$result = $data->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Pengembalian Buku</title>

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
h2{
    text-align:center;
    margin-bottom:30px;
    font-size:34px;
}

/* ===== CONTAINER ===== */
.container{
    max-width:1100px;
    margin:auto;
    background: rgba(255,255,255,0.15);
    padding:25px;
    border-radius:15px;
}

/* ===== TABLE ===== */
.table-box{
    background:white;
    border-radius:12px;
    overflow:hidden;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#6a00a8;
    color:white;
    padding:15px;
}

td{
    padding:14px;
    text-align:center;
    color:black;
}

tr:nth-child(even){
    background:#f2f2f2;
}

/* ===== BUTTON ===== */
button{
    background:#6a00a8;
    border:none;
    padding:8px 16px;
    color:white;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#4e007a;
}

/* ===== LINK ===== */
.back-link{
    display:block;
    text-align:center;
    margin-top:20px;
    color:white;
    text-decoration:underline;
}
.back-wrapper{
    text-align:center;
    margin-top:25px;
}

.back-btn{
    display:inline-block;
    background:white;
    color:#6a00a8;
    padding:10px 22px;
    border-radius:8px;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
}

.back-btn:hover{
    background:#6a00a8;
    color:white;
    transform:scale(1.05);
}

</style>

</head>
<body>

<h2>Status Peminjaman & Pengembalian</h2>

<div class="container">

<div class="table-box">
<table>

<tr>
    <th>No</th>
    <th>Judul Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php if ($result->num_rows == 0): ?>
<tr>
    <td colspan="6">Belum ada data</td>
</tr>

<?php else: ?>
<?php $no = 1; while ($d = $result->fetch_assoc()): ?>
<tr>

<td><?= $no++ ?></td>

<td><?= htmlspecialchars($d['judul_buku']) ?></td>

<td><?= $d['tanggal_pinjam'] ?></td>

<td><?= $d['tanggal_kembali'] ?: '-' ?></td>

<td>
<?= $d['status']=='kembali'
    ? '<b style="color:green">Kembali</b>'
    : '<b style="color:red">Dipinjam</b>' ?>
</td>

<td>
<?php if ($d['status'] == 'dipinjam'): ?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $d['id'] ?>">
    <button name="kembalikan">Kembalikan</button>
</form>

<?php else: ?>
-
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>
<?php endif; ?>

</table>
</div>

<div class="back-wrapper">
    <a href="../dashboard.php" class="back-btn">
        ← Kembali ke Dashboard
    </a>
</div>

</div>

</body>
</html>
