<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Hitung notifikasi baru
$notifikasi = mysqli_query($koneksi, "
    SELECT COUNT(*) as total FROM peminjaman 
    WHERE status = 'Menunggu'
");

$data = mysqli_fetch_assoc($notifikasi);

echo json_encode([
    'success' => true,
    'total' => (int)$data['total']
]);

