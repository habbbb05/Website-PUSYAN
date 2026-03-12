<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['username'])) {
    header("Location: user_list.php");
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_GET['username']);

/* ================= QUERY USER + PROFIL ================= */
$q = mysqli_query($koneksi, "
    SELECT 
        u.id_user,
        u.username,
        u.level,
        p.nama,
        p.nim,
        p.fakultas,
        p.organisasi,
        p.no_telp,
        p.foto
    FROM users u
    LEFT JOIN profil_user p 
        ON u.id_user = p.id_user
    WHERE u.username = '$username'
");

$user = mysqli_fetch_assoc($q);

if (!$user) {
    header("Location: user_list.php");
    exit;
}

$foto = !empty($user['foto']) ? $user['foto'] : 'default-user.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail User | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Dashboard -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
    </div>
</nav>

<!-- ================= SECTION ================= -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <h3 class="section-title">Detail User</h3>
    <p class="section-subtitle">Informasi lengkap pengguna</p>

    <div class="card card-feature p-4">

        <!-- FOTO -->
        <div class="text-center mb-4">
            <img src="../uploads/<?= htmlspecialchars($foto); ?>"
                 width="130" height="130"
                 class="rounded-circle shadow"
                 style="object-fit:cover;">
        </div>

        <!-- DATA -->
        <table class="table table-borderless">
            <tr>
                <th width="35%">ID User</th>
                <td><?= $user['id_user']; ?></td>
            </tr>
            <tr>
                <th>Username</th>
                <td><?= htmlspecialchars($user['username']); ?></td>
            </tr>
            <tr>
                <th>Level</th>
                <td>
                    <span class="badge bg-primary">
                        <?= htmlspecialchars($user['level']); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td><?= $user['nama'] ?? '-'; ?></td>
            </tr>
            <tr>
                <th>NIM</th>
                <td><?= $user['nim'] ?? '-'; ?></td>
            </tr>
            <tr>
                <th>Fakultas</th>
                <td><?= $user['fakultas'] ?? '-'; ?></td>
            </tr>
            <tr>
                <th>Organisasi</th>
                <td><?= $user['organisasi'] ?? '-'; ?></td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td><?= $user['no_telp'] ?? '-'; ?></td>
            </tr>
        </table>

        <a href="user_list.php" class="btn btn-secondary w-100">
            Kembali ke Daftar User
        </a>

    </div>

</div>
</section>

</body>
</html>
