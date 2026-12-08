<?php
require 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama']    = $row['nama'];
            $_SESSION['role']    = $row['role'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Username/NIM atau password salah.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Pengaduan Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h3>Sistem Pengaduan Mahasiswa</h3>
    <?php if ($error): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>NIM / Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn" style="width:100%;">Masuk</button>
    </form>
    <p style="margin-top:15px; font-size:13px;">
        Mahasiswa belum punya akun? <a href="register.php">Daftar di sini</a>
    </p>
</div>
</body>
</html>