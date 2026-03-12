<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

// Cek admin
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    echo json_encode([
        'success' => false,
        'message' => 'Akses ditolak. Hanya admin yang dapat scan QR code.'
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$id_peminjaman = isset($input['id_peminjaman']) ? mysqli_real_escape_string($koneksi, $input['id_peminjaman']) : '';

if (empty($id_peminjaman)) {
    echo json_encode([
        'success' => false,
        'message' => 'ID Peminjaman tidak valid'
    ]);
    exit;
}

// Cari data peminjaman
$query = mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    WHERE id_peminjaman = '$id_peminjaman'
");

if (mysqli_num_rows($query) == 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Peminjaman tidak ditemukan'
    ]);
    exit;
}

$peminjaman = mysqli_fetch_assoc($query);
$status = strtolower(trim($peminjaman['status']));

// Ambil detail items jika jenis adalah Peralatan
if ($peminjaman['jenis'] == 'Peralatan') {
    $items_query = mysqli_query($koneksi, "
        SELECT * FROM detail_peminjaman 
        WHERE id_peminjaman = '$id_peminjaman'
    ");

    $items = [];
    while ($item = mysqli_fetch_assoc($items_query)) {
        $items[] = $item;
    }
    $peminjaman['items'] = $items;
}

// Jika status 'disetujui', ubah ke 'Dipinjam' (konfirmasi pengambilan)
if ($status == 'disetujui') {
    // Update status menjadi Dipinjam (QR sudah di-scan, sekali pakai)
    mysqli_query($koneksi, "
        UPDATE peminjaman 
        SET status = 'Dipinjam' 
        WHERE id_peminjaman = '$id_peminjaman'
    ");

    // Update status di tabel ruangan/peralatan jika perlu
    if ($peminjaman['jenis'] == 'Ruangan') {
        mysqli_query($koneksi, "
            UPDATE ruangan 
            SET status = 'Dipinjam' 
            WHERE nama_ruangan = '{$peminjaman['nama_item']}'
        ");
    }

    // Ambil data terbaru
    $peminjaman = mysqli_fetch_assoc(
        mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'")
    );

    echo json_encode([
        'success' => true,
        'message' => 'QR Code berhasil di-scan! Status peminjaman telah diubah menjadi "Dipinjam". QR code sekarang tidak dapat digunakan lagi.',
        'peminjaman' => $peminjaman,
        'qr_used' => true
    ]);
} elseif ($status == 'dipinjam') {
    // Jika sudah dipinjam, QR sudah pernah di-scan (sekali pakai)
    echo json_encode([
        'success' => false,
        'message' => '⚠️ QR Code sudah pernah di-scan sebelumnya! QR code hanya dapat digunakan sekali untuk konfirmasi pengambilan. Status peminjaman: ' . $peminjaman['status'],
        'peminjaman' => $peminjaman,
        'qr_used' => true
    ]);
} elseif ($status == 'menunggu') {
    // Jika masih menunggu persetujuan
    echo json_encode([
        'success' => false,
        'message' => 'Peminjaman masih menunggu persetujuan admin. QR code belum dapat digunakan.'
    ]);
} else {
    // Status lain (ditolak, dikembalikan, dll)
    echo json_encode([
        'success' => false,
        'message' => 'Status peminjaman tidak valid untuk pengambilan. Status: ' . $peminjaman['status']
    ]);
}

?>