<?php

include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

$query = mysqli_query($conn, "INSERT INTO mahasiswa (nim, nama, alamat, kelas)
VALUES ('$nim', '$nama', '$alamat', '$kelas')");

if ($query) {
    header("Location: index.php?pesan=input");
    exit;
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}

?>