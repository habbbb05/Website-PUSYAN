<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM ruangan ORDER BY id_ruangan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Ruangan | SIPASKA</title>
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
</nav>

<!-- ================= HEADER / HERO ================= -->

<section class="section" style="padding-top:120px;">
<div class="container">

    <h3 class="section-title">
        <i class="bi bi-door-open"></i> Manajemen Ruangan</h3>
    <p class="section-subtitle">Kelola data ruangan kampus yang tersedia untuk peminjaman</p>
<!-- ================= CONTENT ================= -->
<div class="container">

    <!-- TABLE -->
    <div class="card card-feature reveal">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Ruangan</th>
                        <th width="120">Kapasitas</th>
                        <th width="130">Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($r['nama_ruangan']) ?></td>
                            <td class="text-center"><?= $r['kapasitas'] ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $r['status'] == 'Tersedia' ? 'success' : 'danger' ?>">
                                    <?= $r['status'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="ruangan_edit.php?id=<?= $r['id_ruangan'] ?>"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="ruangan_hapus.php?id=<?= $r['id_ruangan'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus ruangan ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Data ruangan belum tersedia
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

            <a href="ruangan_tambah.php" class="btn btn-primary-sipaska w-100 mb-2">
                Tambah Ruangan
                </a>

            <a href="dashboard_admin.php" class="btn btn-secondary w-100">
                Kembali ke Dashboard
            </a>

</div>

<!-- ================= REVEAL SCRIPT ================= -->
<script>
window.addEventListener("scroll", function () {
    document.querySelectorAll(".reveal").forEach(el => {
        const top = el.getBoundingClientRect().top;
        if (top < window.innerHeight - 100) {
            el.classList.add("active");
        }
    });
});
</script>

</body>
</html>
