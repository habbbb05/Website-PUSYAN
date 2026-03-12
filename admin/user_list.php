<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= AMBIL DATA USER ================= */
$data = mysqli_query($koneksi, "
    SELECT 
        u.id_user,
        u.username,
        u.level,
        p.nama,
        p.nim,
        p.fakultas
    FROM users u
    LEFT JOIN profil_user p 
        ON u.id_user = p.id_user
    WHERE u.level = 'mahasiswa'
    ORDER BY u.username ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User | SIPASKA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Dashboard -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold">SIPASKA</a>
    </div>
</nav>

<!-- ================= SECTION ================= -->
<section class="section" style="padding-top:120px;">
<div class="container">

    <h3 class="section-title">Daftar User</h3>
    <p class="section-subtitle">Data pengguna mahasiswa</p>

    <div class="card card-feature p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Fakultas</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($data) > 0): ?>
                <?php $no=1; while($u = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= $u['nama'] ?: '<span class="text-muted">-</span>' ?></td>
                        <td><?= $u['nim'] ?: '<span class="text-muted">-</span>' ?></td>
                        <td><?= $u['fakultas'] ?: '<span class="text-muted">-</span>' ?></td>
                        <td>
                            <a href="user_detail.php?username=<?= urlencode($u['username']) ?>"
                               class="btn btn-primary-sipaska btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-muted">
                            Tidak ada data user
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

        <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-3">
            Kembali ke Dashboard
        </a>
    </div>

</div>
</section>

</body>
</html>
