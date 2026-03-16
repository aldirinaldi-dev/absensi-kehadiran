<?php
include "koneksi.php";

$tanggal = $_GET['tanggal'];

$query = mysqli_query($koneksi,"
SELECT * FROM absen_masuk 
WHERE tanggal='$tanggal'
");
?>