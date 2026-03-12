<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id_peminjaman = $_POST['id_peminjaman'];
$jumlah_kembali = $_POST['jumlah_kembali'] ?? [];
$kondisi = $_POST['kondisi'] ?? [];
$complete_item = $_POST['complete_item'] ?? [];
$keterangan = $_POST['keterangan'] ?? '';

$p = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'")
);

// Ambil detail peralatan
$detail_alat = mysqli_query($koneksi, "
    SELECT * FROM detail_peminjaman WHERE id_peminjaman='$id_peminjaman'
");

// Jika tidak ada di detail, gunakan data lama
$use_old_format = (mysqli_num_rows($detail_alat) == 0);

if ($use_old_format) {
    // Format lama - satu item saja
    $kondisi_barang = $_POST['kondisi_barang'] ?? 'Baik';
    $complete = $_POST['complete'] ?? 0;
    
    mysqli_query($koneksi, "
        UPDATE peminjaman SET
            status='dikembalikan',
            kondisi_barang='$kondisi_barang',
            complete='$complete',
            tanggal_realisasi=NOW()
        WHERE id_peminjaman='$id_peminjaman'
    ");
    
    if ($complete == 1 && $p['jenis'] == 'Peralatan') {
        mysqli_query($koneksi, "
            UPDATE peralatan
            SET jumlah = jumlah + {$p['jumlah']}
            WHERE nama_peralatan='{$p['nama_item']}'
        ");
    }
    
    $pesan = ($complete == 1)
        ? "Pengembalian {$p['nama_item']} telah dikonfirmasi. Kondisi: $kondisi_barang."
        : "Pengembalian {$p['nama_item']} DITOLAK (Tidak Complete). Kondisi: $kondisi_barang.";
        
} else {
    // Format baru - multiple items
    $all_complete = true;
    $daftar_item = [];
    $item_kurang = [];
    
    // Update setiap detail item
    $detail_items = [];
    while ($detail = mysqli_fetch_assoc($detail_alat)) {
        $detail_items[] = $detail;
    }
    
    foreach ($detail_items as $detail) {
        $id_detail = $detail['id_detail'];
        
        $jumlah_kembali_item = $jumlah_kembali[$id_detail] ?? $detail['jumlah'];
        $kondisi_item = $kondisi[$id_detail] ?? 'Baik';
        $is_complete = isset($complete_item[$id_detail]) && $complete_item[$id_detail] == 1;
        
        // Update detail (hanya jika ada id_detail)
        if ($id_detail) {
            mysqli_query($koneksi, "
                UPDATE detail_peminjaman SET
                    kondisi_barang='$kondisi_item',
                    complete='$is_complete'
                WHERE id_detail='$id_detail'
            ");
        }
        
        // Update stok jika complete
        if ($is_complete && $detail['id_peralatan']) {
            mysqli_query($koneksi, "
                UPDATE peralatan
                SET jumlah = jumlah + $jumlah_kembali_item
                WHERE id_peralatan='{$detail['id_peralatan']}'
            ");
        }
        
        $daftar_item[] = $detail['nama_item'] . ' (' . $jumlah_kembali_item . '/' . $detail['jumlah'] . ')';
        
        if (!$is_complete || $jumlah_kembali_item < $detail['jumlah']) {
            $all_complete = false;
            $item_kurang[] = $detail['nama_item'];
        }
    }
    
    // Update status peminjaman
    $status_pengembalian = $all_complete ? 'lengkap_dikembalikan' : 'sebagian_dikembalikan';
    mysqli_query($koneksi, "
        UPDATE peminjaman SET
            status='dikembalikan',
            complete='$all_complete',
            status_pengembalian='$status_pengembalian',
            tanggal_realisasi=NOW()
        WHERE id_peminjaman='$id_peminjaman'
    ");
    
    // Buat notifikasi
    if ($all_complete) {
        $pesan = "Pengembalian peralatan telah dikonfirmasi dan LENGKAP. Item: " . implode(', ', $daftar_item);
    } else {
        $pesan = "Pengembalian peralatan BELUM LENGKAP. Item kurang: " . implode(', ', $item_kurang) . ". Silakan lengkapi pengembalian.";
    }
}

// Kirim notifikasi ke user
mysqli_query($koneksi, "
    INSERT INTO notifikasi (username, pesan, status, created_at)
    VALUES ('{$p['username']}', '$pesan', 'belum_dibaca', NOW())
");

header("Location: pengembalian.php");
exit;
