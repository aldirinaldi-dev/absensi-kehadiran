<?php
include "koneksi.php";

$hadir = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM absen_masuk WHERE DATE(tanggal)=CURDATE()"));
$pulang = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM absen_pulang WHERE DATE(tanggal)=CURDATE()"));
$total_pegawai = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM data_pegawai"));

$tidak = $total_pegawai - $hadir;

$data = [
    "hadir"=>$hadir,
    "pulang"=>$pulang,
    "tidak"=>$tidak
];

echo json_encode($data);
?>