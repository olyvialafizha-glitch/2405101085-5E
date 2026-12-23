<?php
include "koneksi.php";

$pesan_error = "";

// Proses simpan data saat form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kolom = ["nik_pasien", "nama_pasien", "tanggal_lahir", "jenis_kelamin", "no_hp", "alamat", "keluhan"];
    $nilai = [];

    foreach ($kolom as $k) {
        $nilai[] = trim($_POST[$k] ?? "");
    }

    if (in_array("", $nilai, true)) {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $stmt = mysqli_prepare($conn, "INSERT INTO klinik (nik_pasien, nama_pasien, tanggal_lahir, jenis_kelamin, no_hp, alamat, keluhan) VALUES (?, ?, ?, ?, ?, ?, ?)");

            if ($stmt && mysqli_stmt_bind_param($stmt, "sssssss", ...$nilai) && mysqli_stmt_execute($stmt)) {
                // Redirect agar data tidak tersimpan dua kali saat halaman di-refresh
                header("Location: Formulir_Kliniksehat.php?status=sukses");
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
    <title>Data Klinik Sehat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul klinik">
    <h1>KLINIK SEHAT</h1>
    <h2>Informasi Data Pasien</h2>
    <p>Pelayanan Kesehatan Masyarakat</p>
</div>

<main class="container">
    <h3>Tambah Data Pasien</h3>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "sukses") { ?>
        <div class="alert sukses">Data berhasil disimpan.</div>
    <?php } ?>
    <?php if ($pesan_error !== "") { ?>
        <div class="alert gagal"><?= htmlspecialchars($pesan_error); ?></div>
    <?php } ?>

    <form class="form-input" method="post" action="Formulir_Kliniksehat.php">
        <div class="form-grid">
            <div class="form-group">
                <label for="nik_pasien">NIK Pasien</label>
                <input type="text" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" title="16 digit angka" id="nik_pasien" name="nik_pasien" value="<?= htmlspecialchars($_POST["nik_pasien"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="nama_pasien">Nama Pasien</label>
                <input type="text" id="nama_pasien" name="nama_pasien" value="<?= htmlspecialchars($_POST["nama_pasien"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= htmlspecialchars($_POST["tanggal_lahir"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" <?= ($_POST["jenis_kelamin"] ?? "") === "Laki-laki" ? "selected" : ""; ?>>Laki-laki</option>
                    <option value="Perempuan" <?= ($_POST["jenis_kelamin"] ?? "") === "Perempuan" ? "selected" : ""; ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="tel" pattern="[0-9+]{8,15}" title="8-15 digit angka" id="no_hp" name="no_hp" value="<?= htmlspecialchars($_POST["no_hp"] ?? ""); ?>" required>
            </div>
            <div class="form-group full">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($_POST["alamat"] ?? ""); ?></textarea>
            </div>
            <div class="form-group full">
                <label for="keluhan">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="3" required><?= htmlspecialchars($_POST["keluhan"] ?? ""); ?></textarea>
            </div>
        </div>
        <button type="submit">Simpan Data</button>
    </form>

    <h3>Daftar Data Pasien</h3>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Keluhan</th>
            </tr>

            <?php
            $query_mysql = mysqli_query($conn, "SELECT * FROM klinik");

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['nik_pasien']); ?></td>
                <td><?= htmlspecialchars($data['nama_pasien']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_lahir']); ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['alamat']); ?></td>
                <td><?= htmlspecialchars($data['keluhan']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>