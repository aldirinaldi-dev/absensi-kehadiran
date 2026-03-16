<?php
include 'koneksi.php';

$id = $_POST['id'];

$query = mysqli_query($koneksi, "SELECT nip FROM data_pegawai WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

echo json_encode($data);