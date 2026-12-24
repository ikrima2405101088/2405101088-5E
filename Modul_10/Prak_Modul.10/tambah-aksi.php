<?php
include "koneksi.php";

// Hanya boleh dibuka lewat form (method POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah.php");
    exit;
}

$nim    = trim($_POST['nim']);
$nama   = trim($_POST['nama']);
$alamat = trim($_POST['alamat']);
$kelas  = trim($_POST['kelas']);

if ($nim === "" || $nama === "" || $alamat === "" || $kelas === "") {
    header("Location: tambah.php?pesan=kosong");
    exit;
}

try {
    $sql  = "INSERT INTO mahasiswa (nim, nama, alamat, kelas) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param($stmt, "ssss", $nim, $nama, $alamat, $kelas);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=tambah");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Jatuh ke redirect gagal di bawah (misalnya NIM sudah ada)
}

header("Location: tambah.php?pesan=gagal");
exit;
?>