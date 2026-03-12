<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "
        INSERT INTO peralatan 
        (nama_peralatan, jumlah, kondisi, status)
        VALUES (
            '$_POST[nama]',
            '$_POST[jumlah]',
            '$_POST[kondisi]',
            '$_POST[status]'
        )
    ");

    header("Location: peralatan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peralatan | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS SIPASKA -->
    <link rel="stylesheet" href="../assets/css/styledashboard.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
        <div class="text-white"><?= htmlspecialchars($_SESSION['username']); ?></div>
    </div>
</nav>

<!-- HEADER -->

<section class="section" style="padding-top:120px;">
<div class="container">

    <h3 class="section-title">
        <i class="bi bi-plus-circle"></i> Tambah Peralatan</h3>
    <p class="section-subtitle">Form penambahan data perlatan kampus</p>
<div class="container">

<!-- ================= CONTENT ================= -->
<div class="container">

    <div class="card card-feature p-4 reveal">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nama Peralatan</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <select name="kondisi" class="form-select">
                    <option value="Baik">Baik</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                </select>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary-sipaska w-100 mb-3">
                Simpan Peralatan
            </button>

            <a href="peralatan.php" class="btn btn-secondary w-100">
                Kembali ke Data Peralatan
            </a>

        </form>
    </div>

</div>

<!-- ================= REVEAL SCRIPT ================= -->
<script>
document.querySelectorAll('.reveal').forEach(el => {
    setTimeout(() => el.classList.add('active'), 100);
});
</script>

</body>
</html>
