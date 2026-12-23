<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "unipma",
    3306
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi Database Berhasil!";

?>