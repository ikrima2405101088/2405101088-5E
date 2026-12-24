<?php
include "koneksi.php";

// Pesan hasil proses tambah, update, dan hapus
$pesan = $_GET['pesan'] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membuat Database dan Menampilkan Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
    <h2>Menampilkan data dari database</h2>
    <h3>www.unipma.ac.id</h3>

    <?php if ($pesan === "tambah") { ?>
        <p><b>Data berhasil ditambahkan.</b></p>
    <?php } ?>

    <?php if ($pesan === "update") { ?>
        <p><b>Data berhasil diubah.</b></p>
    <?php } ?>

    <?php if ($pesan === "hapus") { ?>
        <p><b>Data berhasil dihapus.</b></p>
    <?php } ?>

    <?php if ($pesan === "gagal") { ?>
        <p><b>Proses gagal, data tidak ditemukan.</b></p>
    <?php } ?>

    <a href="tambah.php">+ Tambah Data Baru</a>

    <h3>Data user</h3>

    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
            <th>Opsi</th>
        </tr>

        <?php
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

        while ($data = mysqli_fetch_assoc($query_mysql)) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($data['nim']); ?></td>
            <td><?php echo htmlspecialchars($data['nama']); ?></td>
            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
            <td><?php echo htmlspecialchars($data['kelas']); ?></td>
            <td>
                <a href="edit.php?nim=<?php echo urlencode($data['nim']); ?>">Edit</a>
                <a href="hapus.php?nim=<?php echo urlencode($data['nim']); ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>