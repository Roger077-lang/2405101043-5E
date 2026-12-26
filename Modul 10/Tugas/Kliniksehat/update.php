<?php
include 'koneksi.php';
$id_pasien = $_POST['id_pasien'];
$nama_pasien = $_POST['nama_pasien'];
$umur = $_POST['umur'];
$keluhan = $_POST['keluhan'];

mysqli_query($koneksi, "UPDATE klinik SET nama_pasien='$nama_pasien', umur='$umur', keluhan='$keluhan' WHERE id_pasien='$id_pasien'");

header("location:index.php?pesan=update");
?>