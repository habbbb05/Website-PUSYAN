<?php
session_start();
include "koneksi.php";

$id_user = $_POST['id_user'];
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$fakultas = $_POST['fakultas'];
$no_telp = $_POST['no_telp'];

$foto_nama = null;

if (!empty($_FILES['foto']['name'])) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_nama = "profil_" . $id_user . "." . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/img/profil/" . $foto_nama);
}

$cek = mysqli_query($koneksi, "SELECT * FROM profil_user WHERE id_user='$id_user'");

if (mysqli_num_rows($cek) > 0) {
    $sql = "UPDATE profil_user SET
            nama='$nama',
            nim='$nim',
            fakultas='$fakultas',
            no_telp='$no_telp'";

    if ($foto_nama) {
        $sql .= ", foto='$foto_nama'";
    }

    $sql .= " WHERE id_user='$id_user'";
} else {
    $sql = "INSERT INTO profil_user
            (id_user,nama,nim,fakultas,no_telp,foto)
            VALUES
            ('$id_user','$nama','$nim','$fakultas','$no_telp','$foto_nama')";
}

mysqli_query($koneksi, $sql);

header("Location: ../user/profil_user.php");
