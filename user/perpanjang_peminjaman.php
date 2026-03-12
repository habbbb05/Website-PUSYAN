<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$id_peminjaman = $_GET['id'] ?? '';

if (empty($id_peminjaman)) {
    header("Location: detail_peminjaman.php");
    exit;
}

// Ambil data peminjaman
$peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    WHERE id_peminjaman = '$id_peminjaman' 
    AND username = '$username'
    AND LOWER(status) IN ('disetujui','dipinjam')
"));

if (!$peminjaman) {
    header("Location: detail_peminjaman.php");
    exit;
}

$pesan = "";
$error = "";

if (isset($_POST['perpanjang'])) {
    $tgl_kembali_baru = $_POST['tanggal_kembali_baru'];
    $jam_kembali_baru = $_POST['jam_kembali_baru'] ?? '';
    $alasan = $_POST['alasan'] ?? '';
    
    // Validasi
    if ($tgl_kembali_baru <= $peminjaman['tanggal_kembali']) {
        $error = "Tanggal kembali baru harus lebih besar dari tanggal kembali lama";
    } else {
        // Cek bentrokan
        $cek_bentrok = mysqli_query($koneksi, "
            SELECT * FROM peminjaman 
            WHERE nama_item = '{$peminjaman['nama_item']}'
            AND jenis = '{$peminjaman['jenis']}'
            AND id_peminjaman != '$id_peminjaman'
            AND LOWER(status) IN ('menunggu','disetujui','dipinjam')
            AND (
                (tanggal_pinjam <= '$tgl_kembali_baru' AND tanggal_kembali >= '{$peminjaman['tanggal_kembali']}')
            )
        ");
        
        $bentrok = false;
        while ($row = mysqli_fetch_assoc($cek_bentrok)) {
            if ($peminjaman['tanggal_kembali'] == $row['tanggal_pinjam'] && 
                !empty($jam_kembali_baru) && !empty($row['jam_pinjam'])) {
                if ($jam_kembali_baru > $row['jam_pinjam']) {
                    $bentrok = true;
                    break;
                }
            } else {
                $bentrok = true;
                break;
            }
        }
        
        if ($bentrok) {
            $error = "⚠️ BENTROKAN JADWAL! Tanggal/jam yang dipilih sudah dipinjam oleh user lain";
        } else {
            // Update peminjaman dengan status perpanjangan
            mysqli_query($koneksi, "
                UPDATE peminjaman 
                SET tanggal_kembali = '$tgl_kembali_baru',
                    jam_kembali = '$jam_kembali_baru',
                    status = 'Pengajuan Perpanjangan',
                    keterangan = CONCAT(keterangan, ' | PERPANJANGAN: ', '$alasan')
                WHERE id_peminjaman = '$id_peminjaman'
            ");
            
            $pesan = "Pengajuan perpanjangan berhasil dikirim. Menunggu persetujuan admin.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpanjang Peminjaman | SIPASKA</title>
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
    </div>
</nav>

<section class="section" style="padding-top:120px;">
<div class="container">
    <h3 class="section-title">
        <i class="bi bi-calendar-plus me-2"></i>Perpanjang Peminjaman
    </h3>
    <p class="section-subtitle">Perpanjang waktu peminjaman Anda</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($pesan): ?>
        <div class="alert alert-success"><?= $pesan ?></div>
    <?php endif; ?>

    <div class="card card-feature p-4">
        <h5 class="mb-3">Detail Peminjaman Saat Ini</h5>
        <table class="table table-sm mb-4">
            <tr>
                <td width="30%"><strong>Jenis:</strong></td>
                <td><?= htmlspecialchars($peminjaman['jenis']) ?></td>
            </tr>
            <tr>
                <td><strong>Nama Item:</strong></td>
                <td><?= htmlspecialchars($peminjaman['nama_item']) ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal Pinjam:</strong></td>
                <td><?= $peminjaman['tanggal_pinjam'] ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal Kembali (Lama):</strong></td>
                <td><?= $peminjaman['tanggal_kembali'] ?></td>
            </tr>
            <?php if (!empty($peminjaman['jam_pinjam'])): ?>
            <tr>
                <td><strong>Jam Pinjam:</strong></td>
                <td><?= $peminjaman['jam_pinjam'] ?></td>
            </tr>
            <?php endif; ?>
            <?php if (!empty($peminjaman['jam_kembali'])): ?>
            <tr>
                <td><strong>Jam Kembali (Lama):</strong></td>
                <td><?= $peminjaman['jam_kembali'] ?></td>
            </tr>
            <?php endif; ?>
        </table>

        <hr>

        <form method="POST">
            <h5 class="mb-3">Data Perpanjangan</h5>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Kembali Baru</label>
                    <input type="date" name="tanggal_kembali_baru" 
                           class="form-control" 
                           min="<?= $peminjaman['tanggal_kembali'] ?>"
                           required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jam Kembali Baru</label>
                    <input type="time" name="jam_kembali_baru" 
                           class="form-control"
                           value="<?= $peminjaman['jam_kembali'] ?? '' ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alasan Perpanjangan</label>
                <textarea name="alasan" class="form-control" rows="3" 
                          placeholder="Jelaskan alasan perpanjangan..." required></textarea>
            </div>

            <button name="perpanjang" class="btn btn-primary-sipaska w-100 mb-2">
                <i class="bi bi-check-circle me-2"></i>Ajukan Perpanjangan
            </button>

            <a href="detail_peminjaman.php" class="btn btn-secondary w-100">
                Batal
            </a>
        </form>
    </div>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

