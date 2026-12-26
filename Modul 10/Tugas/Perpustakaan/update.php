<?php
include 'koneksi.php';
$id_anggota = $_POST['id_anggota'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$judul_buku = $_POST['judul_buku'];

mysqli_query($koneksi, "UPDATE perpustakaan SET nama='$nama', alamat='$alamat', judul_buku='$judul_buku' WHERE id_anggota='$id_anggota'");

header("location:index.php?pesan=update");
?>