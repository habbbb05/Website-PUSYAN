<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id   = $_GET['id'];
$aksi = $_GET['aksi'];

$p = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'")
);

if ($aksi == 'setuju') {

    mysqli_query($koneksi,
        "UPDATE peminjaman SET status='Disetujui' WHERE id_peminjaman='$id'"
    );

    // PERALATAN → KURANGI STOK (dari detail_peminjaman)
    if ($p['jenis'] == 'Peralatan') {
        $detail_query = mysqli_query($koneksi, "
            SELECT id_peralatan, jumlah, nama_item 
            FROM detail_peminjaman 
            WHERE id_peminjaman='$id'
        ");
        
        $daftar_alat = [];
        $detail_count = 0;
        while ($detail = mysqli_fetch_assoc($detail_query)) {
            $detail_count++;
            if ($detail['id_peralatan']) {
                mysqli_query($koneksi,
                    "UPDATE peralatan 
                     SET jumlah = jumlah - {$detail['jumlah']} 
                     WHERE id_peralatan='{$detail['id_peralatan']}'"
                );
            }
            $daftar_alat[] = $detail['nama_item'] . ' (' . $detail['jumlah'] . ')';
        }
        
        // Fallback untuk data lama (backward compatibility)
        if ($detail_count == 0 && !empty($p['nama_item'])) {
            mysqli_query($koneksi,
                "UPDATE peralatan 
                 SET jumlah = jumlah - {$p['jumlah']} 
                 WHERE nama_peralatan='{$p['nama_item']}'"
            );
            $daftar_alat[] = $p['nama_item'] . ' (' . $p['jumlah'] . ')';
        }
        
        $item_list = !empty($daftar_alat) ? implode(', ', $daftar_alat) : ($p['nama_item'] ?? '');
    } else {
        $item_list = $p['nama_item'] ?? '';
    }

    // RUANGAN → UBAH STATUS
    if ($p['jenis'] == 'Ruangan') {
        mysqli_query($koneksi,
            "UPDATE ruangan SET status='Dipinjam'
             WHERE nama_ruangan='{$p['nama_item']}'"
        );
    }

    // BUAT NOTIFIKASI UNTUK USER
    $pesan = "Pengajuan peminjaman {$p['jenis']} - " . ($p['jenis'] == 'Peralatan' ? $item_list : $p['nama_item']) . " telah DISETUJUI. Silakan ambil barang/kunci sesuai jadwal.";
    mysqli_query($koneksi, "
        INSERT INTO notifikasi (username, pesan, status, created_at)
        VALUES ('{$p['username']}', '$pesan', 'belum_dibaca', NOW())
    ");

} else {
    mysqli_query($koneksi,
        "UPDATE peminjaman SET status='Ditolak' WHERE id_peminjaman='$id'"
    );

    // Ambil daftar alat untuk notifikasi
    $item_list = $p['nama_item'] ?? '';
    if ($p['jenis'] == 'Peralatan') {
        $detail_query = mysqli_query($koneksi, "
            SELECT nama_item, jumlah 
            FROM detail_peminjaman 
            WHERE id_peminjaman='$id'
        ");
        $daftar_alat = [];
        while ($detail = mysqli_fetch_assoc($detail_query)) {
            $daftar_alat[] = $detail['nama_item'] . ' (' . $detail['jumlah'] . ')';
        }
        if (!empty($daftar_alat)) {
            $item_list = implode(', ', $daftar_alat);
        }
    }

    // BUAT NOTIFIKASI UNTUK USER
    $pesan = "Pengajuan peminjaman {$p['jenis']} - $item_list telah DITOLAK. Silakan ajukan ulang dengan jadwal yang berbeda.";
    mysqli_query($koneksi, "
        INSERT INTO notifikasi (username, pesan, status, created_at)
        VALUES ('{$p['username']}', '$pesan', 'belum_dibaca', NOW())
    ");
}

header("Location: dashboard_admin.php");
exit;
