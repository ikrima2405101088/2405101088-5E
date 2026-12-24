<?php
include "koneksi.php";

$pesan_error = "";
$data = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ===== PROSES UPDATE =====
    $kunci_lama = trim($_POST["kunci_lama"] ?? "");

    $nama_pemilik = trim($_POST["nama_pemilik"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $merk_motor = trim($_POST["merk_motor"] ?? "");
    $no_polisi = trim($_POST["no_polisi"] ?? "");
    $keluhan = trim($_POST["keluhan"] ?? "");
    $tanggal_servis = trim($_POST["tanggal_servis"] ?? "");

    // Simpan ke $data supaya isi form tidak hilang kalau gagal
    $data = [
        "nama_pemilik" => $nama_pemilik,
        "no_hp" => $no_hp,
        "merk_motor" => $merk_motor,
        "no_polisi" => $no_polisi,
        "keluhan" => $keluhan,
        "tanggal_servis" => $tanggal_servis,
    ];

    if ($nama_pemilik === "" || $no_hp === "" || $merk_motor === "" || $no_polisi === "" || $keluhan === "" || $tanggal_servis === "") {
        $pesan_error = "Semua kolom wajib diisi.";
    } else {
        try {
            $sql  = "UPDATE servis SET nama_pemilik = ?, no_hp = ?, merk_motor = ?, no_polisi = ?, keluhan = ?, tanggal_servis = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "sssssss", $nama_pemilik, $no_hp, $merk_motor, $no_polisi, $keluhan, $tanggal_servis, $kunci_lama);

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

    $sql  = "SELECT * FROM servis WHERE id = ?";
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
    <title>Edit Data Servis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Data Pelanggan dan Servis</h2>
    <p>Pelayanan Servis Sepeda Motor</p>
</div>

<main class="container">

    <h3>Edit Data Servis</h3>

    <?php if ($pesan_error !== "") { ?>
        <div class="alert gagal"><?= htmlspecialchars($pesan_error); ?></div>
    <?php } ?>

    <form class="form-input" method="post" action="edit.php">
        <input type="hidden" name="kunci_lama" value="<?= htmlspecialchars($kunci_lama); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="nama_pemilik">Nama Pemilik</label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" value="<?= htmlspecialchars($data["nama_pemilik"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="tel" pattern="[0-9+]{8,15}" title="8-15 digit angka" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data["no_hp"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="merk_motor">Merk Motor</label>
                <input type="text" id="merk_motor" name="merk_motor" value="<?= htmlspecialchars($data["merk_motor"] ?? ""); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_polisi">Nomor Polisi</label>
                <input type="text" id="no_polisi" name="no_polisi" value="<?= htmlspecialchars($data["no_polisi"] ?? ""); ?>" required>
            </div>
            <div class="form-group full">
                <label for="keluhan">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="3" required><?= htmlspecialchars($data["keluhan"] ?? ""); ?></textarea>
            </div>
            <div class="form-group">
                <label for="tanggal_servis">Tanggal Servis</label>
                <input type="date" id="tanggal_servis" name="tanggal_servis" value="<?= htmlspecialchars($data["tanggal_servis"] ?? ""); ?>" required>
            </div>
        </div>
        <button type="submit">Update Data</button>
        <a href="index.php" class="btn-batal">Batal</a>
    </form>
</main>

</body>
</html>