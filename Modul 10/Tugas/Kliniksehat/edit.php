<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data di Database dengan PHP</title>
</head>
<body>
    <div class="judul">
        <h1>Update Data di Database dengan PHP</h1>
        <h2>Update data dari database</h2>
        <h3>www.KlinikSehat.id</h3>
    </div>
    <br/>
    <a href="index.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit data</h3>

    <?php
    include "koneksi.php";
    $id_pasien = $_GET['id_pasien'];
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM klinik WHERE id_pasien='$id_pasien'") or die(mysqli_error($koneksi));
    while($data = mysqli_fetch_array($query_mysql)){
    ?>
    <form action="update.php" method="post">
        <table>
            <tr>
                <td>ID Pasien</td>
                <td><input type="text" name="id_pasien" value="<?php echo $data['id_pasien'] ?>"></td>
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td><input type="text" name="nama_pasien" value="<?php echo $data['nama_pasien'] ?>"></td>
            </tr>
            <tr>
                <td>Umur</td>
                <td><input type="text" name="umur" value="<?php echo $data['umur'] ?>"></td>
            </tr>
            <tr>
                <td>Keluhan</td>
                <td><input type="text" name="keluhan" value="<?php echo $data['keluhan'] ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
    <?php } ?>
</body>
</html>