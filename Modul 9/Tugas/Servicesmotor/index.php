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
        <h3>www.ServicesMotor.id</h3>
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

    <h3>Data Kendaraan</h3>
    <table border="1" class="table">
        <tr>
            <th>No Polisi</th>
            <th>Nama Pelanggan</th>
            <th>Jenis Motor</th>
            <th>Keluhan</th>
        </tr>
        <?php 
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM sevicemotor") or die(mysqli_error($koneksi));
        while($data = mysqli_fetch_array($query_mysql)){
        ?>
        <tr>
            <td><?php echo $data['no_polisi']; ?></td>
            <td><?php echo $data['nama_pelanggan']; ?></td>
            <td><?php echo $data['jenis_motor']; ?></td>
            <td><?php echo $data['keluhan']; ?></td>
        <td>
				<a class="edit" href="edit.php?no_polisi=<?php echo $data['no_polisi']; ?>">Edit</a> |
				<a class="hapus" href="hapus.php?no_polisi=<?php echo $data['no_polisi']; ?>">Hapus</a>					
			</td>
		</tr>
		<?php } ?>
    </table>
</body>
</html>