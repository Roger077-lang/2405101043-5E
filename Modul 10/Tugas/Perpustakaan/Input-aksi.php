<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST'){
    $id_anggota = $_POST['id_anggota'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $judul_buku = $_POST['judul_buku'];

    mysqli_query($koneksi, "insert into perpustakaan
    values ('$id_anggota', '$nama', '$alamat', '$judul_buku')");

    header("location: index.php? pesan = input");
}
?>