<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan data dari database</h2>
        <h3>www.KlinikSehat.id</h3>
    </div>
    <br/>

    <br/>

    <h3>Data Pasien</h3>
    <table border="1" class="table">
        <tr>
            <th>ID Pasien</th>
            <th>Nama Pasien</th>
            <th>Umur</th>
            <th>Keluhan</th>
        </tr>
        <?php 
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM klinik") or die(mysqli_error($koneksi));
        $nomor = 1;
        while($data = mysqli_fetch_array($query_mysql)){
        ?>
        <tr>
            <td><?php echo $data['id_pasien']; ?></td>
            <td><?php echo $data['nama_pasien']; ?></td>
            <td><?php echo $data['umur']; ?></td>
            <td><?php echo $data['keluhan']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>