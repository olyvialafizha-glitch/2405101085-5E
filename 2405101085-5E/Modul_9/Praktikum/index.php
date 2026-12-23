<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa UNIPMA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul">
    <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
    <h2>Menampilkan Data dari Database</h2>
    <h3>www.unipma.ac.id</h3>
    
    <br>

    <?php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "input") {
            echo "Data berhasil diinput.";
        } else if ($_GET['pesan'] == "update") {
            echo "Data berhasil diupdate.";
        } else if ($_GET['pesan'] == "hapus") {
            echo "Data berhasil dihapus.";
        }
    }
    ?>

    <br>

    <a href="input.php">+ Input Data Baru</a>

    <br><br>

</div>

<h3>Data Mahasiswa</h3>

<table border="1" class="table">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kelas</th>
        <th>Opsi</th>
    </tr>

    
    <?php
    include "koneksi.php";

    $query_mysql = mysqli_query($conn, "SELECT * FROM mahasiswa");

    while ($data = mysqli_fetch_assoc($query_mysql)) {
    ?>

    <tr>
        <td><?php echo $data['nim']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['kelas']; ?></td>
        <td>
            <a class="edit" href="edit.php?nim=<?php echo $data['nim']; ?>">Edit</a> |
            <a class="hapus" href="hapus.php?nim=<?php echo $data['nim']; ?>">Hapus</a>
        </td>
    </tr>

    <?php } ?>
    
</table>

</body>
</html>