<?php
include "koneksi.php";

$npm    = $_POST['npm'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas  = $_POST['kelas'];

$query = mysqli_query($koneksi, "INSERT INTO mahasiswa (npm, nama, alamat, kelas) VALUES ('$npm', '$nama', '$alamat', '$kelas')");

if ($query) {
    header("location:index.php");
} else {
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>