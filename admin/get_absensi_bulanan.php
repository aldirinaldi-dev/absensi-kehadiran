<?php
include "koneksi.php";

$data = [];

for($i=1;$i<=6;$i++){

$query = mysqli_query($koneksi,"
SELECT COUNT(*) as total 
FROM absen_masuk 
WHERE MONTH(tanggal)='$i'
");

$row = mysqli_fetch_assoc($query);

$data[] = $row['total'];
}

echo json_encode($data);
?>