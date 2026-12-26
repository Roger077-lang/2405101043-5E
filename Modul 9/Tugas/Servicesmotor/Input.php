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
        <h3> www.ServisMotor.id </h3>
    <div>

    <br>

    <a href = "index.php"> Lihat semua data </a>

    <br>

    <h3> Input data baru </h3>
    <form action = "Input-aksi.php" method = "post">
        <table>
            <tr>
                <td> No Polisi </td>
                <td> <input type = "tekt" name = "no_polisi"> </td>
            </tr>
            <tr>
                <td> Nama Pelanggan </td>
                <td> <input type = "tekt" name = "nama_pelanggan"> </td>
            </tr>
            <tr>
                <td> Jenis Motor </td>
                <td> <input type = "tekt" name = "jenis_motor"> </td>
            </tr>
            <tr>
                <td> Keluhan </td>
                <td> <input type = "tekt" name = "keluhan"> </td>
            </tr>
            <tr>
                <td></td>
                <td> <input type = "submit" value = "simpan"> </td>
            </tr>
        </table>
    </form>
</body>
</html>