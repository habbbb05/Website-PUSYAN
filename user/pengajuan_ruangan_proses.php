<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$ruangan = $_POST['ruangan'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];
$ket = $_POST['keterangan'];
$user = $_SESSION['username'];

mysqli_query($koneksi, "
    INSERT INTO peminjaman
    (username, jenis, nama_item, tanggal_pinjam, tanggal_kembali, keterangan, status)
    VALUES
    ('$user','Ruangan','$ruangan','$tgl_pinjam','$tgl_kembali','$ket','Menunggu')
");

header("Location: dashboard_user.php");
exit;
