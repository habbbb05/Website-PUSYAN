<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$pesan = "";
$error = "";

if (isset($_POST['ajukan'])) {

    $nama_ruangan = $_POST['nama_ruangan'];
    $tgl_pinjam = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $jam_pinjam = $_POST['jam_pinjam'] ?? '';
    $jam_kembali = $_POST['jam_kembali'] ?? '';
    $keterangan = $_POST['keterangan'];

    $hari_ini = date('Y-m-d');

    // ===== VALIDASI TANGGAL =====
    $waktu_sekarang = date('Y-m-d H:i');
    $waktu_pinjam = $tgl_pinjam . ' ' . $jam_pinjam;

    if ($waktu_pinjam < $waktu_sekarang) {
        $error = "Jam peminjaman tidak boleh pilih jam yang sudah lewat!";
    } elseif ($tgl_pinjam < $hari_ini) {
        $error = "Tanggal pinjam harus lebih dari atau sama dengan hari ini";
    } elseif ($tgl_kembali < $tgl_pinjam) {
        $error = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam";
    } elseif ($tgl_pinjam == $tgl_kembali && $jam_kembali <= $jam_pinjam) {
        $error = "Jam kembali harus lebih besar dari jam pinjam jika tanggal sama";
    } else {
        // ===== CEK BENTROKAN =====
        $cek_bentrok = mysqli_query($koneksi, "
            SELECT * FROM peminjaman 
            WHERE nama_item = '$nama_ruangan'
            AND jenis = 'Ruangan'
            AND LOWER(status) IN ('menunggu','disetujui','dipinjam')
            AND (
                (tanggal_pinjam = '$tgl_pinjam' AND tanggal_kembali = '$tgl_kembali')
                OR (tanggal_pinjam <= '$tgl_kembali' AND tanggal_kembali >= '$tgl_pinjam')
            )
        ");

        $bentrok = false;
        $bentrok_detail = [];

        while ($row = mysqli_fetch_assoc($cek_bentrok)) {
            // Cek bentrok jam jika tanggal sama
            if ($tgl_pinjam == $row['tanggal_pinjam'] && $tgl_kembali == $row['tanggal_kembali']) {
                if (!empty($row['jam_pinjam']) && !empty($row['jam_kembali']) && !empty($jam_pinjam) && !empty($jam_kembali)) {
                    // Cek overlap jam
                    if (!($jam_kembali <= $row['jam_pinjam'] || $jam_pinjam >= $row['jam_kembali'])) {
                        $bentrok = true;
                        $bentrok_detail[] = "Bentrok dengan peminjaman tanggal " . $row['tanggal_pinjam'] .
                            " jam " . $row['jam_pinjam'] . " - " . $row['jam_kembali'];
                    }
                } else {
                    // Jika salah satu tidak ada jam, berarti bentrok
                    $bentrok = true;
                    $bentrok_detail[] = "Bentrok dengan peminjaman tanggal " . $row['tanggal_pinjam'];
                }
            } else {
                // Range tanggal overlap
                $bentrok = true;
                $bentrok_detail[] = "Bentrok dengan peminjaman tanggal " . $row['tanggal_pinjam'] . " - " . $row['tanggal_kembali'];
            }
        }

        if ($bentrok) {
            $error = "⚠️ RUANGAN TELAH DIPINJAM!<br>" . implode("<br>", $bentrok_detail);
        } else {
            // ===== SIMPAN PEMINJAMAN =====
            mysqli_query($koneksi, "
                INSERT INTO peminjaman
                (username, jenis, nama_item, tanggal_pinjam, tanggal_kembali, jam_pinjam, jam_kembali, keterangan, status)
                VALUES
                ('$username', 'Ruangan', '$nama_ruangan',
                 '$tgl_pinjam', '$tgl_kembali', '$jam_pinjam', '$jam_kembali', '$keterangan', 'Menunggu')
            ");

            $pesan = "Pengajuan ruangan berhasil dikirim dan menunggu persetujuan admin";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengajuan Ruangan | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
        <div class="container">
            <a class="navbar-brand text-white fw-bold">SIPASKA</a>
            <div class="text-white"><?= htmlspecialchars($username); ?></div>
        </div>
    </nav>

    <section class="section" style="padding-top:120px;">
        <div class="container">

            <h3 class="section-title">Pengajuan Peminjaman Ruangan</h3>
            <p class="section-subtitle">Isi form dengan tanggal yang valid</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($pesan): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><?= $pesan ?>
                </div>
            <?php endif; ?>

            <div class="card card-feature p-4">
                <form method="POST" onsubmit="return validasiTanggal()">

                    <div class="mb-3">
                        <label class="form-label">Ruangan</label>
                        <select name="nama_ruangan" class="form-select" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php
                            $ruangan = mysqli_query($koneksi, "SELECT * FROM ruangan");
                            while ($r = mysqli_fetch_assoc($ruangan)) {
                                echo "<option value='{$r['nama_ruangan']}'>
                                {$r['nama_ruangan']}
                              </option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" id="tgl_pinjam" name="tanggal_pinjam" class="form-control"
                                min="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Kembali</label>
                            <input type="date" id="tgl_kembali" name="tanggal_kembali" class="form-control"
                                min="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Pinjam</label>
                            <input type="time" id="jam_pinjam" name="jam_pinjam" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Kembali</label>
                            <input type="time" id="jam_kembali" name="jam_kembali" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan / Keperluan</label>
                        <textarea name="keterangan" class="form-control" rows="3" required></textarea>
                    </div>

                    <button name="ajukan" class="btn btn-primary-sipaska w-100 mb-2">
                        Ajukan Ruangan
                    </button>

                    <a href="dashboard_user.php" class="btn btn-secondary w-100">
                        Kembali ke Dashboard
                    </a>

                </form>
            </div>

        </div>
    </section>

    <script>
        function validasiTanggal() {

            let tglPinjam = document.getElementById("tgl_pinjam").value;
            let tglKembali = document.getElementById("tgl_kembali").value;

            let hariIni = new Date();
            hariIni.setHours(0, 0, 0, 0);

            let pinjam = new Date(tglPinjam);
            let kembali = new Date(tglKembali);

            let jamPinjam = document.getElementById("jam_pinjam").value;

            let now = new Date();
            let selectedTime = new Date(tglPinjam + 'T' + jamPinjam);

            if (selectedTime < now) {
                alert("❌ Jam peminjaman tidak boleh pilih jam yang sudah lewat!");
                return false;
            }

            if (pinjam < hariIni) {
                alert("❌ Tanggal pinjam harus lebih dari atau sama dengan hari ini!");
                return false;
            }

            if (kembali < pinjam) {
                alert("❌ Tanggal kembali tidak boleh lebih awal dari tanggal pinjam!");
                return false;
            }

            return true;
        }
    </script>

</body>

</html>