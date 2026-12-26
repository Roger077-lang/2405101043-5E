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
        <h3>www.Perpustakaan.id</h3>
    </div>
    <br/>

    <br/>

    <h3>Data Peminjamaan</h3>
    <table border="1" class="table">
        <tr>
            <th>ID Anggota</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Judul Buku</th>
        </tr>
        <?php 
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM perpustakaan") or die(mysqli_error($koneksi));
        $nomor = 1;
        while($data = mysqli_fetch_array($query_mysql)){
        ?>
        <tr>
            <td><?php echo $data['id_anggota']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['judul_buku']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>