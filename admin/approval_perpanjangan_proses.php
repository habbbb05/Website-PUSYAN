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
    // Setujui perpanjangan, kembalikan status ke Dipinjam atau Disetujui
    $status_baru = ($p['status'] == 'Pengajuan Perpanjangan') ? 'Dipinjam' : 'Disetujui';
    
    mysqli_query($koneksi,
        "UPDATE peminjaman SET status='$status_baru' WHERE id_peminjaman='$id'"
    );

    // BUAT NOTIFIKASI UNTUK USER
    $pesan = "Pengajuan perpanjangan peminjaman {$p['jenis']} - {$p['nama_item']} telah DISETUJUI. Tanggal kembali baru: {$p['tanggal_kembali']}.";
    mysqli_query($koneksi, "
        INSERT INTO notifikasi (username, pesan, status, created_at)
        VALUES ('{$p['username']}', '$pesan', 'belum_dibaca', NOW())
    ");
    
} else {
    // Tolak perpanjangan, kembalikan ke status sebelumnya
    // Ambil tanggal kembali lama dari keterangan atau tetap pakai yang sekarang
    mysqli_query($koneksi,
        "UPDATE peminjaman SET status='Dipinjam' WHERE id_peminjaman='$id'"
    );

    // BUAT NOTIFIKASI UNTUK USER
    $pesan = "Pengajuan perpanjangan peminjaman {$p['jenis']} - {$p['nama_item']} telah DITOLAK.";
    mysqli_query($koneksi, "
        INSERT INTO notifikasi (username, pesan, status, created_at)
        VALUES ('{$p['username']}', '$pesan', 'belum_dibaca', NOW())
    ");
}

header("Location: approval_perpanjangan.php");
exit;

