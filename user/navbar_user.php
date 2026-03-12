<?php
$id_user = $_SESSION['id_user'];
$p = mysqli_query($koneksi,"SELECT foto FROM profil_user WHERE id_user='$id_user'");
$pf = mysqli_fetch_assoc($p);
?>

<a href="profil_user.php" class="text-white text-decoration-none me-3 d-flex align-items-center">
    <img src="<?= $pf && $pf['foto']
        ? '../uploads/'.$pf['foto']
        : '../assets/img/default-user.png' ?>"
        class="rounded-circle me-2"
        width="32" height="32"
        style="object-fit:cover;">
    <?= $_SESSION['username'] ?>
</a>
