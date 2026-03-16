<?php
include "koneksi.php";

$id = $_GET['id'];

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$limit = isset($_GET['limit']) ? $_GET['limit'] : 10;

$sql = "DELETE FROM ketidakhadiran WHERE id='$id'";

mysqli_query($koneksi,$sql);

header("location:tampil3.php?page=$page&limit=$limit");

header("location:tampil3.php?pesan=hapus");
?>