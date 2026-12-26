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
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>
    <a href="index.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit data</h3>

    <?php
    include "koneksi.php";
    $no_polisi = $_GET['no_polisi'];
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM sevicemotor WHERE no_polisi='$no_polisi'") or die(mysqli_error($koneksi));
    while($data = mysqli_fetch_array($query_mysql)){
    ?>
    <form action="update.php" method="post">
        <table>
            <tr>
                <td>No polisi</td>
                <td><input type="text" name="no_polisi" value="<?php echo $data['no_polisi'] ?>"></td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td><input type="text" name="nama_pelanggan" value="<?php echo $data['nama_pelanggan'] ?>"></td>
            </tr>
            <tr>
                <td>Jenis Motor</td>
                <td><input type="text" name="jenis_motor" value="<?php echo $data['jenis_motor'] ?>"></td>
            </tr>
            <tr>
                <td>keluhan</td>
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