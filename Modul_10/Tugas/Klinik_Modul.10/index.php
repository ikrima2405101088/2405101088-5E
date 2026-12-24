<?php
include "koneksi.php";

$pesan_error = "";

// Proses simpan data yang dikirim dari formulir_kliniksehat.html
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nik_pasien = trim($_POST["nik_pasien"] ?? "");
    $nama_pasien = trim($_POST["nama_pasien"] ?? "");
    $tanggal_lahir = trim($_POST["tanggal_lahir"] ?? "");
    $jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $keluhan = trim($_POST["keluhan"] ?? "");

    if ($nik_pasien === "" || $nama_pasien === "" || $tanggal_lahir === "" || $jenis_kelamin === "" || $no_hp === "" || $alamat === "" || $keluhan === "") {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $sql  = "INSERT INTO klinik (nik_pasien, nama_pasien, tanggal_lahir, jenis_kelamin, no_hp, alamat, keluhan) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "sssssss", $nik_pasien, $nama_pasien, $tanggal_lahir, $jenis_kelamin, $no_hp, $alamat, $keluhan);

            if (mysqli_stmt_execute($stmt)) {
                // Redirect agar data tidak tersimpan dua kali saat di-refresh
                header("Location: index.php?status=sukses");
                exit;
            }

            $pesan_error = "Gagal menyimpan data: " . mysqli_error($conn);
        } catch (mysqli_sql_exception $e) {
            $pesan_error = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

// Pesan status dari proses tambah, edit, dan hapus
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Pasien</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul klinik">
    <h1>KLINIK SEHAT</h1>
    <h2>Informasi Data Pasien</h2>
    <p>Pelayanan Kesehatan Masyarakat</p>
</div>

<main class="container">

    <?php if ($status === "sukses") { ?>
        <div class="alert sukses">Data berhasil disimpan.</div>
    <?php } ?>
    <?php if ($status === "diubah") { ?>
        <div class="alert sukses">Data berhasil diubah.</div>
    <?php } ?>
    <?php if ($status === "dihapus") { ?>
        <div class="alert sukses">Data berhasil dihapus.</div>
    <?php } ?>
    <?php if ($status === "gagal") { ?>
        <div class="alert gagal">Proses gagal, data tidak ditemukan atau tidak dapat diproses.</div>
    <?php } ?>
    <?php if ($pesan_error !== "") { ?>
        <div class="alert gagal"><?= htmlspecialchars($pesan_error); ?></div>
    <?php } ?>

    <div class="bar-atas">
        <h3>Daftar Data Pasien</h3>
        <a href="formulir_kliniksehat.html" class="btn-tambah">+ Tambah Data</a>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>NIK Pasien</th>
                <th>Nama Pasien</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Keluhan</th>
                <th>Aksi</th>
            </tr>

            <?php
            $query_mysql = mysqli_query($conn, "SELECT * FROM klinik");
            $jumlah_data = mysqli_num_rows($query_mysql);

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
                <td class="kolom-aksi">
                    <a href="edit.php?id=<?= urlencode($data['nik_pasien']); ?>" class="btn-edit">Edit</a>

                    <form class="form-hapus" method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($data['nik_pasien']); ?>">
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php } ?>

            <?php if ($jumlah_data === 0) { ?>
            <tr>
                <td colspan="8" class="kosong">Belum ada data.</td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>