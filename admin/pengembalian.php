<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Peminjaman aktif yang perlu dikembalikan (user datang langsung ke PUSYAN)
$peminjaman_aktif = mysqli_query($koneksi, "
    SELECT p.*,
    IF(CURDATE() > p.tanggal_kembali, 'Terlambat', 'Tepat Waktu') AS status_waktu,
    GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE p.jenis = 'Peralatan'
    AND LOWER(p.status) IN ('disetujui','dipinjam')
    GROUP BY p.id_peminjaman
    ORDER BY p.tanggal_kembali ASC
");

$riwayat = mysqli_query($koneksi, "
    SELECT p.*,
    IF(p.tanggal_realisasi > p.tanggal_kembali, 'Terlambat', 'Tepat Waktu') AS status_waktu,
    GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE p.status = 'dikembalikan'
    GROUP BY p.id_peminjaman
    ORDER BY p.tanggal_realisasi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS Dashboard -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
        <div class="text-white">
            <?= htmlspecialchars($_SESSION['username']); ?>
        </div>
    </div>
</nav>

<!-- ================= SECTION ================= -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <!-- ================= TITLE ================= -->
    <h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-arrow-repeat text-primary"></i>
        Pengembalian Peminjaman
    </h3>
    <p class="section-subtitle">
        Konfirmasi pengembalian dan lihat riwayat pengembalian
    </p>

    <!-- ================= PEMINJAMAN AKTIF ================= -->
    <div class="card card-feature mb-4 reveal">
        <div class="card-header fw-semibold">
            <i class="bi bi-hourglass-split"></i>
            Peminjaman Aktif - Proses Pengembalian
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">
                <i class="bi bi-info-circle"></i> User datang langsung ke PUSYAN untuk mengembalikan. Admin akan mengecek kelengkapan dan kondisi setiap item.
            </p>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Peralatan</th>
                    <th>Tanggal</th>
                    <th>Status Waktu</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($peminjaman_aktif)>0): $no=1; ?>
                <?php while($r=mysqli_fetch_assoc($peminjaman_aktif)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['username']) ?></td>
                    <td class="text-start">
                        <?php 
                        if (!empty($r['daftar_alat'])) {
                            echo htmlspecialchars($r['daftar_alat']);
                        } else {
                            echo htmlspecialchars($r['nama_item'] ?? '-');
                        }
                        ?>
                    </td>
                    <td>
                        <?= date('d M Y', strtotime($r['tanggal_pinjam'])) ?><br>
                        s/d <?= date('d M Y', strtotime($r['tanggal_kembali'])) ?>
                    </td>
                    <td>
                        <span class="badge <?= $r['status_waktu']=='Terlambat'?'bg-danger':'bg-success' ?>">
                            <?= $r['status_waktu'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="pengembalian_detail.php?id=<?= $r['id_peminjaman'] ?>" 
                           class="btn btn-primary btn-sm">
                            <i class="bi bi-check-circle"></i> Proses Pengembalian
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="6" class="text-muted">
                        Tidak ada peminjaman aktif yang perlu dikembalikan
                    </td>
                </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= RIWAYAT ================= -->
    <div class="card card-feature reveal">
        <div class="card-header fw-semibold">
            <i class="bi bi-clock-history"></i>
            Riwayat Pengembalian
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Item</th>
                    <th>Status Waktu</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($riwayat)>0): $no=1; ?>
                <?php while($r=mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['username']) ?></td>
                    <td class="text-start">
                        <?php 
                        if (!empty($r['daftar_alat'])) {
                            echo htmlspecialchars($r['daftar_alat']);
                        } else {
                            echo htmlspecialchars($r['nama_item'] ?? '-');
                        }
                        ?>
                    </td>
                    <td>
                        <span class="badge <?= $r['status_waktu']=='Terlambat'?'bg-danger':'bg-success' ?>">
                            <?= $r['status_waktu'] ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($r['kondisi_barang'] ?? '-') ?></td>
                    <td>
                    <?php if ($r['complete'] == 1): ?>
                        <span class="badge bg-success">Complete</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Tidak Complete</span>
                    <?php endif; ?>
                    </td>

                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="6" class="text-muted">
                        Belum ada riwayat pengembalian
                    </td>
                </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= BACK ================= -->
    <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-4">
        Kembali ke Dashboard
    </a>

</div>
</section>

<!-- ================= REVEAL ================= -->
<script>
document.querySelectorAll('.reveal').forEach(el=>{
    setTimeout(()=>el.classList.add('active'),100);
});
</script>

</body>
</html>
