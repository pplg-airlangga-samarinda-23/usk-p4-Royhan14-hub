<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// ===============================
// CEK LOGIN
// ===============================
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// ===============================
// INISIALISASI VARIABEL (ANTI ERROR)
// ===============================
$error = '';
$success = '';
$books = [];

// ===============================
// PROSES PINJAM BUKU
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pinjam'])) {

    $buku_id = (int) ($_POST['buku_id'] ?? 0);
    $nama_peminjam = trim($_POST['nama_peminjam'] ?? '');
    $tanggal_pinjam = $_POST['tanggal_pinjam'] ?? '';
    $tanggal_kembali = $_POST['tanggal_kembali'] ?? '';

    if ($buku_id === 0 || $nama_peminjam === '' || $tanggal_pinjam === '' || $tanggal_kembali === '') {
        $error = "Semua field wajib diisi.";
    } else {

        $stmt = $koneksi->prepare("SELECT * FROM buku WHERE id = ?");
        $stmt->bind_param("i", $buku_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $buku = $result->fetch_assoc();
        $stmt->close();

        if (!$buku) {
            $error = "Buku tidak ditemukan.";
        } elseif ($buku['stok'] <= 0) {
            $error = "Stok buku habis.";
        } else {

            $status = 'dipinjam';

            $stmt = $koneksi->prepare(
                "INSERT INTO peminjaman 
                (nama_peminjam, judul_buku, tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $nama_peminjam, $buku['judul'], $tanggal_pinjam, $tanggal_kembali, $status);
            $ok = $stmt->execute();
            $stmt->close();

            if ($ok) {
                $stmt = $koneksi->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?");
                $stmt->bind_param("i", $buku_id);
                $stmt->execute();
                $stmt->close();

                $success = "Buku berhasil dipinjam!";
            } else {
                $error = "Gagal meminjam buku.";
            }
        }
    }
}

// ===============================
// AMBIL DATA BUKU
// ===============================
$result = $koneksi->query("SELECT * FROM buku ORDER BY judul ASC");
if ($result) {
    $books = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pinjam Buku</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    padding: 40px;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    color: white;
}

h1 {
    text-align: center;
    margin-bottom: 25px;
}

.container {
    max-width: 1000px;
    margin: auto;
    background: rgba(255,255,255,0.1);
    padding: 25px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    color: black;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 10px;
    text-align: center;
}

th {
    background: #6a0076;
    color: white;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

button {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    background: #6a0076;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #4b0055;
}

.form-box {
    display: none;
    margin-top: 25px;
    padding: 20px;
    background: white;
    color: black;
    border-radius: 10px;
}

.form-box input {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
}

.message {
    text-align: center;
    margin: 10px 0;
}

.success {
    color: #00ff88;
}

.error {
    color: #ff4d4d;
}

.back {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: white;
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

<h1>Pinjam Buku</h1>

<div class="container">

<?php if (!empty($error)): ?>
    <p class="message error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <p class="message success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<table>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php if (empty($books)): ?>
<tr>
    <td colspan="5">Belum ada buku.</td>
</tr>
<?php else: ?>
<?php $no=1; foreach ($books as $book): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($book['judul']) ?></td>
    <td><?= htmlspecialchars($book['pengarang']) ?></td>
    <td><?= $book['stok'] ?></td>
    <td>
        <?php if ($book['stok'] > 0): ?>
            <button onclick="showForm(<?= $book['id'] ?>,'<?= htmlspecialchars($book['judul'], ENT_QUOTES) ?>')">Pinjam</button>
        <?php else: ?>
            Habis
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</table>

<div id="formPinjam" class="form-box">
    <h3>Form Pinjam</h3>
    <form method="post">
        <input type="hidden" name="pinjam" value="1">
        <input type="hidden" name="buku_id" id="buku_id">

        <label>Judul Buku</label>
        <input type="text" id="judul_display" readonly>

        <label>Nama</label>
        <input type="text" name="nama_peminjam" value="<?= htmlspecialchars($_SESSION['username']) ?>" required>

        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>

        <label>Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit">Simpan</button>
        <button type="button" onclick="hideForm()">Batal</button>
    </form>
</div>

<div class="back-wrapper">
    <a href="../dashboard.php" class="back-btn">
        ← Kembali ke Dashboard
    </a>
</div>

</div>

<script>
function showForm(id, judul) {
    document.getElementById('buku_id').value = id;
    document.getElementById('judul_display').value = judul;
    document.getElementById('formPinjam').style.display = 'block';
}

function hideForm() {
    document.getElementById('formPinjam').style.display = 'none';
}
</script>

</body>
</html>
