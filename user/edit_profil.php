<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

/* ================= CEK PROFIL ================= */
$q = mysqli_query($koneksi, "SELECT * FROM profil_user WHERE id_user='$id_user'");
$profil = mysqli_fetch_assoc($q);

/* ================= SIMPAN ================= */
if (isset($_POST['simpan'])) {

    $nama       = $_POST['nama'];
    $nim        = $_POST['nim'];
    $fakultas   = $_POST['fakultas'];
    $organisasi = $_POST['organisasi'];
    $no_telp    = $_POST['no_telp'];

    $foto = $profil['foto'] ?? '';

    /* ===== UPLOAD FOTO (FIX AMAN) ===== */
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {

    $uploadDir = "../uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    // validasi ekstensi
    $allowed = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allowed)) {
        die("Format foto tidak didukung");
    }

    // nama file aman (tanpa spasi)
    $foto = "user_".$id_user."_".time().".".$ext;

    $uploadPath = $uploadDir.$foto;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath)) {
        die("Upload foto gagal");
    }
}


    /* ===== UPDATE / INSERT ===== */
    if ($profil) {
        mysqli_query($koneksi, "
            UPDATE profil_user SET
                nama='$nama',
                nim='$nim',
                fakultas='$fakultas',
                organisasi='$organisasi',
                no_telp='$no_telp',
                foto='$foto'
            WHERE id_user='$id_user'
        ");
    } else {
        mysqli_query($koneksi, "
            INSERT INTO profil_user
            (id_user,nama,nim,fakultas,organisasi,no_telp,foto)
            VALUES
            ('$id_user','$nama','$nim','$fakultas','$organisasi','$no_telp','$foto')
        ");
    }

    header("Location: profil_user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil | SIPASKA</title>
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

    <h3 class="section-title">Edit Profil</h3>
    <p class="section-subtitle">Lengkapi data diri kamu</p>

    <div class="card card-feature p-4">
        <form method="POST" enctype="multipart/form-data">

            <!-- FOTO -->
            <div class="text-center mb-4">
                <img src="<?= $profil && $profil['foto']
                    ? '../uploads/'.$profil['foto']
                    : '../assets/img/default-user.png' ?>"
                    width="120" height="120"
                    class="rounded-circle shadow"
                    style="object-fit:cover;">
                <input type="file" name="foto" class="form-control mt-3">
            </div>

            <div class="mb-3">
                <label class="form-label">ID User</label>
                <input type="text" class="form-control"
                    value="<?= htmlspecialchars($id_user) ?>"
                    readonly>
            </div>


            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= $profil['nama'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control"
                       value="<?= $profil['nim'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" class="form-control"
                       value="<?= $profil['fakultas'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Organisasi</label>
                <input type="text" name="organisasi" class="form-control"
                       value="<?= $profil['organisasi'] ?? '' ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control"
                       value="<?= $profil['no_telp'] ?? '' ?>">
            </div>

            <button name="simpan" class="btn btn-primary-sipaska w-100 mb-2">
                Simpan Profil
            </button>

            <a href="profil_user.php" class="btn btn-secondary w-100">
                Kembali
            </a>

        </form>
    </div>

</div>
</section>

</body>
</html>
