<?php

include "koneksi.php";

$nip = $_POST['nip'];
$tanggal = $_POST['tanggal'];

if($nip == "" || $tanggal == ""){
    header("Location: form.php?pesan=gagal");
    exit;
}

$query = mysqli_query($koneksi,"SELECT nama FROM data_pegawai WHERE nip='$nip'");
$data = mysqli_fetch_assoc($query);

$nama = $data['nama'];

date_default_timezone_set('Asia/Jakarta');
$waktu = date("H:i:s");

$sql = "INSERT INTO absen_pulang (nama,nip,tanggal,waktu)
        VALUES ('$nama','$nip','$tanggal','$waktu')";

mysqli_query($koneksi,$sql);

header("Location: form2.php?pesan=berhasil");
exit;

?>