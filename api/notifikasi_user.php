<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$username = $_SESSION['username'];

// Hitung notifikasi baru untuk user
$notifikasi = mysqli_query($koneksi, "
    SELECT COUNT(*) as total FROM notifikasi 
    WHERE username = '$username' 
    AND status = 'belum_dibaca'
");

$data = mysqli_fetch_assoc($notifikasi);

echo json_encode([
    'success' => true,
    'total' => (int)$data['total']
]);

