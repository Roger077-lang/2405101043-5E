<?php
include 'koneksi.php';
$id_anggota = $_GET['id_anggota'];
mysqli_query($koneksi, "DELETE FROM perpustakaan WHERE id_anggota='$id_anggota'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>