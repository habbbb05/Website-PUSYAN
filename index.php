<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIPASKA | Sistem Informasi Peminjaman Sarana Kampus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="assets/css/styleindex.css">
</head>
<script>
const revealElements = document.querySelectorAll('.reveal');

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
}, {
    threshold: 0.15
});

revealElements.forEach(el => observer.observe(el));
</script>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#home">
            <i class="bi bi-building"></i> SIPASKA
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara">Cara Kerja</a></li>
                <li class="nav-item"><a class="nav-link" href="#manfaat">Manfaat</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="login.php" class="btn btn-light btn-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero position-relative overflow-hidden" id="home">

    <!-- BACKGROUND ICON KIRI -->
    <div class="bg-icon bg-left">
        <i class="bi bi-plus-circle"></i>
    </div>

    <!-- BACKGROUND ICON KANAN -->
    <div class="bg-icon bg-right">
        <i class="bi bi-grid"></i>
    </div>

    <!-- BACKGROUND ICON ATAS -->
    <div class="bg-icon bg-top">
        <i class="bi bi-x-lg"></i>
    </div>

    <!-- BACKGROUND ICON BAWAH -->
    <div class="bg-icon bg-bottom">
        <i class="bi bi-dash-circle"></i>
    </div>

    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="fw-bold display-4">SIPASKA</h1>
        <p class="lead">Sistem Informasi Peminjaman Sarana Kampus</p>
        <a href="login.php" class="btn btn-light btn-lg mt-3">
            Ajukan Peminjaman
        </a>
    </div>

</section>


<!-- ================= TENTANG ================= -->
<section id="tentang">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Tentang Kami</h2>
            <p class="text-muted">Pusat Layanan Kampus</p>
        </div>
        <p class="text-center">
            Pusat Layanan Kampus merupakan unit atau bagian di lingkungan perguruan tinggi yang bertanggung jawab dalam memberikan berbagai layanan pendukung kegiatan akademik dan non-akademik. Unit ini berperan sebagai pusat koordinasi dalam pengelolaan fasilitas, sarana, dan prasarana kampus yang digunakan oleh civitas akademika, seperti ruangan perkuliahan, aula, laboratorium, serta berbagai peralatan penunjang kegiatan pendidikan, penelitian, dan kemahasiswaan.

Selain pengelolaan fasilitas, Pusat Layanan Kampus juga berfungsi sebagai penghubung antara pengguna layanan-mahasiswa, dosen, dan tenaga kependidikan dengan sistem administrasi kampus. Melalui unit ini, proses permohonan layanan, pengajuan peminjaman, hingga pengaturan jadwal penggunaan sarana kampus dapat dilakukan secara terorganisir dan terkontrol. Hal ini bertujuan untuk memastikan bahwa setiap fasilitas digunakan secara efektif, tertib, dan sesuai dengan ketentuan yang berlaku.

Dalam era digital, peran Pusat Layanan Kampus semakin penting sebagai penggerak transformasi layanan berbasis teknologi informasi. Dengan dukungan sistem seperti SIPASKA, Pusat Layanan Kampus dapat meningkatkan kualitas pelayanan melalui proses yang lebih cepat, transparan, dan terdokumentasi dengan baik. Keberadaan unit ini diharapkan mampu mendukung kelancaran seluruh aktivitas kampus serta menciptakan lingkungan akademik yang efisien, nyaman, dan berkelanjutan.
        </p>
    </div>
</section>

<!-- ================= APA ITU ================= -->
<section class="section-soft">
    <div class="container">
        <div class="row text-center mb-4">
            <h2 class="fw-bold">Apa itu SIPASKA?</h2>
        </div>
        <p class="text-center">
            SIPASKA adalah sistem berbasis web yang digunakan untuk
            mengelola peminjaman ruangan dan peralatan kampus oleh civitas akademika
            secara efisien dan terkontrol. SIPASKA dikembangkan untuk membantu Pusat Layanan Kampus dalam mengelola proses peminjaman sarana dan prasarana secara digital, transparan, dan terintegrasi. Sistem ini hadir sebagai solusi atas pengelolaan peminjaman yang sebelumnya dilakukan secara manual, sehingga berpotensi menimbulkan keterlambatan, kesalahan pencatatan, serta kurangnya transparansi informasi.

Melalui SIPASKA, seluruh proses peminjaman—mulai dari pengajuan, verifikasi, persetujuan, hingga pengembalian—dapat dilakukan secara terstruktur dan terdokumentasi dengan baik. Hal ini bertujuan untuk meningkatkan efisiensi pelayanan, memudahkan pemantauan status peminjaman, serta memastikan ketersediaan sarana kampus dapat dikelola secara optimal.

Selain itu, SIPASKA dirancang agar mudah diakses oleh seluruh civitas akademika, baik mahasiswa, dosen, maupun tenaga kependidikan, dengan tampilan antarmuka yang sederhana dan informatif. Dengan adanya sistem ini, diharapkan tercipta tata kelola peminjaman sarana kampus yang lebih tertib, akuntabel, dan mendukung kelancaran kegiatan akademik maupun non-akademik di lingkungan kampus.
        </p>
    </div>
</section>

<!-- ================= FITUR ================= -->
<section id="fitur">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Fitur Unggulan</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-door-open"></i></div>
                    <h5>Peminjaman Ruangan</h5>
                    <p class="text-muted">Kelola peminjaman ruang kampus secara online.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-tools"></i></div>
                    <h5>Peminjaman Peralatan</h5>
                    <p class="text-muted">Peminjaman alat tercatat dan terkontrol.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                    <h5>Kalender Real-Time</h5>
                    <p class="text-muted">Cek ketersediaan sarana secara langsung.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CARA KERJA ================= -->
<section id="cara" class="section-soft">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Cara Kerja SIPASKA</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-3">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-box-arrow-in-right"></i></div>
                    <h5>Login</h5>
                    <p class="text-muted">Pengguna login ke SIPASKA menggunakan akun terdaftar.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-search"></i></div>
                    <h5>Pilih Sarana</h5>
                    <p class="text-muted">Pilih ruangan atau peralatan sesuai kebutuhan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-send-check"></i></div>
                    <h5>Ajukan</h5>
                    <p class="text-muted">Ajukan peminjaman melalui formulir online.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-feature h-100">
                    <div class="card-icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Disetujui</h5>
                    <p class="text-muted">Admin memverifikasi dan menyetujui permohonan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= MANFAAT ================= -->
<section id="manfaat">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Manfaat SIPASKA</h2>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-md-6 col-lg-4">
                <div class="card-feature h-100">
                    <div class="card-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5>Efisien & Paperless</h5>
                    <p class="text-muted">
                        Proses peminjaman dilakukan secara digital tanpa penggunaan kertas,
                        sehingga lebih cepat, rapi, dan ramah lingkungan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card-feature h-100">
                    <div class="card-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <h5>Transparan & Terintegrasi</h5>
                    <p class="text-muted">
                        Seluruh data peminjaman tercatat dalam satu sistem terpusat
                        yang dapat dipantau oleh pengguna dan pengelola.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card-feature h-100">
                    <div class="card-icon">
                        <i class="bi bi-hand-thumbs-up"></i>
                    </div>
                    <h5>Mudah Digunakan</h5>
                    <p class="text-muted">
                        Antarmuka sederhana dan intuitif memudahkan mahasiswa,
                        dosen, dan staf dalam mengajukan peminjaman.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->

<footer class="footer-clean">
    <div class="container text-center">

        <!-- BRAND -->
        <div class="footer-brand mb-4">
            <h3>
                <i class="bi bi-building me-2"></i>SIPASKA
            </h3>
        </div>

        <!-- KONTAK -->
        <div class="footer-contact mb-4">
            <p><i class="bi bi-envelope"></i> unnur.ac.id</p>
            <p><i class="bi bi-telephone"></i> (022) 603-4484</p>
        </div>

        <!-- SOSIAL -->
        <div class="footer-social mb-4">
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-twitter-x"></i></a>
        </div>

        <hr class="footer-divider">

        <!-- COPYRIGHT -->
        <small class="footer-copy">
            © <?= date('Y') ?> SIPASKA • Sistem Informasi Peminjaman Sarana Kampus
        </small>

    </div>
</footer>
