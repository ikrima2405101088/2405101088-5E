<?php
include "koneksi.php";

$pesan_error = "";
$data = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ===== PROSES UPDATE =====
    $kunci_lama = trim($_POST["kunci_lama"] ?? "");

    $nama = trim($_POST["nama"] ?? "");
    $nik = trim($_POST["nik"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $tanggal_lahir = trim($_POST["tanggal_lahir"] ?? "");
    $jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");

    // Simpan ke $data supaya isi form tidak hilang kalau gagal
    $data = [
        "nama" => $nama,
        "nik" => $nik,
        "alamat" => $alamat,
        "no_hp" => $no_hp,
        "tanggal_lahir" => $tanggal_lahir,
        "jenis_kelamin" => $jenis_kelamin,
    ];

    if ($nama === "" || $nik === "" || $alamat === "" || $no_hp === "" || $tanggal_lahir === "" || $jenis_kelamin === "") {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $sql  = "UPDATE perpustakaan SET nama = ?, nik = ?, alamat = ?, no_hp = ?, tanggal_lahir = ?, jenis_kelamin = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "sssssss", $nama, $nik, $alamat, $no_hp, $tanggal_lahir, $jenis_kelamin, $kunci_lama);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?status=diubah");
                exit;
            }

            $pesan_error = "Gagal mengubah data: " . mysqli_error($conn);
        } catch (mysqli_sql_exception $e) {
            $pesan_error = "Gagal mengubah data: " . $e->getMessage();
        }
    }
} else {
    // ===== AMBIL DATA LAMA UNTUK DITAMPILKAN DI FORM =====
    $kunci_lama = trim($_GET["id"] ?? "");

    if ($kunci_lama === "") {
        header("Location: index.php?status=gagal");
        exit;
    }

    $sql  = "SELECT * FROM perpustakaan WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $kunci_lama);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data  = mysqli_fetch_assoc($hasil);

    // Kalau data dengan id tersebut tidak ada, kembali ke daftar
    if (!$data) {
        header("Location: index.php?status=gagal");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul perpustakaan">
    <h1>Sistem Informasi Perpustakaan</h1>
    <h2>Data Anggota Perpustakaan</h2>
    <p>Perpustakaan Kota Madiun</p>
</div>

<main class="container">

    <h3>Edit Data Anggota</h3>

    <?php if ($pesan_error !== "") { ?>
        <div class="alert gagal"><?= htmlspecialchars($pesan_error); ?></div>
    <?php } ?>

    <form class="form-input" method="post" action="edit.php">
        <input type="hidden" name="kunci_lama" value="<?= htmlspecialchars($kunci_lama); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data["nama"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="nik">NIK</label>
                <input type="text" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" title="16 digit angka" id="nik" name="nik" value="<?= htmlspecialchars($data["nik"] ?? ""); ?>" required>
            </div>
            <div class="form-group full">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($data["alamat"] ?? ""); ?></textarea>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="tel" pattern="[0-9+]{8,15}" title="8-15 digit angka" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data["no_hp"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= htmlspecialchars($data["tanggal_lahir"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" <?= ($data["jenis_kelamin"] ?? "") === "Laki-laki" ? "selected" : ""; ?>>Laki-laki</option>
                    <option value="Perempuan" <?= ($data["jenis_kelamin"] ?? "") === "Perempuan" ? "selected" : ""; ?>>Perempuan</option>
                </select>
            </div>
        </div>
        <button type="submit">Update Data</button>
        <a href="index.php" class="btn-batal">Batal</a>
    </form>
</main>

</body>
</html>