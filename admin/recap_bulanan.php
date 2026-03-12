<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil bulan dan tahun dari parameter atau gunakan bulan/tahun saat ini
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// Validasi
$bulan = (int)$bulan;
$tahun = (int)$tahun;
if ($bulan < 1 || $bulan > 12) $bulan = date('m');
if ($tahun < 2020 || $tahun > 2100) $tahun = date('Y');

// Query untuk statistik bulanan
$statistik = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT 
        COUNT(DISTINCT p.id_peminjaman) as total_peminjaman,
        COUNT(DISTINCT p.username) as total_user,
        SUM(CASE WHEN p.jenis = 'Ruangan' THEN 1 ELSE 0 END) as total_ruangan,
        SUM(CASE WHEN p.jenis = 'Peralatan' THEN 1 ELSE 0 END) as total_peralatan,
        SUM(CASE WHEN p.status = 'dikembalikan' AND p.complete = 1 THEN 1 ELSE 0 END) as complete,
        SUM(CASE WHEN p.status = 'dikembalikan' AND p.complete = 0 THEN 1 ELSE 0 END) as tidak_complete,
        SUM(CASE WHEN p.tanggal_realisasi > p.tanggal_kembali THEN 1 ELSE 0 END) as terlambat
    FROM peminjaman p
    WHERE MONTH(p.tanggal_pinjam) = $bulan 
    AND YEAR(p.tanggal_pinjam) = $tahun
"));

// Query untuk detail peminjaman bulanan
$detail_peminjaman = mysqli_query($koneksi, "
    SELECT p.*,
           GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE MONTH(p.tanggal_pinjam) = $bulan 
    AND YEAR(p.tanggal_pinjam) = $tahun
    GROUP BY p.id_peminjaman
    ORDER BY p.tanggal_pinjam DESC
");

// Query untuk peralatan paling sering dipinjam
$peralatan_populer = mysqli_query($koneksi, "
    SELECT 
        dp.nama_item,
        SUM(dp.jumlah) as total_dipinjam,
        COUNT(DISTINCT dp.id_peminjaman) as frekuensi
    FROM detail_peminjaman dp
    INNER JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman
    WHERE MONTH(p.tanggal_pinjam) = $bulan 
    AND YEAR(p.tanggal_pinjam) = $tahun
    GROUP BY dp.nama_item
    ORDER BY total_dipinjam DESC
    LIMIT 10
");

// Query untuk user paling aktif
$user_aktif = mysqli_query($koneksi, "
    SELECT 
        p.username,
        COUNT(DISTINCT p.id_peminjaman) as total_pinjam
    FROM peminjaman p
    WHERE MONTH(p.tanggal_pinjam) = $bulan 
    AND YEAR(p.tanggal_pinjam) = $tahun
    GROUP BY p.username
    ORDER BY total_pinjam DESC
    LIMIT 10
");

$nama_bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Recap Bulanan | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
    
    <style>
        .stat-card {
            border-left: 4px solid #007bff;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card.success { border-left-color: #28a745; }
        .stat-card.warning { border-left-color: #ffc107; }
        .stat-card.danger { border-left-color: #dc3545; }
        .stat-card.info { border-left-color: #17a2b8; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
        <div class="text-white">
            <?= htmlspecialchars($_SESSION['username']); ?>
        </div>
    </div>
</nav>

<section class="section" style="padding-top:120px;">
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="section-title d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart text-primary"></i>
                Recap Bulanan
            </h3>
            <p class="section-subtitle mb-0">
                Laporan peminjaman bulan <?= $nama_bulan[$bulan-1] ?> <?= $tahun ?>
            </p>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="bulan" class="form-select" style="width:150px;">
                <?php for($i=1; $i<=12; $i++): ?>
                    <option value="<?= $i ?>" <?= $i==$bulan?'selected':'' ?>>
                        <?= $nama_bulan[$i-1] ?>
                    </option>
                <?php endfor; ?>
            </select>
            <input type="number" name="tahun" class="form-control" style="width:100px;" 
                   value="<?= $tahun ?>" min="2020" max="2100">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Filter
            </button>
        </form>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card info">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Peminjaman</h6>
                    <h2 class="mb-0"><?= $statistik['total_peminjaman'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total User</h6>
                    <h2 class="mb-0"><?= $statistik['total_user'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Complete</h6>
                    <h2 class="mb-0"><?= $statistik['complete'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Tidak Complete</h6>
                    <h2 class="mb-0"><?= $statistik['tidak_complete'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Peminjaman Ruangan</h6>
                    <h2 class="mb-0"><?= $statistik['total_ruangan'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Peminjaman Peralatan</h6>
                    <h2 class="mb-0"><?= $statistik['total_peralatan'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card warning">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Terlambat</h6>
                    <h2 class="mb-0"><?= $statistik['terlambat'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- DETAIL PEMINJAMAN -->
        <div class="col-md-8">
            <div class="card card-feature">
                <div class="card-header fw-semibold">
                    <i class="bi bi-list-ul"></i>
                    Detail Peminjaman
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>Jenis</th>
                                <th>Item</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($detail_peminjaman)>0): $no=1; ?>
                            <?php while($r=mysqli_fetch_assoc($detail_peminjaman)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($r['username']) ?></td>
                                <td><?= $r['jenis'] ?></td>
                                <td>
                                    <?php 
                                    if ($r['jenis'] == 'Peralatan' && !empty($r['daftar_alat'])) {
                                        echo htmlspecialchars($r['daftar_alat']);
                                    } else {
                                        echo htmlspecialchars($r['nama_item'] ?? '-');
                                    }
                                    ?>
                                </td>
                                <td><?= date('d M Y', strtotime($r['tanggal_pinjam'])) ?></td>
                                <td>
                                    <?php if ($r['status'] == 'dikembalikan'): ?>
                                        <?php if ($r['complete'] == 1): ?>
                                            <span class="badge bg-success">Complete</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Tidak Complete</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-warning"><?= ucfirst($r['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Tidak ada data peminjaman untuk periode ini
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="col-md-4">
            <!-- PERALATAN POPULER -->
            <div class="card card-feature mb-4">
                <div class="card-header fw-semibold">
                    <i class="bi bi-star"></i>
                    Peralatan Populer
                </div>
                <div class="card-body">
                    <?php if(mysqli_num_rows($peralatan_populer)>0): ?>
                    <ol class="mb-0">
                        <?php while($p=mysqli_fetch_assoc($peralatan_populer)): ?>
                        <li class="mb-2">
                            <strong><?= htmlspecialchars($p['nama_item']) ?></strong><br>
                            <small class="text-muted">
                                Dipinjam <?= $p['total_dipinjam'] ?>x (<?= $p['frekuensi'] ?> transaksi)
                            </small>
                        </li>
                        <?php endwhile; ?>
                    </ol>
                    <?php else: ?>
                    <p class="text-muted mb-0">Tidak ada data</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- USER AKTIF -->
            <div class="card card-feature">
                <div class="card-header fw-semibold">
                    <i class="bi bi-people"></i>
                    User Paling Aktif
                </div>
                <div class="card-body">
                    <?php if(mysqli_num_rows($user_aktif)>0): ?>
                    <ol class="mb-0">
                        <?php while($u=mysqli_fetch_assoc($user_aktif)): ?>
                        <li class="mb-2">
                            <strong><?= htmlspecialchars($u['username']) ?></strong><br>
                            <small class="text-muted"><?= $u['total_pinjam'] ?> peminjaman</small>
                        </li>
                        <?php endwhile; ?>
                    </ol>
                    <?php else: ?>
                    <p class="text-muted mb-0">Tidak ada data</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

