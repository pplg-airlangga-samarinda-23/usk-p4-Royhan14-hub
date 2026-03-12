<?php
include __DIR__ . '/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($username === '' || $password === '' || $role === '') {
        $error = "Semua field wajib diisi.";
    } elseif ($password !== $password_confirm) {
        $error = "Password dan konfirmasi tidak sama.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif (!in_array($role, ['admin','anggota'])) {
        $error = "Role tidak valid.";
    } else {

        $stmt = $koneksi->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username sudah digunakan.";
            $stmt->close();
        } else {
            $stmt->close();

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $koneksi->prepare(
                "INSERT INTO users (username, password, role) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $username, $password_hash, $role);

            if ($stmt->execute()) {
                echo "
                <script>
                    alert('Registrasi berhasil! Silakan login.');
                    window.location.href = 'login.php';
                </script>
                ";
                exit;
            } else {
                $error = "Gagal mendaftar.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register Sistem Perpustakaan</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #6a0076, #2a5298);
    display: flex;
    justify-content: center;
    align-items: center;
}

.card {
    background: white;
    padding: 35px;
    width: 350px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    text-align: center;
}

.card h2 {
    margin-bottom: 20px;
}

input, select {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

button {
    width: 100%;
    padding: 12px;
    background: #6200a3;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #6200a3;
}

.error {
    color: red;
    margin-bottom: 10px;
}

.text-link {
    margin-top: 15px;
    font-size: 14px;
}

.text-link a {
    color: #6200a3;
    text-decoration: none;
    font-weight: bold;
}
</style>

</head>
<body>

<div class="card">

    <h2>Register Sistem<br>Perpustakaan</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">

        <input type="text" name="username" placeholder="Username" required
        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

        <input type="password" name="password" placeholder="Password" required minlength="6">

        <input type="password" name="password_confirm" placeholder="Konfirmasi Password" required minlength="6">

        <select name="role" required>
            <option value="">Pilih Role</option>
            <option value="anggota">Anggota</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Daftar</button>

        <p class="text-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>

    </form>

</div>

</body>
</html>
