<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST'){
    $no_polisi = $_POST['no_polisi'];
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $jenis_motor = $_POST['jenis_motor'];
    $keluhan = $_POST['keluhan'];

    mysqli_query($koneksi, "insert into sevicemotor
    values ('$no_polisi', '$nama_pelanggan', '$jenis_motor', '$keluhan')");

    header("location: index.php? pesan = input");
}
?>