<?php
include "koneksi.php";

$npm = $_GET['nim'];
mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE npm='$npm'");

header("Location: index.php?pesan=hapus");
exit;