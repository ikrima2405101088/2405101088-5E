<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul perpustakaan">
    <h1>Sistem Informasi Perpustakaan</h1>
    <h2>Data Anggota Perpustakaan</h2>
    <p>Perpustakaan Kota Madiun</p>
</div>

<main class="container">

    <div class="bar-atas">
        <h3>Tambah Anggota</h3>
        <a href="index.php" class="btn-tambah">Lihat Daftar Data</a>
    </div>

    <form class="form-input" method="post" action="index.php">
        <div class="form-grid">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="nik">NIK</label>
                <input type="text" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" title="16 digit angka" id="nik" name="nik" required>
            </div>
            <div class="form-group full">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="tel" pattern="[0-9+]{8,15}" title="8-15 digit angka" id="no_hp" name="no_hp" required>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
            </div>
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>
        <button type="submit">Simpan Data</button>
    </form>

</main>

</body>
</html>