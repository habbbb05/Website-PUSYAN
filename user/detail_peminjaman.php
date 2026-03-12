<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

include '../api/koneksi.php';
$username = $_SESSION['username'];

/* PEMINJAMAN AKTIF */
$qAktif = mysqli_query($koneksi, "
    SELECT p.*, 
           GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE p.username = '$username'
    AND LOWER(p.status) IN ('menunggu','disetujui','dipinjam')
    GROUP BY p.id_peminjaman
    ORDER BY p.tanggal_pinjam DESC
");

/* RIWAYAT */
$qRiwayat = mysqli_query($koneksi, "
    SELECT p.*, 
           GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE p.username = '$username'
    AND LOWER(p.status) IN ('dikembalikan','ditolak')
    GROUP BY p.id_peminjaman
    ORDER BY p.tanggal_pinjam DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Peminjaman | SIPASKA</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/css/styledashboard.css" rel="stylesheet">

<style>
.section-title {
    font-weight: 600;
    color: #2c3e50;
}
.card-feature {
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
    border: none;
}
.card-header {
    border-radius: 16px 16px 0 0;
    font-weight: 600;
}
.table th {
    font-size: 13px;
    text-transform: uppercase;
    color: #6c757d;
}
.qr-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 12px;
    display: inline-block;
    text-align: center;
    max-width: 100%;
}
.qr-box {
    transition: transform 0.2s ease;
}
.qr-box:hover {
    transform: scale(1.05);
}
.qr-box img {
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.qr-large-box {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
}
@media (max-width: 768px) {
    .qr-box {
        padding: 10px;
    }
    .qr-box img {
        max-width: 120px !important;
    }
    .table-responsive {
        font-size: 0.875rem;
    }
    .table th,
    .table td {
        padding: 8px 4px;
        font-size: 0.8rem;
    }
    .table th {
        font-size: 0.75rem;
    }
    .badge {
        font-size: 0.7rem;
        padding: 4px 8px;
    }
    .btn-sm {
        font-size: 0.75rem;
        padding: 4px 8px;
    }
    .card-body {
        padding: 1rem;
    }
    .section {
        padding-top: 100px !important;
        padding-bottom: 40px !important;
    }
    .modal-dialog {
        margin: 1rem;
    }
    .qr-large-box {
        padding: 1.5rem !important;
    }
    #qrLargeImage {
        max-width: 100%;
        height: auto;
    }
}
</style>
</head>
<body>

<!-- NAVBAR (SAMA DENGAN DASHBOARD) -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
<div class="container">
    <a class="navbar-brand text-white fw-bold" href="dashboard_user.php">
        <i class="bi bi-building me-2"></i>SIPASKA
    </a>

    <button class="navbar-toggler text-white" data-bs-toggle="collapse" data-bs-target="#menu">
        <i class="bi bi-list"></i>
    </button>

    <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto me-4">
            <li class="nav-item"><a class="nav-link text-white" href="dashboard_user.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="pengajuan_ruangan.php"><i class="bi bi-door-open"></i> Ruangan</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="pengajuan_peralatan.php"><i class="bi bi-tools"></i> Peralatan</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="kalender.php"><i class="bi bi-calendar-check"></i> Kalender</a></li>
            <li class="nav-item"><a class="nav-link text-white active" href="#"><i class="bi bi-clock-history"></i> Riwayat</a></li>
        </ul>

        <div class="text-white d-flex align-items-center">
            <i class="bi bi-person-circle me-2"></i><?= htmlspecialchars($_SESSION['username']); ?>
            <a href="../api/logout.php" class="btn btn-light btn-sm ms-3"
               onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </div>
    </div>
</div>
</nav>

<!-- CONTENT -->
<section class="section" style="padding-top:120px; padding-bottom:60px;">
<div class="container">

<h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-clock-history me-2"></i>
        Detail Peminjaman
    </h3>
    <p class="section-subtitle">
        Lihat Detail Peminjaman Anda
    </p>

<!-- PEMINJAMAN AKTIF -->
<div class="card card-feature mb-5">
    <div class="card-header fw-semibold">
        <i class="bi bi-hourglass-split me-2"></i>Peminjaman Aktif
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th>No</th><th>Jenis</th><th>Nama</th><th>Tanggal</th><th>Status</th><th class="text-center">QR</th><th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php $no=1; if(mysqli_num_rows($qAktif)>0): while($row=mysqli_fetch_assoc($qAktif)):
                $status=strtolower($row['status']);
                $badge=$status=='menunggu'?'warning':($status=='disetujui'?'success':'primary');
                // QR Code berisi ID peminjaman untuk scanning
                $qrData = $row['id_peminjaman'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['jenis']) ?></td>
                <td><?= htmlspecialchars($row['nama_item']) ?></td>
                <td><?= date('d M Y',strtotime($row['tanggal_pinjam'])) ?> – <?= date('d M Y',strtotime($row['tanggal_kembali'])) ?></td>
                <td><span class="badge rounded-pill bg-<?= $badge ?>"><?= ucfirst($row['status']) ?></span></td>
                <td class="text-center">
                    <?php 
                    // QR Code hanya muncul jika status masih 'Disetujui' (belum di-scan)
                    // Setelah di-scan, status jadi 'Dipinjam' dan QR hilang (sekali pakai)
                    if($status == 'disetujui'): ?>
                        <div class="qr-box" style="cursor: pointer;" onclick="showQRModal('<?= htmlspecialchars($qrData, ENT_QUOTES) ?>', '<?= htmlspecialchars($row['nama_item'], ENT_QUOTES) ?>')">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($qrData) ?>&margin=2" 
                                 alt="QR Code" 
                                 class="img-fluid qr-thumbnail"
                                 style="max-width: 150px; height: auto;">
                            <p class="text-muted small mt-2 mb-0">Klik untuk memperbesar</p>
                            <p class="text-warning small mb-0"><i class="bi bi-exclamation-triangle"></i> Hanya sekali pakai</p>
                        </div>
                    <?php elseif($status == 'dipinjam'): ?>
                        <span class="badge bg-info">
                            <i class="bi bi-check-circle me-1"></i>Sudah di-scan
                        </span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <?php if($status=='dipinjam'||$status=='disetujui'): ?>
                    <a href="perpanjang_peminjaman.php?id=<?= $row['id_peminjaman'] ?>" 
                       class="btn btn-info btn-sm rounded-pill">
                        <i class="bi bi-calendar-plus"></i> Perpanjang
                    </a>
                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7" class="text-center text-muted">Tidak ada peminjaman aktif</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- RIWAYAT -->
<div class="card card-feature">
    <div class="card-header fw-semibold">
        <i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
            <tr><th>No</th><th>Jenis</th><th>Nama</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php $no=1; if(mysqli_num_rows($qRiwayat)>0): while($row=mysqli_fetch_assoc($qRiwayat)):
                $badge=$row['status']=='dikembalikan'?'success':'danger'; ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['jenis']) ?></td>
                <td>
                    <?php 
                    if ($row['jenis'] == 'Peralatan' && !empty($row['daftar_alat'])) {
                        echo htmlspecialchars($row['daftar_alat']);
                    } else {
                        echo htmlspecialchars($row['nama_item'] ?? '-');
                    }
                    ?>
                </td>
                <td><?= date('d M Y',strtotime($row['tanggal_pinjam'])) ?> – <?= date('d M Y',strtotime($row['tanggal_kembali'])) ?></td>
                <td><span class="badge rounded-pill bg-<?= $badge ?>"><?= ucfirst($row['status']) ?></span></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<a href="dashboard_user.php" class="btn btn-secondary w-100 mt-4">
        Kembali ke Dashboard
    </a>

</div>
</section>

<footer class="footer text-center">
    <p>&copy; <?= date('Y') ?> SIPASKA</p>
</footer>

<!-- Modal QR Code -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalLabel">
                    <i class="bi bi-qr-code me-2"></i>QR Code Peminjaman
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="text-muted mb-3" id="qrItemName"></p>
                <div class="qr-large-box p-4 bg-light rounded">
                    <img id="qrLargeImage" src="" alt="QR Code" class="img-fluid" style="max-width: 100%;">
                </div>
                <p class="text-info small mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>Tunjukkan QR code ini ke admin untuk pengambilan
                </p>
                <p class="text-warning small mt-2 mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>QR code hanya dapat digunakan sekali
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showQRModal(qrData, itemName) {
    const qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' + encodeURIComponent(qrData) + '&margin=3';
    document.getElementById('qrLargeImage').src = qrImageUrl;
    document.getElementById('qrItemName').textContent = itemName;
    const qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
    qrModal.show();
}
</script>
</body>
</html>
