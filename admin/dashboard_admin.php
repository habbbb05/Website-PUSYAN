<?php
session_start();
include "../api/koneksi.php";

// CEK LOGIN ADMIN
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}


// ===== HITUNG DATA =====
$jml_user = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE level='mahasiswa'")
)['total'];

$jml_peminjaman = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman")
)['total'];

$jml_ruangan = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM ruangan")
)['total'];

$jml_peralatan = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peralatan")
)['total'];
?>

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- BOOTSTRAP & ICON -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">

    <style>
        .card-feature{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .card-icon{
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 48px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">
            <i class="bi bi-building me-2"></i>SIPASKA
        </a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto me-4">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="notifikasi.php">
                        <i class="bi bi-bell"></i>
                        <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">
                            0
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ruangan.php">
                        <i class="bi bi-door-open"></i> Ruangan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="peralatan.php">
                        <i class="bi bi-tools"></i> Peralatan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="peminjaman.php">
                        <i class="bi bi-journal-arrow-up"></i> Peminjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pengembalian.php">
                        <i class="bi bi-arrow-repeat "></i> Pengembalian
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="scan_qr.php">
                        <i class="bi bi-qr-code-scan "></i> Scan QR
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="kalender.php">
                        <i class="bi bi-calendar-event "></i> Kalender
                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center text-white">
                <i class="bi bi-person-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['username']); ?>
                <a href="../api/logout.php" class="btn btn-light btn-sm ms-3"
                   onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- ================= CONTENT ================= -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <h2 class="section-title text-start mb-4">
    Selamat datang di SIPASKA, <?= htmlspecialchars($_SESSION['username']); ?>!
    </h2>

    <div class="row g-4">

        <div class="row g-4 mb-4">


    <div class="col-md-3">
        <a href="user_list.php" ">
            <div class="card card-feature p-4 text-center card-click">
                <div class="card-icon text-success">
                    <i class="bi bi-people"></i>
                </div>
                <h6 class="mb-1">Total User</h6>
                <h2><?= $jml_user ?></h2>
            </div>
        </a>
    </div>


    <div class="col-md-3">
        <div class="card card-feature p-4 text-center">
            <div class="card-icon text-success">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <h6>Total Peminjaman</h6>
            <h3><?= $jml_peminjaman ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-feature p-4 text-center">
            <div class="card-icon text-danger">
                <i class="bi bi-door-open"></i>
            </div>
            <h6>Total Ruangan</h6>
            <h3><?= $jml_ruangan ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-feature p-4 text-center">
            <div class="card-icon text-danger">
                <i class="bi bi-tools"></i>
            </div>
            <h6>Total Peralatan</h6>
            <h3><?= $jml_peralatan ?></h3>
        </div>
    </div>

</div>


        <!-- BARIS 1 -->
        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-door-open"></i></div>
                <h5>Manajemen Ruangan</h5>
                <a href="ruangan.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Kelola Ruangan
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-tools"></i></div>
                <h5>Manajemen Peralatan</h5>
                <a href="peralatan.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Kelola Peralatan
                </a>
            </div>
        </div>

        <!-- BARIS 2 (APPROVAL DIPECAH 2) -->
        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-check-circle"></i></div>
                <h5>Approval Ruangan</h5>
                <p class="text-muted small">Persetujuan peminjaman ruangan</p>
                <a href="approval_ruangan.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Approval Ruangan
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-check-square"></i></div>
                <h5>Approval Peralatan</h5>
                <p class="text-muted small">Persetujuan peminjaman peralatan</p>
                <a href="approval_peralatan.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Approval Peralatan
                </a>
            </div>
        </div>

        <!-- BARIS 3 -->
        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-clipboard-data"></i></div>
                <h5>Data Peminjaman</h5>
                <a href="peminjaman.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Lihat Data
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-arrow-repeat"></i></div>
                <h5>Pengembalian</h5>
                <a href="pengembalian.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Pengembalian
                </a>
            </div>
        </div>

        <!-- BARIS 5 - RECAP BULANAN -->
        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-bar-chart"></i></div>
                <h5>Recap Bulanan</h5>
                <p class="text-muted small">Laporan peminjaman bulanan</p>
                <a href="recap_bulanan.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Lihat Recap
                </a>
            </div>
        </div>

        <!-- BARIS 4 - PERPANJANGAN -->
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
 
        <div class="col-md-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-calendar-plus"></i></div>
                <h5>Approval Perpanjangan</h5>
                <p class="text-muted small">Persetujuan perpanjangan peminjaman</p>
                <a href="approval_perpanjangan.php" class="btn btn-primary-sipaska w-100 mt-3">
                    Approval Perpanjangan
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
// Update notifikasi badge
function updateNotifikasi() {
    fetch('../api/notifikasi.php')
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
