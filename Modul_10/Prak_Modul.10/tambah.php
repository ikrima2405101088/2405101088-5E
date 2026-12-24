<?php
// Halaman ini hanya menampilkan form, prosesnya ada di tambah-aksi.php
$pesan = $_GET['pesan'] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Tambah Data Baru</h1>
    <h3>www.unipma.ac.id</h3>

    <?php if ($pesan === "kosong") { ?>
        <p><b>Semua kolom wajib diisi.</b></p>
    <?php } ?>

    <?php if ($pesan === "gagal") { ?>
        <p><b>Gagal menyimpan data, NIM mungkin sudah terdaftar.</b></p>
    <?php } ?>

    <form method="post" action="tambah-aksi.php">
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" required></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Simpan">
                    <a href="index.php">Batal</a>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>