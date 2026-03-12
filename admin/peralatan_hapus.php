<?php
include "../api/koneksi.php";
mysqli_query($koneksi,"DELETE FROM peralatan WHERE id_peralatan='$_GET[id]'");
header("Location: peralatan.php");
