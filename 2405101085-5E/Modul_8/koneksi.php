<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "unipma";

$conn = new mysqli($hot, $user, $db);

if ($conn->connect_error) {
    die("koneksi gagal: " . $conn->connect_error);
}

echo "koneksi berhasil!";
?>

