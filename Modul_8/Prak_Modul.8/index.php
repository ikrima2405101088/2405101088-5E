
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa UNIPMA</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<div class="judul">
    <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
    <h2>Menampilkan Data dari Database</h2>
    <h3>www.unipma.ac.id</h3>
</div>

<h3>Data Mahasiswa</h3>

<table class="table">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kelas</th>
    </tr>

    <?php
    include "koneksi.php";

    $query_mysql = mysqli_query($conn, "SELECT * FROM mahasiswa");

    while ($data = mysqli_fetch_assoc($query_mysql)) {
    ?>
    <tr>
        <td><?= htmlspecialchars($data['nim']); ?></td>
        <td><?= htmlspecialchars($data['nama']); ?></td>
        <td><?= htmlspecialchars($data['alamat']); ?></td>
        <td><?= htmlspecialchars($data['kelas']); ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>