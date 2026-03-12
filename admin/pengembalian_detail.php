<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id_peminjaman = $_GET['id'] ?? 0;

// Ambil data peminjaman
$peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'
"));

if (!$peminjaman) {
    header("Location: pengembalian.php");
    exit;
}

// Ambil detail peralatan yang dipinjam
$detail_alat_query = mysqli_query($koneksi, "
    SELECT dp.*, p.nama_peralatan, p.jumlah as stok_tersedia
    FROM detail_peminjaman dp
    LEFT JOIN peralatan p ON dp.id_peralatan = p.id_peralatan
    WHERE dp.id_peminjaman='$id_peminjaman'
");

$detail_count = mysqli_num_rows($detail_alat_query);

// Jika tidak ada di detail_peminjaman, cek dari peminjaman lama (backward compatibility)
if ($detail_count == 0 && !empty($peminjaman['nama_item'])) {
    $detail_alat_query = mysqli_query($koneksi, "
        SELECT NULL as id_detail, 
               NULL as id_peralatan,
               '{$peminjaman['nama_item']}' as nama_item,
               '{$peminjaman['jumlah']}' as jumlah,
               NULL as kondisi_barang,
               NULL as complete,
               '{$peminjaman['nama_item']}' as nama_peralatan,
               (SELECT jumlah FROM peralatan WHERE nama_peralatan='{$peminjaman['nama_item']}') as stok_tersedia
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengembalian | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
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

    <h3 class="section-title d-flex align-items-center gap-2">
        <i class="bi bi-arrow-repeat text-primary"></i>
        Detail Pengembalian
    </h3>
    <p class="section-subtitle">
        User: <strong><?= htmlspecialchars($peminjaman['username']) ?></strong> | 
        Tanggal: <?= date('d M Y', strtotime($peminjaman['tanggal_pinjam'])) ?> - <?= date('d M Y', strtotime($peminjaman['tanggal_kembali'])) ?>
    </p>

    <form method="POST" action="pengembalian_proses.php">
        <input type="hidden" name="id_peminjaman" value="<?= $id_peminjaman ?>">
        
        <div class="card card-feature mb-4">
            <div class="card-header fw-semibold">
                <i class="bi bi-list-check"></i>
                Checklist Peralatan
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    <i class="bi bi-info-circle"></i> 
                    Periksa setiap item yang dikembalikan. Centang jika lengkap dan pilih kondisi barang.
                </p>
                
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Peralatan</th>
                            <th width="120">Jumlah Dipinjam</th>
                            <th width="150">Jumlah Dikembalikan</th>
                            <th width="180">Kondisi</th>
                            <th width="100">Lengkap?</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($alat = mysqli_fetch_assoc($detail_alat_query)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($alat['nama_item']) ?></strong></td>
                            <td class="text-center"><?= $alat['jumlah'] ?></td>
                            <td>
                                <input type="number" 
                                       name="jumlah_kembali[<?= $alat['id_detail'] ?? $no-1 ?>]" 
                                       class="form-control form-control-sm" 
                                       min="0" 
                                       max="<?= $alat['jumlah'] ?>"
                                       value="<?= $alat['jumlah'] ?>"
                                       required>
                            </td>
                            <td>
                                <select name="kondisi[<?= $alat['id_detail'] ?? $no-1 ?>]" 
                                        class="form-select form-select-sm" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                    <option value="Rusak Berat">Rusak Berat</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" 
                                       name="complete_item[<?= $alat['id_detail'] ?? $no-1 ?>]" 
                                       value="1" 
                                       checked
                                       class="form-check-input">
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-feature mb-4">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Pengembalian</label>
                    <textarea name="keterangan" class="form-control" rows="3" 
                              placeholder="Catatan tambahan (opsional)"></textarea>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success" 
                    onclick="return confirm('Konfirmasi pengembalian? Pastikan semua item sudah dicek.')">
                <i class="bi bi-check-circle"></i> Konfirmasi Pengembalian
            </button>
            <a href="pengembalian.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>

</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

