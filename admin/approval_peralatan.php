<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "
    SELECT p.*, 
           GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE p.jenis='Peralatan' AND p.status='Menunggu'
    GROUP BY p.id_peminjaman
    ORDER BY p.id_peminjaman DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Approval Peralatan | SIPASKA</title>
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
        <i class="bi bi-check-square text-primary"></i>
        Approval Peminjaman Peralatan
    </h3>
    <p class="section-subtitle">
        Persetujuan pengajuan peminjaman peralatan
    </p>

    <!-- ===== TABLE CARD ===== -->
    <div class="card card-feature reveal">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>User</th>
                        <th>Peralatan</th>
                        <th width="100">Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Jam</th>
                        <th>Keterangan</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php $no=1; while($r = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($r['username']) ?></td>
                            <td>
                                <?php 
                                if (!empty($r['daftar_alat'])) {
                                    echo htmlspecialchars($r['daftar_alat']);
                                } else {
                                    echo htmlspecialchars($r['nama_item'] ?? '-');
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <?php 
                                // Hitung total jumlah dari detail
                                $total_jumlah = 0;
                                if (!empty($r['daftar_alat'])) {
                                    $details = mysqli_query($koneksi, "SELECT jumlah FROM detail_peminjaman WHERE id_peminjaman='{$r['id_peminjaman']}'");
                                    while ($d = mysqli_fetch_assoc($details)) {
                                        $total_jumlah += $d['jumlah'];
                                    }
                                    echo $total_jumlah;
                                } else {
                                    echo $r['jumlah'] ?? 0;
                                }
                                ?>
                            </td>
                            <td class="text-center"><?= $r['tanggal_pinjam'] ?></td>
                            <td class="text-center"><?= $r['tanggal_kembali'] ?></td>
                            <td class="text-center">
                                <?php if (!empty($r['jam_pinjam'])): ?>
                                    <?= $r['jam_pinjam'] ?> - <?= $r['jam_kembali'] ?? '-' ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($r['keterangan']) ?></td>
                            <td class="text-center">
                                <a href="approval_proses.php?id=<?= $r['id_peminjaman'] ?>&aksi=setuju"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Setujui peminjaman ini?')">
                                   <i class="bi bi-check-circle me-1"></i>Setujui
                                </a>
                                <a href="approval_proses.php?id=<?= $r['id_peminjaman'] ?>&aksi=tolak"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Tolak peminjaman ini?')">
                                   <i class="bi bi-x-circle me-1"></i>Tolak
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Tidak ada pengajuan peminjaman peralatan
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
document.querySelectorAll('.reveal').forEach(el=>{
    setTimeout(()=>el.classList.add('active'),100);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
