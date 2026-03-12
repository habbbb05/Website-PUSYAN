<?php
include '../api/koneksi.php';

$events = [];

$query = mysqli_query($koneksi, "
    SELECT 
        p.id_peminjaman,
        p.username,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.jam_pinjam,
        p.jam_kembali,
        p.status,
        p.jenis,
        p.nama_item,
        p.keterangan,
        GROUP_CONCAT(CONCAT(dp.nama_item, ' (', dp.jumlah, ')') SEPARATOR ', ') as daftar_alat
    FROM peminjaman p
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    WHERE LOWER(p.status) IN ('menunggu','disetujui','dipinjam','pengajuan perpanjangan')
    GROUP BY p.id_peminjaman
");

while ($row = mysqli_fetch_assoc($query)) {
    // Format title lebih singkat
    $status = strtolower($row['status']);
    $statusText = ucfirst($status);
    
    // Warna berdasarkan status
    if ($status == 'menunggu') {
        $color = '#fff3cd';
        $textColor = '#856404';
    } else if ($status == 'disetujui') {
        $color = '#d1ecf1';
        $textColor = '#0c5460';
    } else {
        $color = '#f8d7da';
        $textColor = '#721c24';
    }

    // Title singkat: Jenis - Item
    if ($row['jenis'] == 'Peralatan' && !empty($row['daftar_alat'])) {
        $title = $row['jenis'] . ' - ' . $row['daftar_alat'];
        $nama_item_display = $row['daftar_alat'];
    } else {
        $title = $row['jenis'] . ' - ' . ($row['nama_item'] ?? '-');
        $nama_item_display = $row['nama_item'] ?? '-';
    }
    
    // Format tanggal dengan jam jika ada
    $start = $row['tanggal_pinjam'];
    $end = $row['tanggal_kembali'];
    
    // Jika ada jam, tambahkan ke datetime
    if (!empty($row['jam_pinjam'])) {
        $start .= 'T' . $row['jam_pinjam'];
    }
    if (!empty($row['jam_kembali'])) {
        $end .= 'T' . $row['jam_kembali'];
    } else {
        // Default end date +1 hari untuk fullcalendar
        $end = date('Y-m-d', strtotime($end . ' +1 day'));
    }

    $events[] = [
        'id' => $row['id_peminjaman'],
        'title' => $title,
        'start' => $start,
        'end' => $end,
        'color' => $color,
        'textColor' => $textColor,
        'extendedProps' => [
            'id_peminjaman' => $row['id_peminjaman'],
            'username' => $row['username'],
            'jenis' => $row['jenis'],
            'nama_item' => $nama_item_display,
            'tanggal_pinjam' => $row['tanggal_pinjam'],
            'tanggal_kembali' => $row['tanggal_kembali'],
            'jam_pinjam' => $row['jam_pinjam'] ?? '',
            'jam_kembali' => $row['jam_kembali'] ?? '',
            'status' => $row['status'],
            'keterangan' => $row['keterangan'] ?? ''
        ]
    ];
}

echo json_encode($events);

