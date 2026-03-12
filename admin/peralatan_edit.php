<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$p = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM peralatan WHERE id_peralatan='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "
        UPDATE peralatan SET
            nama_peralatan = '$_POST[nama]',
            jumlah          = '$_POST[jumlah]',
            kondisi         = '$_POST[kondisi]',
            status          = '$_POST[status]'
        WHERE id_peralatan = '$id'
    ");

    header("Location: peralatan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Peralatan | SIPASKA</title>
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
        <div class="text-white">
            <?= htmlspecialchars($_SESSION['username']); ?>
        </div>
    </div>
</nav>

<!-- ===== SECTION ===== -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <!-- ===== TITLE + ICON ===== -->
    <h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-pencil-square text-dark"></i>
        Edit Data Peralatan
    </h3>
    <p class="section-subtitle">
        Perbarui informasi peralatan kampus
    </p>

    <div class="card card-feature p-4">

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nama Peralatan</label>
                <input type="text"
                       name="nama"
                       value="<?= htmlspecialchars($p['nama_peralatan']); ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number"
                       name="jumlah"
                       value="<?= $p['jumlah']; ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <select name="kondisi" class="form-select" required>
                    <option value="Baik" <?= $p['kondisi']=='Baik'?'selected':''; ?>>
                        Baik
                    </option>
                    <option value="Rusak" <?= $p['kondisi']=='Rusak'?'selected':''; ?>>
                        Rusak
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia" <?= $p['status']=='Tersedia'?'selected':''; ?>>
                        Tersedia
                    </option>
                    <option value="Dipinjam" <?= $p['status']=='Dipinjam'?'selected':''; ?>>
                        Dipinjam
                    </option>
                </select>
            </div>

            <!-- Tombol sama ukuran & posisi -->
            <button type="submit" name="update" class="btn btn-primary-sipaska w-100 mb-2">
                Simpan Perubahan
            </button>

            <a href="peralatan.php" class="btn btn-secondary w-100">
                Kembali ke Data Peralatan
            </a>

        </form>

    </div>

</div>
</section>

</body>
</html>
