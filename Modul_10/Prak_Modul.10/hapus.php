<?php
include "koneksi.php";

$nim = trim($_GET['nim'] ?? "");

if ($nim === "") {
    header("Location: index.php?pesan=gagal");
    exit;
}

try {
    $sql  = "DELETE FROM mahasiswa WHERE nim = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param($stmt, "s", $nim);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Jatuh ke redirect gagal di bawah
}

header("Location: index.php?pesan=gagal");
exit;
?>