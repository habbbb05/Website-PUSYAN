<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query(
    $koneksi,
    "SELECT p.*,
            GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
     FROM peminjaman p
     LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
     WHERE LOWER(p.status) IN ('disetujui','dipinjam')
     GROUP BY p.id_peminjaman
     ORDER BY p.id_peminjaman DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman Disetujui | SIPASKA</title>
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

    <!-- ===== TITLE ===== -->
    <h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-clipboard-check text-primary"></i>
        Data Peminjaman Disetujui
    </h3>
    <p class="section-subtitle">
        Daftar peminjaman ruangan dan peralatan yang telah disetujui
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
                        <th>Nama Item</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php $no=1; while($p = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($p['username']) ?></td>
                            <td><?= $p['jenis'] ?></td>
                            <td>
                                <?php 
                                if ($p['jenis'] == 'Peralatan' && !empty($p['daftar_alat'])) {
                                    echo htmlspecialchars($p['daftar_alat']);
                                } else {
                                    echo htmlspecialchars($p['nama_item'] ?? '-');
                                }
                                ?>
                            </td>
                            <td class="text-center"><?= $p['tanggal_pinjam'] ?></td>
                            <td class="text-center"><?= $p['tanggal_kembali'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Tidak ada data peminjaman yang disetujui
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

    <!-- ===== BACK BUTTON ===== -->
    <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-3">
        Kembali ke Dashboard
    </a>

</div>
</section>

<!-- ===== REVEAL ANIMATION ===== -->
<script>
document.querySelectorAll('.reveal').forEach(el=>{
    setTimeout(()=>el.classList.add('active'),100);
});
</script>

</body>
</html>
