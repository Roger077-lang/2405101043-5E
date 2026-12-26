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

    <?php 
	if(isset($_GET['pesan'])){
		$pesan = $_GET['pesan'];
		if($pesan == "input"){
			echo "Data berhasil di input.";
		}else if($pesan == "update"){
			echo "Data berhasil di update.";
		}else if($pesan == "hapus"){
			echo "Data berhasil di hapus.";
		}
	}
	?>
	<br/>
	<a class="tombol" href="input.php">+ Tambah Data Baru</a>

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
        while($data = mysqli_fetch_array($query_mysql)){
        ?>
        <tr>
            <td><?php echo $data['id_anggota']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['judul_buku']; ?></td>
        <td>
				<a class="edit" href="edit.php?id_anggota=<?php echo $data['id_anggota']; ?>">Edit</a> |
				<a class="hapus" href="hapus.php?id_anggota=<?php echo $data['id_anggota']; ?>">Hapus</a>					
			</td>
		</tr>
		<?php } ?>
    </table>
</body>
</html>