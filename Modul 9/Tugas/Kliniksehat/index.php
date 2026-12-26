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

    <h3>Data Pasien</h3>
    <table border="1" class="table">
        <tr>
            <th>ID Pasien</th>
            <th>Nama Pasien</th>
            <th>Umur</th>
            <th>Keluhan</th>
            <th>Opsi</th>
        </tr>
        <?php 
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM klinik") or die(mysqli_error($koneksi));
        while($data = mysqli_fetch_array($query_mysql)){
        ?>
        <tr>
            <td><?php echo $data['id_pasien']; ?></td>
            <td><?php echo $data['nama_pasien']; ?></td>
            <td><?php echo $data['umur']; ?></td>
            <td><?php echo $data['keluhan']; ?></td>
            <td>
				<a class="edit" href="edit.php?id_pasien=<?php echo $data['id_pasien']; ?>">Edit</a> |
				<a class="hapus" href="hapus.php?id_pasien=<?php echo $data['id_pasien']; ?>">Hapus</a>					
			</td>
		</tr>
		<?php } ?>
	</table>
</body>
</html>