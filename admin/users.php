<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== SIMPAN (INSERT & UPDATE) ===== */
if (isset($_POST['simpan'])) {

    $id       = $_POST['id'] ?? '';
    $username = trim($_POST['username']);
    $role     = $_POST['role'];
    $password = $_POST['password'];

    if ($id != '') {
        if ($password != '') {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $password_hash, $role, $id);
        } else {
            $stmt = $koneksi->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->bind_param("ssi", $username, $role, $id);
        }
        $stmt->execute();
        $stmt->close();
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $password_hash, $role);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: users.php");
    exit;
}

/* ===== HAPUS ===== */
if (isset($_GET['hapus'])) {

    $hapus_id = (int)$_GET['hapus'];

    if ($hapus_id == $_SESSION['user_id']) {
        die("Tidak bisa menghapus akun sendiri.");
    }

    $stmt = $koneksi->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $hapus_id);
    $stmt->execute();
    $stmt->close();

    header("Location: users.php");
    exit;
}

/* ===== AMBIL DATA ===== */
$data = $koneksi->query("SELECT * FROM users ORDER BY id DESC")
                ->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Data User</title>

<style>
body{
    background: linear-gradient(to right,#4b0082,#2f4f9f);
    font-family: Arial;
    color:white;
    padding:40px;
}

.container{
    max-width:900px;
    margin:auto;
    background: rgba(255,255,255,0.15);
    padding:25px;
    border-radius:15px;
}

input,select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:none;
}

.btn{
    background:white;
    color:#6a00a8;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    border:none;
    cursor:pointer;
    margin:3px;
}

.btn:hover{
    background:#6a00a8;
    color:white;
}

.btn-danger{
    background:#ffb3b3;
    color:#800000;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
    color:black;
}

th{
    background:#6a00a8;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
}

tr:nth-child(even){
    background:#f2f2f2;
}

/* ===== MODAL ===== */
.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
}

.modal-content{
    background:white;
    color:black;
    padding:20px;
    border-radius:10px;
    width:300px;
    margin:100px auto;
}
</style>

</head>
<body>

<div class="container">

<h2>Kelola Data User</h2>
<a href="dashboard.php" class="btn">⬅ Dashboard</a>

<hr>

<h3>Tambah User</h3>

<form method="POST">
<input type="hidden" name="id">

<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role">
    <option value="admin">Admin</option>
    <option value="anggota">Anggota</option>
</select>

<button name="simpan" class="btn">Tambah User</button>
</form>

<hr>

<table>
<tr>
<th>No</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($data as $d): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['username']) ?></td>
<td><?= $d['role'] ?></td>
<td>

<button class="btn"
onclick="editUser('<?= $d['id'] ?>','<?= htmlspecialchars($d['username']) ?>','<?= $d['role'] ?>')">
Edit
</button>

<a href="?hapus=<?= $d['id'] ?>"
onclick="return confirm('Yakin hapus user?')"
class="btn btn-danger">Hapus</a>

</td>
</tr>
<?php endforeach; ?>
</table>

</div>

<!-- ===== MODAL EDIT ===== -->
<div id="modalEdit" class="modal">
<div class="modal-content">

<h3>Edit User</h3>

<form method="POST">

<input type="hidden" name="id" id="edit_id">

<input type="text" name="username" id="edit_username" required>

<input type="password" name="password" placeholder="password">

<select name="role" id="edit_role">
    <option value="admin">Admin</option>
    <option value="anggota">Anggota</option>
</select>

<br><br>

<button name="simpan" class="btn">Update</button>
<button type="button" onclick="tutupModal()" class="btn btn-danger">Batal</button>

</form>

</div>
</div>

<script>
function editUser(id, username, role){

    document.getElementById("edit_id").value = id;
    document.getElementById("edit_username").value = username;
    document.getElementById("edit_role").value = role;

    document.getElementById("modalEdit").style.display = "block";
}

function tutupModal(){
    document.getElementById("modalEdit").style.display = "none";
}
</script>

</body>
</html>
