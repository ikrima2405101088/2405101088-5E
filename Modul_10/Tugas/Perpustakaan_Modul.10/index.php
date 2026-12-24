<?php
include "koneksi.php";

$pesan_error = "";

// Proses simpan data yang dikirim dari formulir_perpuskotamadiun.html
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $nik = trim($_POST["nik"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $tanggal_lahir = trim($_POST["tanggal_lahir"] ?? "");
    $jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");

    if ($nama === "" || $nik === "" || $alamat === "" || $no_hp === "" || $tanggal_lahir === "" || $jenis_kelamin === "") {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $sql  = "INSERT INTO perpustakaan (nama, nik, alamat, no_hp, tanggal_lahir, jenis_kelamin) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "ssssss", $nama, $nik, $alamat, $no_hp, $tanggal_lahir, $jenis_kelamin);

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
    <title>Daftar Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul perpustakaan">
    <h1>Sistem Informasi Perpustakaan</h1>
    <h2>Data Anggota Perpustakaan</h2>
    <p>Perpustakaan Kota Madiun</p>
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
        <h3>Daftar Anggota</h3>
        <a href="formulir_perpuskotamadiun.html" class="btn-tambah">+ Tambah Data</a>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>

            <?php
            $query_mysql = mysqli_query($conn, "SELECT * FROM perpustakaan");
            $jumlah_data = mysqli_num_rows($query_mysql);

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama']); ?></td>
                <td><?= htmlspecialchars($data['nik']); ?></td>
                <td><?= htmlspecialchars($data['alamat']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_lahir']); ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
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