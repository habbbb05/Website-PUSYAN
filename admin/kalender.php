<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalender Peminjaman | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <!-- CSS SIPASKA (TIDAK DIUBAH) -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR (TANPA TOMBOL KEMBALI) -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
    </div>
</nav>

<section class="section" style="padding-top:120px;">
    <div class="container">
        <h3 class="section-title">Kalender Peminjaman</h3>
        <p class="section-subtitle">
            Tanggal yang sudah dibooking / dipinjam
        </p>

        <div class="calendar-container mb-4">
            <div id="calendar"></div>
        </div>

        <!-- 🔙 TOMBOL KEMBALI DI BAWAH -->
        <a href="dashboard_admin.php" class="btn btn-primary-sipaska w-100">
        Kembali ke Halaman Utama
        </a>

    </div>
</section>

<!-- Modal Detail Event -->
<div class="modal fade" id="eventDetailModal" tabindex="-1" aria-labelledby="eventDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventDetailModalLabel">
                    <i class="bi bi-calendar-event me-2"></i>Detail Peminjaman
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 id="modalTitle" class="mb-3"></h6>
                <table class="table table-sm">
                    <tr>
                        <td width="40%"><strong>Jenis:</strong></td>
                        <td id="modalJenis">-</td>
                    </tr>
                    <tr>
                        <td><strong>Nama Item:</strong></td>
                        <td id="modalItem">-</td>
                    </tr>
                    <tr>
                        <td><strong>User:</strong></td>
                        <td id="modalUser">-</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td id="modalTanggal">-</td>
                    </tr>
                    <tr>
                        <td><strong>Jam:</strong></td>
                        <td id="modalJam">-</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span id="modalStatusBadge" class="badge">-</span>
                            <span id="modalStatus" class="ms-2"></span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan:</strong></td>
                        <td id="modalKeterangan">-</td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS KALENDER -->
<script src="../assets/js/calendar.js"></script>

</body>
</html>