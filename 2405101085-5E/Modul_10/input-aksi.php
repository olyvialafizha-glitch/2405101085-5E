<?php
include 'koneksi.php';
$npm    = $_POST['npm'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas  = $_POST['kelas'];

$stmt = mysqli_prepare($koneksi, "INSERT INTO mahasiswa (npm, nama, alamat, kelas) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $npm, $nama, $alamat, $kelas);
mysqli_stmt_execute($stmt) or die(mysqli_stmt_error($stmt));

header("location:index.php?pesan=input");
?>
