<!DOCTYPE html>
<html>
<head>
    <title>Update Data di Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="judul">
    <h1>Update Data di Database dengan PHP</h1>
    <h2>Update data dari database</h2>
    <h3>www.unipma.ac.id</h3>
</div>
<br/>
<a href="index.php">Lihat Semua Data</a>
<br/>
<h3>Edit data</h3>

<?php
include 'koneksi.php';
$npm  = $_GET['npm'];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE npm = ?");
mysqli_stmt_bind_param($stmt, "s", $npm);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
while ($data = mysqli_fetch_array($hasil)) {
?>
<form action="update.php" method="post">
    <table>
        <tr>
            <td>NPM</td>
            <td><input type="text" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>" readonly></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" required></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required></td>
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
