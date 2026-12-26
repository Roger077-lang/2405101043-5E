<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST'){
    $id_pasien = $_POST['id_pasien'];
    $nama_pasien = $_POST['nama_pasien'];
    $umur = $_POST['umur'];
    $keluhan = $_POST['keluhan'];

    mysqli_query($koneksi, "insert into klinik
    values ('$id_pasien', '$nama_pasien', '$umur', '$keluhan')");

    header("location: index.php? pesan = input");
}
?>