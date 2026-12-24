<?php
include "koneksi.php";

// Hanya boleh dibuka lewat form edit (method POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nim    = trim($_POST['nim']);
$nama   = trim($_POST['nama']);
$alamat = trim($_POST['alamat']);
$kelas  = trim($_POST['kelas']);

if ($nim === "" || $nama === "" || $alamat === "" || $kelas === "") {
    header("Location: edit.php?nim=" . urlencode($nim) . "&pesan=kosong");
    exit;
}

try {
    $sql  = "UPDATE mahasiswa SET nama = ?, alamat = ?, kelas = ? WHERE nim = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param($stmt, "ssss", $nama, $alamat, $kelas, $nim);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=update");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Jatuh ke redirect gagal di bawah
}

header("Location: index.php?pesan=gagal");
exit;
?>