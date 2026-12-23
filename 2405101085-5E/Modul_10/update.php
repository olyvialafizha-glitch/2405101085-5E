<?php
include 'koneksi.php';
$npm    = $_POST['npm'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas  = $_POST['kelas'];

$stmt = mysqli_prepare($koneksi, "UPDATE mahasiswa SET nama = ?, alamat = ?, kelas = ? WHERE npm = ?");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $alamat, $kelas, $npm);
mysqli_stmt_execute($stmt) or die(mysqli_stmt_error($stmt));

header("location:index.php?pesan=update");
?>
