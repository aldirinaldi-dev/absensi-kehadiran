<?php
session_start();
include "koneksi.php";

/* Ambil data dari form */

$nip        = isset($_POST['nip']) ? $_POST['nip'] : '';
$tanggal    = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
$alasan     = isset($_POST['alasan']) ? $_POST['alasan'] : '';
$keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : '';

/* Validasi */

if($nip == "" || $tanggal == "" || $alasan == ""){

header("Location: form3.php?pesan=gagal");
exit;

}

/* Ambil nama dari tabel pegawai */

$data = mysqli_query($koneksi,"SELECT nama FROM data_pegawai WHERE nip='$nip'");
$d = mysqli_fetch_array($data);
$nama = $d['nama'];

/* Simpan */

$query = mysqli_query($koneksi,"INSERT INTO ketidakhadiran
VALUES ('','$nama','$nip','$tanggal','$alasan','$keterangan')");

/* Redirect */

if($query){

header("Location: form3.php?pesan=berhasil");

}else{

header("Location: form3.php?pesan=gagal");

}

exit;

?>