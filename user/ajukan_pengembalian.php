<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$id = $_POST['id_peminjaman'];

// ubah status jadi pengajuan pengembalian
mysqli_query($koneksi, "
    UPDATE peminjaman
    SET status = 'Pengajuan Pengembalian'
    WHERE id_peminjaman = '$id'
");

header("Location: detail_peminjaman.php");
exit;