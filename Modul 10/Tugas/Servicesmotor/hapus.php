<?php
include 'koneksi.php';
$no_polisi = $_GET['no_polisi'];
mysqli_query($koneksi, "DELETE FROM sevicemotor WHERE no_polisi='$no_polisi'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>