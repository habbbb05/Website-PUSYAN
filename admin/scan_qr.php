<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Scan QR Code | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styledashboard.css" rel="stylesheet">

    <style>
        .scanner-container {
            max-width: 600px;
            margin: 0 auto;
        }

        #video {
            width: 100%;
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            background: #000;
            min-height: 300px;
            object-fit: cover;
        }

        .scanner-overlay {
            position: relative;
            margin: 20px 0;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
        }

        .scan-line {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 3px;
            background: #28a745;
            animation: scan 2s linear infinite;
        }

        @keyframes scan {

            0%,
            100% {
                transform: translateY(-100px);
            }

            50% {
                transform: translateY(100px);
            }
        }

        .result-card {
            display: none;
            margin-top: 20px;
        }

        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 90%;
            animation: slideIn 0.3s ease-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .notification.alert-warning {
            border-left: 4px solid #ffc107;
            background-color: #fff3cd;
        }

        .notification.alert-success {
            border-left: 4px solid #28a745;
        }

        .notification.alert-danger {
            border-left: 4px solid #dc3545;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .notification {
                right: 10px;
                left: 10px;
                min-width: auto;
            }

            .scanner-container {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="dashboard_admin.php">
                <i class="bi bi-building me-2"></i>SIPASKA
            </a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item"><a class="nav-link text-white" href="dashboard_admin.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="approval_ruangan.php">Approval</a></li>
                    <li class="nav-item"><a class="nav-link text-white active" href="scan_qr.php">Scan QR</a></li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <i class="bi bi-person-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['username']); ?>
                    <a href="../api/logout.php" class="btn btn-light btn-sm ms-3"
                        onclick="return confirm('Yakin ingin logout?')">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- NOTIFICATION -->
    <div id="notification" class="notification alert alert-dismissible fade" role="alert">
        <div id="notificationContent"></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <!-- CONTENT -->
    <section class="section" style="padding-top:120px; padding-bottom:60px;">
        <div class="container">
            <div class="scanner-container">
                <h3 class="section-title text-center mb-4">
                    <i class="bi bi-qr-code-scan me-2"></i>Scan QR Code Peminjaman
                </h3>
                <p class="text-center text-muted mb-4">
                    Scan QR code dari user untuk konfirmasi pengambilan barang/kunci ruangan
                </p>

                <!-- SCANNER -->
                <div class="card card-feature">
                    <div class="card-body text-center">
                        <div class="scanner-overlay">
                            <video id="video" autoplay playsinline muted></video>
                            <div class="scan-line"></div>
                            <div id="scanHint"
                                class="text-white position-absolute bottom-0 start-50 translate-middle-x mb-3"
                                style="display:none;">
                                <small><i class="bi bi-info-circle me-1"></i>Arahkan kamera ke QR code</small>
                            </div>
                        </div>
                        <canvas id="canvas" style="display:none;"></canvas>

                        <div class="mt-3">
                            <button id="startBtn" class="btn btn-primary-sipaska me-2">
                                <i class="bi bi-camera-video me-2"></i>Mulai Scan
                            </button>
                            <button id="stopBtn" class="btn btn-secondary" disabled>
                                <i class="bi bi-stop-circle me-2"></i>Stop Scan
                            </button>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Atau masukkan ID Peminjaman secara manual:</label>
                            <div class="input-group">
                                <input type="text" id="manualInput" class="form-control"
                                    placeholder="Masukkan ID Peminjaman">
                                <button id="manualBtn" class="btn btn-primary-sipaska">
                                    <i class="bi bi-check-lg"></i> Proses
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RESULT -->
                <div id="resultCard" class="result-card card card-feature">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>Detail Peminjaman
                        </h5>
                        <div id="resultContent"></div>
                    </div>
                </div>
            </div>

            <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </section>

    <footer class="footer text-center">
        <p>&copy; <?= date('Y') ?> SIPASKA</p>
    </footer>

    <!-- QR Scanner Library -->
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let video, canvas, context, scanning = false, stream;

        // Elements
        const startBtn = document.getElementById('startBtn');
        const stopBtn = document.getElementById('stopBtn');
        const manualInput = document.getElementById('manualInput');
        const manualBtn = document.getElementById('manualBtn');
        const resultCard = document.getElementById('resultCard');
        const resultContent = document.getElementById('resultContent');
        const notification = document.getElementById('notification');
        const notificationContent = document.getElementById('notificationContent');

        // Start scanning
        startBtn.addEventListener('click', () => {
            startScanning();
        });

        // Stop scanning
        stopBtn.addEventListener('click', () => {
            stopScanning();
        });

        // Manual input
        manualBtn.addEventListener('click', () => {
            const id = manualInput.value.trim();
            if (id) {
                processQRCode(id);
            } else {
                showNotification('Masukkan ID Peminjaman', 'warning');
            }
        });

        manualInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                manualBtn.click();
            }
        });

        function startScanning() {
            // Cek apakah browser support getUserMedia
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showNotification('Browser tidak mendukung akses kamera. Gunakan browser modern seperti Chrome, Firefox, atau Safari.', 'danger');
                return;
            }

            navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: 'environment' }, // Kamera belakang untuk mobile
                    width: { ideal: 1280, min: 640 },
                    height: { ideal: 720, min: 480 }
                }
            })
                .then(stream => {
                    video = document.getElementById('video');
                    canvas = document.getElementById('canvas');
                    context = canvas.getContext('2d');

                    // Simpan stream untuk bisa di-stop nanti
                    window.currentStream = stream;

                    video.srcObject = stream;
                    video.setAttribute('playsinline', 'true');
                    video.setAttribute('webkit-playsinline', 'true');

                    video.onloadedmetadata = () => {
                        video.play()
                            .then(() => {
                                scanning = true;
                                startBtn.disabled = true;
                                stopBtn.disabled = false;
                                document.getElementById('scanHint').style.display = 'block';
                                showNotification('Kamera aktif. Arahkan ke QR code untuk scan.', 'info');
                                scanQR();
                            })
                            .catch(err => {
                                console.error('Error playing video:', err);
                                showNotification('Gagal memulai kamera. Pastikan izin kamera sudah diberikan.', 'danger');
                            });
                    };
                })
                .catch(err => {
                    console.error('Error accessing camera:', err);
                    let errorMsg = 'Tidak dapat mengakses kamera. ';
                    if (err.name === 'NotAllowedError') {
                        errorMsg += 'Izin kamera ditolak. Silakan berikan izin di pengaturan browser.';
                    } else if (err.name === 'NotFoundError') {
                        errorMsg += 'Kamera tidak ditemukan.';
                    } else {
                        errorMsg += 'Pastikan izin kamera sudah diberikan.';
                    }
                    showNotification(errorMsg, 'danger');
                });
        }

        function stopScanning() {
            scanning = false;
            if (window.currentStream) {
                window.currentStream.getTracks().forEach(track => track.stop());
                window.currentStream = null;
            }
            if (video && video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
                video.srcObject = null;
            }
            document.getElementById('scanHint').style.display = 'none';
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }

        function scanQR() {
            if (!scanning) return;

            if (video && video.readyState === video.HAVE_ENOUGH_DATA) {
                canvas.height = video.videoHeight;
                canvas.width = video.videoWidth;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                const imageData = context.getImageData(0, 0, canvas.width, canvas.height);

                // Coba scan dengan jsQR - coba beberapa opsi untuk meningkatkan deteksi
                try {
                    // Coba tanpa inversion
                    let code = jsQR(imageData.data, imageData.width, imageData.height, {
                        inversionAttempts: "dontInvert",
                    });

                    // Jika tidak ketemu, coba dengan inversion
                    if (!code) {
                        code = jsQR(imageData.data, imageData.width, imageData.height, {
                            inversionAttempts: "attemptBoth",
                        });
                    }

                    if (code && code.data) {
                        console.log('QR Code detected:', code.data);
                        // Validasi bahwa data adalah angka (ID peminjaman)
                        if (/^\d+$/.test(code.data.trim())) {
                            processQRCode(code.data.trim());
                            return;
                        } else {
                            console.log('Invalid QR code data:', code.data);
                        }
                    }
                } catch (error) {
                    console.error('Error scanning QR:', error);
                }
            }

            requestAnimationFrame(scanQR);
        }

        function processQRCode(qrData) {
            // Stop scanning
            stopScanning();

            // Process the QR code
            fetch('../api/scan_qr.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id_peminjaman: qrData })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        if (data.peminjaman) {
                            displayResult(data.peminjaman);
                        }
                    } else {
                        // Jika QR sudah pernah di-scan (sekali pakai)
                        if (data.qr_used) {
                            // Notifikasi khusus untuk QR yang sudah di-scan
                            showNotification(
                                '⚠️ PERINGATAN: QR Code sudah pernah di-scan sebelumnya!<br>' +
                                '<small>QR code hanya dapat digunakan sekali untuk konfirmasi pengambilan.</small>',
                                'warning'
                            );
                            if (data.peminjaman) {
                                displayResult(data.peminjaman);
                            }
                        } else {
                            showNotification(data.message, 'danger');
                            resultCard.style.display = 'none';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan saat memproses QR code', 'danger');
                });
        }

        function displayResult(peminjaman) {
            if (!peminjaman) return;

            const status = peminjaman.status.toLowerCase();
            const badgeClass = status === 'disetujui' ? 'success' :
                status === 'dipinjam' ? 'primary' :
                    status === 'menunggu' ? 'warning' : 'secondary';

            resultContent.innerHTML = `
        <div class="row">
            <div class="col-md-6 mb-2">
                <strong>ID Peminjaman:</strong><br>
                <span class="badge bg-secondary">${peminjaman.id_peminjaman}</span>
            </div>
            <div class="col-md-6 mb-2">
                <strong>Status:</strong><br>
                <span class="badge bg-${badgeClass}">${peminjaman.status}</span>
            </div>
            <div class="col-md-6 mb-2">
                <strong>Username:</strong><br>
                ${peminjaman.username}
            </div>
            <div class="col-md-6 mb-2">
                <strong>Jenis:</strong><br>
                ${peminjaman.jenis}
            </div>
            <div class="col-md-12 mb-2">
                <strong>Detail Item:</strong>
                ${peminjaman.items && peminjaman.items.length > 0 ? `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mt-1 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Peralatan</th>
                                    <th style="width: 15%;">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${peminjaman.items.map(function(item) {
                                    return `
                                        <tr>
                                            <td>${item.nama_item}</td>
                                            <td>${item.jumlah}</td>
                                        </tr>
                                    `;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                ` : `
                    <div>${peminjaman.nama_item}</div>
                `}
            </div>
            <div class="col-md-6 mb-2">
                <strong>Tanggal Pinjam:</strong><br>
                ${peminjaman.tanggal_pinjam}
            </div>
            <div class="col-md-6 mb-2">
                <strong>Tanggal Kembali:</strong><br>
                ${peminjaman.tanggal_kembali}
            </div>
            ${peminjaman.keterangan ? `
            <div class="col-md-12 mb-2">
                <strong>Keterangan:</strong><br>
                ${peminjaman.keterangan}
            </div>
            ` : ''}
        </div>
    `;

            resultCard.style.display = 'block';
            manualInput.value = '';
        }

        function showNotification(message, type) {
            notification.className = `notification alert alert-${type} alert-dismissible fade show`;

            // Icon berdasarkan type
            let icon = 'info-circle';
            if (type === 'success') icon = 'check-circle';
            else if (type === 'danger') icon = 'exclamation-triangle';
            else if (type === 'warning') icon = 'exclamation-triangle-fill';

            notificationContent.innerHTML = `<i class="bi bi-${icon} me-2"></i>${message}`;

            // Auto hide setelah beberapa detik (lebih lama untuk warning)
            const hideDelay = type === 'warning' ? 8000 : 5000;
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(notification);
                bsAlert.close();
            }, hideDelay);
        }
    </script>

</body>

</html>