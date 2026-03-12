<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$r = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM ruangan WHERE id_ruangan='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE ruangan SET
        nama_ruangan = '$_POST[nama]',
        kapasitas    = '$_POST[kapasitas]',
        status       = '$_POST[status]'
        WHERE id_ruangan = '$id'
    ");

    header("Location: ruangan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Ruangan | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS Dashboard -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
        <div class="text-white"><?= htmlspecialchars($_SESSION['username']); ?></div>
    </div>
</nav>

<!-- ===== SECTION ===== -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <!-- ===== TITLE + ICON ===== -->
    <h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-pencil-square text-dark"></i>
        Edit Data Ruangan
    </h3>
    <p class="section-subtitle">Perbarui informasi ruangan kampus</p>

    <div class="card card-feature p-4">

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nama Ruangan</label>
                <input type="text"
                       name="nama"
                       value="<?= htmlspecialchars($r['nama_ruangan']); ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                <input type="number"
                       name="kapasitas"
                       value="<?= $r['kapasitas']; ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Status Ruangan</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia" <?= $r['status']=='Tersedia'?'selected':''; ?>>
                        Tersedia
                    </option>
                    <option value="Dipinjam" <?= $r['status']=='Dipinjam'?'selected':''; ?>>
                        Dipinjam
                    </option>
                </select>
            </div>

            <!-- Tombol sama ukuran & posisi -->
            <button type="submit" name="update" class="btn btn-primary-sipaska w-100 mb-2">
                Simpan Perubahan
            </button>

            <a href="ruangan.php" class="btn btn-secondary w-100">
                Kembali ke Data Ruangan
            </a>

        </form>

    </div>

</div>
</section>

</body>
</html>
