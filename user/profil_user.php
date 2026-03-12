<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

$q = mysqli_query($koneksi, "SELECT * FROM profil_user WHERE id_user='$id_user'");
$profil = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
        <div class="text-white"><?= htmlspecialchars($username); ?></div>
    </div>
</nav>

<section class="section" style="padding-top:120px;">
<div class="container">

    <h3 class="section-title">Profil Saya</h3>
    <p class="section-subtitle">Informasi data diri pengguna</p>

    <div class="card card-feature p-4 text-center">

        <!-- FOTO PROFIL -->
        <div class="text-center mb-4">
            <img src="<?= (!empty($profil['foto']))
                ? '../uploads/'.$profil['foto']
                : '../assets/img/default-user.png' ?>"
                width="120"
                height="120"
                class="rounded-circle shadow"
                style="object-fit:cover;">
        </div>

        <div class="text-start">
            <div class="mb-2">
                <strong>Nama</strong><br>
                <?= $profil['nama'] ?? '-' ?>
            </div>

            <div class="mb-2">
                <strong>NIM</strong><br>
                <?= $profil['nim'] ?? '-' ?>
            </div>

            <div class="mb-2">
                <strong>Fakultas</strong><br>
                <?= $profil['fakultas'] ?? '-' ?>
            </div>

            <div class="mb-2">
                <strong>Organisasi</strong><br>
                <?= $profil['organisasi'] ?? '-' ?>
            </div>

            <div class="mb-4">
                <strong>No. Telepon</strong><br>
                <?= $profil['no_telp'] ?? '-' ?>
            </div>
        </div>

        <a href="edit_profil.php" class="btn btn-primary-sipaska w-100 mb-2">
            Edit Profil
        </a>

        <a href="dashboard_user.php" class="btn btn-secondary w-100">
            Kembali ke Dashboard
        </a>

    </div>

</div>
</section>

</body>
</html>
