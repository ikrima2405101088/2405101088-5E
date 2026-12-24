<?php
include "koneksi.php";

// Halaman ini hanya boleh dibuka lewat form hapus (method POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = trim($_POST["id"] ?? "");

if ($id === "") {
    header("Location: index.php?status=gagal");
    exit;
}

try {
    $sql  = "DELETE FROM klinik WHERE nik_pasien = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?status=dihapus");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Kalau gagal, jatuh ke redirect di bawah
}

header("Location: index.php?status=gagal");
exit;
?>