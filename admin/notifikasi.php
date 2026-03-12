<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua notifikasi peminjaman menunggu
$notifikasi = mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    WHERE status = 'Menunggu'
    ORDER BY id_peminjaman DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Peminjaman | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="dashboard_admin.php">
            <i class="bi bi-building me-2"></i>SIPASKA
        </a>
        <div class="d-flex align-items-center text-white">
            <i class="bi bi-person-circle me-2"></i>
            <?= htmlspecialchars($_SESSION['username']); ?>
            <a href="../api/logout.php" class="btn btn-light btn-sm ms-3" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </div>
    </div>
</nav>

<section class="section" style="padding-top:120px;">
<div class="container">
    <h3 class="section-title">
        <i class="bi bi-bell me-2"></i>Notifikasi Peminjaman
    </h3>
    <p class="section-subtitle">Pengajuan peminjaman yang menunggu persetujuan</p>

    <div class="card card-feature">
        <div class="card-body">
            <?php if (mysqli_num_rows($notifikasi) > 0): ?>
                <div class="list-group">
                    <?php while($n = mysqli_fetch_assoc($notifikasi)): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">
                                        <i class="bi bi-<?= $n['jenis'] == 'Ruangan' ? 'door-open' : 'tools' ?> me-2"></i>
                                        <?= htmlspecialchars($n['jenis']) ?> - <?= htmlspecialchars($n['nama_item']) ?>
                                    </h6>
                                    <p class="mb-1">
                                        <strong>User:</strong> <?= htmlspecialchars($n['username']) ?><br>
                                        <strong>Tanggal:</strong> <?= $n['tanggal_pinjam'] ?> - <?= $n['tanggal_kembali'] ?><br>
                                        <?php if (!empty($n['jam_pinjam'])): ?>
                                            <strong>Jam:</strong> <?= $n['jam_pinjam'] ?> - <?= $n['jam_kembali'] ?><br>
                                        <?php endif; ?>
                                        <strong>Keterangan:</strong> <?= htmlspecialchars($n['keterangan']) ?>
                                    </p>
                                </div>
                                <div>
                                    <a href="<?= $n['jenis'] == 'Ruangan' ? 'approval_ruangan.php' : 'approval_peralatan.php' ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-check-circle"></i> Review
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-check-circle-fill" style="font-size: 48px; color: #28a745;"></i>
                    <p class="mt-3">Tidak ada notifikasi baru</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-3">
        Kembali ke Dashboard
    </a>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

