<?php
session_start();
include "api/koneksi.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // HARUS SAMA DENGAN DB

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM users 
         WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) == 1) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id_user'];     // PENTING
        $_SESSION['username'] = $data['username'];
        $_SESSION['level'] = $data['level'];

        // 🔀 REDIRECT SESUAI LEVEL
        if ($data['level'] == 'admin') {
            header("Location: ./admin/dashboard_admin.php");
        } else {
            header("Location: ./user/dashboard_user.php");
        }
        exit;

    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | SIPASKA</title>
    <link rel="stylesheet" href="assets/css/stylelogin.css">
</head>
<body>

<div class="login-container">
    <h2>SIPASKA</h2>
    <h2>Universitas Nurtanio Bandung</h2>
    <p>Silakan login untuk mengakses layanan kampus</p>

    <?php if (isset($error)) { ?>
        <div class="error"><?= $error; ?></div>
    <?php } ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Masuk</button>
    </form>

    <div class="footer-text">
        © 2025 Sistem Informasi Peminjaman Sarana Kampus
    </div>
</div>

</body>
</html>
