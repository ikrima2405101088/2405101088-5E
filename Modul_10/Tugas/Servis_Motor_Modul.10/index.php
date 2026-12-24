<?php
include "koneksi.php";

$pesan_error = "";

// Proses simpan data yang dikirim dari formulir_servicesmotor.html
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_pemilik = trim($_POST["nama_pemilik"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $merk_motor = trim($_POST["merk_motor"] ?? "");
    $no_polisi = trim($_POST["no_polisi"] ?? "");
    $keluhan = trim($_POST["keluhan"] ?? "");
    $tanggal_servis = trim($_POST["tanggal_servis"] ?? "");

    if ($nama_pemilik === "" || $no_hp === "" || $merk_motor === "" || $no_polisi === "" || $keluhan === "" || $tanggal_servis === "") {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $sql  = "INSERT INTO servis (nama_pemilik, no_hp, merk_motor, no_polisi, keluhan, tanggal_servis) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "ssssss", $nama_pemilik, $no_hp, $merk_motor, $no_polisi, $keluhan, $tanggal_servis);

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
    <title>Daftar Data Servis Motor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Data Pelanggan dan Servis</h2>
    <p>Pelayanan Servis Sepeda Motor</p>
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
        <h3>Daftar Data Servis Motor</h3>
        <a href="formulir_servicesmotor.html" class="btn-tambah">+ Tambah Data</a>
    </div>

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
                <th>Aksi</th>
            </tr>

            <?php
            $query_mysql = mysqli_query($conn, "SELECT * FROM servis");
            $jumlah_data = mysqli_num_rows($query_mysql);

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
                <td class="kolom-aksi">
                    <a href="edit.php?id=<?= urlencode($data['id']); ?>" class="btn-edit">Edit</a>

                    <form class="form-hapus" method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']); ?>">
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