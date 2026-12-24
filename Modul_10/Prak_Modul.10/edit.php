<?php
include "koneksi.php";

// Halaman ini hanya menampilkan form edit, prosesnya ada di update.php
$nim = trim($_GET['nim'] ?? "");

if ($nim === "") {
    header("Location: index.php?pesan=gagal");
    exit;
}

$sql  = "SELECT * FROM mahasiswa WHERE nim = ?";
$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data  = mysqli_fetch_assoc($hasil);

// Kalau data tidak ditemukan, kembali ke daftar
if (!$data) {
    header("Location: index.php?pesan=gagal");
    exit;
}

$pesan = $_GET['pesan'] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Edit Data</h1>
    <h3>www.unipma.ac.id</h3>

    <?php if ($pesan === "kosong") { ?>
        <p><b>Semua kolom wajib diisi.</b></p>
    <?php } ?>

    <form method="post" action="update.php">
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" value="<?php echo htmlspecialchars($data['nim']); ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" required></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Update">
                    <a href="index.php">Batal</a>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>