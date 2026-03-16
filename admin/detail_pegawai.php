<?php
include "koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = mysqli_query($koneksi,"SELECT * FROM data_pegawai WHERE id='$id'");
    $data = mysqli_fetch_array($query);

    if(!$data){
        echo "Data tidak ditemukan";
        exit;
    }

}else{
    echo "ID tidak ditemukan";
    exit;
}
?>

<div style="text-align:center">

<img src="img/foto/<?php echo $data['foto']; ?>" width="100">

<br><br>

Nama : <?php echo $data['nama']; ?><br>
NIP : <?php echo $data['nip']; ?><br>
Pangkat : <?php echo $data['pangkat']; ?><br>
Jabatan : <?php echo $data['jabatan']; ?><br>

