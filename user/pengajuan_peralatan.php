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

    // Ambil data alat yang dipilih (array)
    $alat_dipilih = $_POST['alat'] ?? [];
    $tgl_pinjam = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $jam_pinjam = $_POST['jam_pinjam'] ?? '';
    $jam_kembali = $_POST['jam_kembali'] ?? '';
    $keterangan = $_POST['keterangan'];

    $hari_ini = date('Y-m-d');

    // ===== VALIDASI =====
    if (empty($alat_dipilih)) {
        $error = "Pilih minimal satu peralatan";
    } elseif ($tgl_pinjam . ' ' . $jam_pinjam < date('Y-m-d H:i')) {
        $error = "Jam peminjaman tidak boleh pilih jam yang sudah lewat!";
    } elseif ($tgl_pinjam < $hari_ini) {
        $error = "Tanggal pinjam harus lebih dari atau sama dengan hari ini";
    } elseif ($tgl_kembali < $tgl_pinjam) {
        $error = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam";
    } elseif ($tgl_pinjam == $tgl_kembali && $jam_kembali <= $jam_pinjam) {
        $error = "Jam kembali harus lebih besar dari jam pinjam jika tanggal sama";
    } else {
        // ===== VALIDASI STOK UNTUK SETIAP ALAT =====
        $errors_stok = [];
        $valid_alat = [];

        foreach ($alat_dipilih as $alat_data) {
            $parts = explode('|', $alat_data);
            $id_peralatan = (int) $parts[0];
            $nama_alat = $parts[1];
            $jumlah = (int) $parts[2];

            // Cek stok tersedia
            $cek = mysqli_query(
                $koneksi,
                "SELECT jumlah, id_peralatan FROM peralatan WHERE id_peralatan='$id_peralatan'"
            );
            $data = mysqli_fetch_assoc($cek);

            if (!$data) {
                $errors_stok[] = "Peralatan '$nama_alat' tidak ditemukan";
                continue;
            }

            if ($jumlah > $data['jumlah']) {
                $errors_stok[] = "Jumlah '$nama_alat' melebihi stok tersedia (Stok: {$data['jumlah']})";
                continue;
            }

            // Cek bentrokan tanggal
            $cek_bentrok = mysqli_query($koneksi, "
                SELECT COALESCE(SUM(dp.jumlah), 0) as total_pinjam 
                FROM detail_peminjaman dp
                INNER JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman
                WHERE dp.id_peralatan = '$id_peralatan'
                AND p.jenis = 'Peralatan'
                AND LOWER(p.status) IN ('menunggu','disetujui','dipinjam')
                AND (
                    (p.tanggal_pinjam = '$tgl_pinjam' AND p.tanggal_kembali = '$tgl_kembali')
                    OR (p.tanggal_pinjam <= '$tgl_kembali' AND p.tanggal_kembali >= '$tgl_pinjam')
                )
            ");

            $bentrok_data = mysqli_fetch_assoc($cek_bentrok);
            $total_pinjam = $bentrok_data['total_pinjam'] ?? 0;

            // Juga cek dari tabel lama untuk backward compatibility
            $cek_bentrok_lama = mysqli_query($koneksi, "
                SELECT COALESCE(SUM(jumlah), 0) as total_pinjam 
                FROM peminjaman 
                WHERE nama_item = '$nama_alat'
                AND jenis = 'Peralatan'
                AND LOWER(status) IN ('menunggu','disetujui','dipinjam')
                AND (
                    (tanggal_pinjam = '$tgl_pinjam' AND tanggal_kembali = '$tgl_kembali')
                    OR (tanggal_pinjam <= '$tgl_kembali' AND tanggal_kembali >= '$tgl_pinjam')
                )
            ");
            $bentrok_lama = mysqli_fetch_assoc($cek_bentrok_lama);
            $total_pinjam += $bentrok_lama['total_pinjam'] ?? 0;

            if (($total_pinjam + $jumlah) > $data['jumlah']) {
                $errors_stok[] = "⚠️ ALAT TELAT DIPINJAM '$nama_alat'! Stok: {$data['jumlah']}, sudah dipinjam: $total_pinjam, diajukan: $jumlah";
            } else {
                $valid_alat[] = [
                    'id_peralatan' => $id_peralatan,
                    'nama_alat' => $nama_alat,
                    'jumlah' => $jumlah
                ];
            }
        }

        if (!empty($errors_stok)) {
            $error = implode("<br>", $errors_stok);
        } elseif (empty($valid_alat)) {
            $error = "Tidak ada peralatan yang valid untuk dipinjam";
        } else {
            // ===== SIMPAN PEMINJAMAN UTAMA =====
            mysqli_query($koneksi, "
                INSERT INTO peminjaman
                (username, jenis, tanggal_pinjam, tanggal_kembali, jam_pinjam, jam_kembali, keterangan, status, status_pengembalian)
                VALUES
                ('$username', 'Peralatan', '$tgl_pinjam', '$tgl_kembali', '$jam_pinjam', '$jam_kembali', '$keterangan', 'Menunggu', 'belum_dikembalikan')
            ");

            $id_peminjaman = mysqli_insert_id($koneksi);

            // ===== SIMPAN DETAIL PEMINJAMAN =====
            foreach ($valid_alat as $alat) {
                mysqli_query($koneksi, "
                    INSERT INTO detail_peminjaman
                    (id_peminjaman, id_peralatan, nama_item, jumlah)
                    VALUES
                    ('$id_peminjaman', '{$alat['id_peralatan']}', '{$alat['nama_alat']}', '{$alat['jumlah']}')
                ");
            }

            $pesan = "Pengajuan peralatan berhasil dikirim dan menunggu persetujuan admin";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengajuan Peralatan | SIPASKA</title>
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

            <h3 class="section-title">Pengajuan Peminjaman Peralatan</h3>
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
                        <label class="form-label">Pilih Peralatan (Bisa lebih dari satu)</label>
                        <div id="alat-container">
                            <!-- Container untuk alat yang dipilih -->
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="tambahAlat()">
                            <i class="bi bi-plus-circle"></i> Tambah Peralatan
                        </button>
                        <small class="form-text text-muted d-block mt-2">
                            Klik "Tambah Peralatan" untuk memilih lebih dari satu alat
                        </small>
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
                        Ajukan Peralatan
                    </button>

                    <a href="dashboard_user.php" class="btn btn-secondary w-100">
                        Kembali ke Dashboard
                    </a>

                </form>
            </div>

        </div>
    </section>

    <script>
        let alatCounter = 0;
        const semuaAlat = <?php
        $alat = mysqli_query($koneksi, "SELECT * FROM peralatan WHERE jumlah > 0 ORDER BY nama_peralatan");
        $alat_array = [];
        while ($a = mysqli_fetch_assoc($alat)) {
            $alat_array[] = [
                'id' => $a['id_peralatan'],
                'nama' => $a['nama_peralatan'],
                'stok' => $a['jumlah']
            ];
        }
        echo json_encode($alat_array);
        ?>;

        function tambahAlat() {
            alatCounter++;
            const container = document.getElementById('alat-container');
            const div = document.createElement('div');
            div.className = 'row mb-3 align-items-end';
            div.id = 'alat-row-' + alatCounter;

            div.innerHTML = `
        <div class="col-md-5">
            <label class="form-label">Peralatan</label>
            <select name="alat_id[]" class="form-select alat-select" required onchange="updateJumlahMax(this, ${alatCounter})">
                <option value="">-- Pilih Peralatan --</option>
                ${semuaAlat.map(a =>
                `<option value="${a.id}" data-nama="${a.nama}" data-stok="${a.stok}">${a.nama} (Stok: ${a.stok})</option>`
            ).join('')}
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah_alat[]" class="form-control jumlah-input" id="jumlah-${alatCounter}" min="1" max="1" value="1" required>
        </div>
        <div class="col-md-3">
            <button type="button" class="btn btn-danger btn-sm w-100" onclick="hapusAlat(${alatCounter})">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
    `;

            container.appendChild(div);
        }

        function hapusAlat(id) {
            const row = document.getElementById('alat-row-' + id);
            if (row) {
                row.remove();
            }
        }

        function updateJumlahMax(select, counter) {
            const jumlahInput = document.getElementById('jumlah-' + counter);
            const selectedOption = select.options[select.selectedIndex];
            const maxStok = selectedOption ? parseInt(selectedOption.getAttribute('data-stok')) : 0;

            if (jumlahInput) {
                jumlahInput.setAttribute('max', maxStok);
                if (parseInt(jumlahInput.value) > maxStok) {
                    jumlahInput.value = maxStok;
                }
            }
        }

        // Update form untuk menyimpan data dengan format yang benar
        document.querySelector('form').addEventListener('submit', function (e) {
            const selects = document.querySelectorAll('.alat-select');
            const jumlahs = document.querySelectorAll('.jumlah-input');

            // Buat hidden input untuk setiap alat dengan format id|nama|jumlah
            selects.forEach((select, index) => {
                if (select.value) {
                    const selectedOption = select.options[select.selectedIndex];
                    const nama = selectedOption.getAttribute('data-nama');
                    const jumlah = jumlahs[index] ? jumlahs[index].value : 1;

                    // Buat hidden input
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'alat[]';
                    hiddenInput.value = select.value + '|' + nama + '|' + jumlah;
                    select.closest('.row').appendChild(hiddenInput);
                }
            });

            // Hapus select dan jumlah input yang asli (biarkan hidden input saja)
            selects.forEach(select => {
                select.name = '';
                select.required = false;
            });
            jumlahs.forEach(input => {
                input.name = '';
                input.required = false;
            });
        });

        // Tambah alat pertama saat halaman dimuat
        window.onload = function () {
            tambahAlat();
        };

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

            // Validasi minimal satu alat dipilih
            const selects = document.querySelectorAll('.alat-select');
            let adaAlatDipilih = false;
            selects.forEach(select => {
                if (select.value && select.value !== '') adaAlatDipilih = true;
            });

            if (!adaAlatDipilih) {
                alert("❌ Pilih minimal satu peralatan!");
                return false;
            }

            return true;
        }
    </script>

</body>

</html>