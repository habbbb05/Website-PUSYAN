<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil semua notifikasi user
$notifikasi = mysqli_query($koneksi, "
    SELECT * FROM notifikasi 
    WHERE username = '$username'
    ORDER BY created_at DESC
    LIMIT 50
");

// Update status jadi sudah dibaca
mysqli_query($koneksi, "
    UPDATE notifikasi 
    SET status = 'sudah_dibaca' 
    WHERE username = '$username' 
    AND status = 'belum_dibaca'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="dashboard_user.php">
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
        <i class="bi bi-bell me-2"></i>Notifikasi
    </h3>
    <p class="section-subtitle">Notifikasi terkait peminjaman Anda</p>

    <div class="card card-feature">
        <div class="card-body">
            <?php if (mysqli_num_rows($notifikasi) > 0): ?>
                <div class="list-group">
                    <?php while($n = mysqli_fetch_assoc($notifikasi)): 
                        $badge_class = $n['status'] == 'belum_dibaca' ? 'bg-primary' : 'bg-secondary';
                        $icon = '';
                        if (strpos($n['pesan'], 'disetujui') !== false) $icon = 'check-circle text-success';
                        elseif (strpos($n['pesan'], 'ditolak') !== false) $icon = 'x-circle text-danger';
                        elseif (strpos($n['pesan'], 'perpanjang') !== false) $icon = 'calendar-plus text-info';
                        elseif (strpos($n['pesan'], 'dikembalikan') !== false) $icon = 'arrow-repeat text-warning';
                        else $icon = 'info-circle text-primary';
                    ?>
                        <div class="list-group-item <?= $n['status'] == 'belum_dibaca' ? 'bg-light' : '' ?>">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-<?= $icon ?> me-3" style="font-size: 24px;"></i>
                                <div class="flex-grow-1">
                                    <p class="mb-1"><?= htmlspecialchars($n['pesan']) ?></p>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        <?= date('d M Y H:i', strtotime($n['created_at'])) ?>
                                    </small>
                                </div>
                                <?php if ($n['status'] == 'belum_dibaca'): ?>
                                    <span class="badge <?= $badge_class ?>">Baru</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bell-slash" style="font-size: 48px;"></i>
                    <p class="mt-3">Tidak ada notifikasi</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="dashboard_user.php" class="btn btn-secondary w-100 mt-3">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
