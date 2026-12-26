<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Input data ke database dengan PHP </title>
</head>
<body>
    <div class="Judul">
        <h1> Input data ke databse dengan PHP </h1>
        <h2> Menampilkan data dari databse </h2>
        <h3> www.Perpustakaan.id </h3>
    <div>

    <br>

    <a href = "index.php"> Lihat semua data </a>

    <br>

    <h3> Input data baru </h3>
    <form action = "Input-aksi.php" method = "post">
        <table>
            <tr>
                <td> ID Anggota </td>
                <td> <input type = "tekt" name = "id_anggota"> </td>
            </tr>
            <tr>
                <td> Nama </td>
                <td> <input type = "tekt" name = "nama"> </td>
            </tr>
            <tr>
                <td> Alamat </td>
                <td> <input type = "tekt" name = "alamat"> </td>
            </tr>
            <tr>
                <td> Judul Buku </td>
                <td> <input type = "tekt" name = "judul_buku"> </td>
            </tr>
            <tr>
                <td></td>
                <td> <input type = "submit" value = "simpan"> </td>
            </tr>
        </table>
    </form>
</body>
</html>