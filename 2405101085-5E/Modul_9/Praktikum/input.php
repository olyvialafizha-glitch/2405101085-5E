<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Ke Database dengan PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Input Data Ke Database dengan PHP</h1>
    <h2>Menambahkan Data Mahasiswa</h2>
    <h3>www.unipma.ac.id</h3>
</div>

<br>

<a href="index.php">Lihat Semua Data</a>

<h3>Input Data Baru</h3>

<form action="input-aksi.php" method="post">
    <table>
        <tr>
            <td>NIM</td>
            <td><input type="text" name="nim" required></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama" required></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="alamat" required></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"></td>
        </tr>
    </table>
</form>

</body>
</html>