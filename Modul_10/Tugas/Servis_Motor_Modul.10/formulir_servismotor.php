<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Servis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul service">
    <h1>Motorcycle Service Center</h1>
    <h2>Data Pelanggan dan Servis</h2>
    <p>Pelayanan Servis Sepeda Motor</p>
</div>

<main class="container">

    <div class="bar-atas">
        <h3>Tambah Data Servis</h3>
        <a href="index.php" class="btn-tambah">Lihat Daftar Data</a>
    </div>

    <form class="form-input" method="post" action="index.php">
        <div class="form-grid">
            <div class="form-group">
                <label for="nama_pemilik">Nama Pemilik</label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" required>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="tel" pattern="[0-9+]{8,15}" title="8-15 digit angka" id="no_hp" name="no_hp" required>
            </div>
            <div class="form-group">
                <label for="merk_motor">Merk Motor</label>
                <input type="text" id="merk_motor" name="merk_motor" required>
            </div>
            <div class="form-group">
                <label for="no_polisi">Nomor Polisi</label>
                <input type="text" id="no_polisi" name="no_polisi" required>
            </div>
            <div class="form-group full">
                <label for="keluhan">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="tanggal_servis">Tanggal Servis</label>
                <input type="date" id="tanggal_servis" name="tanggal_servis" required>
            </div>
        </div>
        <button type="submit">Simpan Data</button>
    </form>

</main>

</body>
</html>