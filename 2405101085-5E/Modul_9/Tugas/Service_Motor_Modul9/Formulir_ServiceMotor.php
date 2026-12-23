<?php
include "koneksi.php";

$pesan_error = "";

// Proses simpan data saat form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kolom = ["nama_pemilik", "no_hp", "merk_motor", "no_polisi", "keluhan", "tanggal_servis"];
    $nilai = [];

    foreach ($kolom as $k) {
        $nilai[] = trim($_POST[$k] ?? "");
    }

    if (in_array("", $nilai, true)) {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $stmt = mysqli_prepare($conn, "INSERT INTO servis (nama_pemilik, no_hp, merk_motor, no_polisi, keluhan, tanggal_servis) VALUES (?, ?, ?, ?, ?, ?)");

            if ($stmt && mysqli_stmt_bind_param($stmt, "ssssss", ...$nilai) && mysqli_stmt_execute($stmt)) {
                // Redirect agar data tidak tersimpan dua kali saat halaman di-refresh
                header("Location: Formulir_Servicesmotor.php?status=sukses");
                exit;
            }

            $pesan_error = "Gagal menyimpan data: " . mysqli_error($conn);
        } catch (mysqli_sql_exception $e) {
            $pesan_error = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Service Motor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Data Pelanggan dan Servis</h2>
    <p>Pelayanan Servis Sepeda Motor</p>
</div>

<main class="container">
    <h3>Tambah Data Servis</h3>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "sukses") { ?>
        <div class="alert sukses">Data berhasil disimpan.</div>
    <?php } ?>
    <?php if ($pesan_error !== "") { ?>
        <div class="alert gagal"><?= htmlspecialchars($pesan_error); ?></div>
    <?php } ?>

    <form class="form-input" method="post" action="Formulir_Servicesmotor.php">
        <div class="form-grid">
            <div class="form-group">
                <label for="nama_pemilik">Nama Pemilik</label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" value="<?= htmlspecialchars($_POST["nama_pemilik"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="tel" pattern="[0-9+]{8,15}" title="8-15 digit angka" id="no_hp" name="no_hp" value="<?= htmlspecialchars($_POST["no_hp"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="merk_motor">Merk Motor</label>
                <input type="text" id="merk_motor" name="merk_motor" value="<?= htmlspecialchars($_POST["merk_motor"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_polisi">Nomor Polisi</label>
                <input type="text" id="no_polisi" name="no_polisi" value="<?= htmlspecialchars($_POST["no_polisi"] ?? ""); ?>" required>
            </div>
            <div class="form-group full">
                <label for="keluhan">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="3" required><?= htmlspecialchars($_POST["keluhan"] ?? ""); ?></textarea>
            </div>
            <div class="form-group">
                <label for="tanggal_servis">Tanggal Servis</label>
                <input type="date" id="tanggal_servis" name="tanggal_servis" value="<?= htmlspecialchars($_POST["tanggal_servis"] ?? ""); ?>" required>
            </div>
        </div>
        <button type="submit">Simpan Data</button>
    </form>

    <h3>Daftar Data Servis Motor</h3>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama Pemilik</th>
                <th>No. HP</th>
                <th>Merk Motor</th>
                <th>Nomor Polisi</th>
                <th>Keluhan</th>
                <th>Tanggal Servis</th>
            </tr>

            <?php
            $query_mysql = mysqli_query($conn, "SELECT * FROM servis");

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama_pemilik']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['merk_motor']); ?></td>
                <td><?= htmlspecialchars($data['no_polisi']); ?></td>
                <td><?= htmlspecialchars($data['keluhan']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_servis']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>