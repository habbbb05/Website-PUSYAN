<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "
    SELECT * FROM peminjaman
    WHERE status = 'Pengajuan Perpanjangan'
    ORDER BY id_peminjaman DESC
");

if (!$data) {
    die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Approval Perpanjangan | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS SIPASKA -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="dashboard_admin.php">
            <i class="bi bi-building me-2"></i>SIPASKA
        </a>
        <div class="text-white">
            <?= htmlspecialchars($_SESSION['username']); ?>
        </div>
    </div>
</nav>

<!-- ===== SECTION ===== -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <!-- ===== TITLE ===== -->
    <h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-calendar-plus text-primary"></i>
        Approval Perpanjangan Peminjaman
    </h3>
    <p class="section-subtitle">
        Persetujuan perpanjangan waktu peminjaman ruangan dan peralatan
    </p>

    <!-- ===== TABLE CARD ===== -->
    <div class="card card-feature reveal">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>User</th>
                        <th>Jenis</th>
                        <th>Item</th>
                        <th>Tanggal Lama</th>
                        <th>Tanggal Baru</th>
                        <th>Jam Baru</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($r['username']) ?></td>
                            <td><?= htmlspecialchars($r['jenis']) ?></td>
                            <td><?= htmlspecialchars($r['nama_item']) ?></td>
                            <td class="text-center">
                                <?= $r['tanggal_pinjam'] ?> - <?= $r['tanggal_kembali'] ?><br>
                                <?php if (!empty($r['jam_pinjam'])): ?>
                                    <small class="text-muted">
                                        <?= $r['jam_pinjam'] ?> - <?= $r['jam_kembali'] ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= $r['tanggal_kembali'] ?></td>
                            <td class="text-center"><?= $r['jam_kembali'] ?? '-' ?></td>
                            <td class="text-center">
                                <a href="approval_perpanjangan_proses.php?id=<?= $r['id_peminjaman'] ?>&aksi=setuju"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Setujui perpanjangan ini?')">
                                    <i class="bi bi-check-circle me-1"></i>Setujui
                                </a>
                                <a href="approval_perpanjangan_proses.php?id=<?= $r['id_peminjaman'] ?>&aksi=tolak"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tolak perpanjangan ini?')">
                                    <i class="bi bi-x-circle me-1"></i>Tolak
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Tidak ada pengajuan perpanjangan
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== BACK BUTTON ===== -->
    <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-3">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
    </a>

</div>
</section>

<!-- ===== REVEAL ANIMATION ===== -->
<script>
document.querySelectorAll('.reveal').forEach(el => {
    setTimeout(() => el.classList.add('active'), 100);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
