<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">

        <a class="navbar-brand text-white fw-bold" href="dashboard_user.php">
            <i class="bi bi-building me-2"></i>SIPASKA
        </a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <!-- MENU KLIK -->
            <ul class="navbar-nav ms-auto me-4">
                <li class="nav-item">
                    <a class="nav-link text-white position-relative" href="notifikasi_user.php">
                        <i class="bi bi-bell"></i>
                        <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">
                            0
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="dashboard_user.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="pengajuan_ruangan.php">
                        <i class="bi bi-door-open"></i> Ruangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="pengajuan_peralatan.php">
                        <i class="bi bi-tools"></i> Peralatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="kalender.php">
                        <i class="bi bi-calendar-check"></i> Kalender
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="detail_peminjaman.php">
                        <i class="bi bi-clock-history"></i> Riwayat
                    </a>
                </li>
            </ul>

            <!-- USER -->
            <div class="d-flex align-items-center text-white">
    <a href="profil_user.php" class="text-white text-decoration-none me-3">
        <i class="bi bi-person-circle me-1"></i>
        <?= htmlspecialchars($_SESSION['username']); ?>
    </a>

    <a href="../api/logout.php"
       class="btn btn-light btn-sm"
       onclick="return confirm('Yakin ingin logout?')">
        Logout
    </a>
        </div>


        </div>
    </div>
</nav>


<!-- CONTENT -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <h2 class="section-title text-start mb-4">
    Selamat datang di SIPASKA, <?= htmlspecialchars($_SESSION['username']); ?>!
    </h2>


    <div class="row g-4">

        <!-- AJUKAN RUANGAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-door-open"></i></div>
                <h5>Peminjaman Ruangan</h5>
                <p>Ajukan peminjaman ruangan kampus</p>
                <a href="pengajuan_ruangan.php" class="btn btn-primary-sipaska w-100">
                    Ajukan Ruangan
                </a>
            </div>
        </div>

        <!-- AJUKAN PERALATAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-tools"></i></div>
                <h5>Peminjaman Peralatan</h5>
                <p>Ajukan peminjaman peralatan kampus</p>
                <a href="pengajuan_peralatan.php" class="btn btn-primary-sipaska w-100">
                    Ajukan Peralatan
                </a>
            </div>
        </div>

        <!-- KALENDER -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                <h5>Kalender</h5>
                <p>Lihat jadwal peminjaman</p>
                <a href="kalender.php" class="btn btn-primary-sipaska w-100">
                    Kalender
                </a>
            </div>
        </div>

        <!-- DETAIL PEMINJAMAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-clock-history"></i></div>
                <h5>Detail Peminjaman</h5>
                <p>Lihat status & riwayat peminjaman</p>
                <a href="detail_peminjaman.php" class="btn btn-primary-sipaska w-100">
                    Detail Peminjaman
                </a>
            </div>
        </div>

    </div>
</div>
</section>

<footer class="footer text-center">
    <p>&copy; <?= date('Y') ?> SIPASKA</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Update notifikasi badge untuk user
function updateNotifikasi() {
    fetch('../api/notifikasi_user.php')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('notifBadge');
            if (data.success && data.total > 0) {
                badge.textContent = data.total;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(err => console.error('Error:', err));
}

// Update setiap 10 detik
updateNotifikasi();
setInterval(updateNotifikasi, 10000);
</script>
</body>
</html>
