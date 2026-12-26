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
        <h3>www.Perpustakaan.id</h3>
    </div>
    <br/>
    <a href="index.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit data</h3>

    <?php
    include "koneksi.php";
    $id_anggota = $_GET['id_anggota'];
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM perpustakaan WHERE id_anggota='$id_anggota'") or die(mysqli_error($koneksi));
    while($data = mysqli_fetch_array($query_mysql)){
    ?>
    <form action="update.php" method="post">
        <table>
            <tr>
                <td>ID Anggota</td>
                <td><input type="text" name="id_anggota" value="<?php echo $data['id_anggota'] ?>"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama'] ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat'] ?>"></td>
            </tr>
            <tr>
                <td>Judul Buku</td>
                <td><input type="text" name="judul_buku" value="<?php echo $data['judul_buku'] ?>"></td>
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