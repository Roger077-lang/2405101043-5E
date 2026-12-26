<?php
include 'koneksi.php';
$no_polisi = $_POST['no_polisi'];
$nama_pelanggan = $_POST['nama_pelanggan'];
$jenis_motor = $_POST['jenis_motor'];
$keluhan = $_POST['keluhan'];

mysqli_query($koneksi, "UPDATE sevicemotor SET nama_pelanggan='$nama_pelanggan', jenis_motor='$jenis_motor', keluhan='$keluhan' WHERE no_polisi='$no_polisi'");

header("location:index.php?pesan=update");
?>