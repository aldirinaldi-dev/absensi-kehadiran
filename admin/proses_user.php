<?php
include 'koneksi.php';


// ================= UPDATE =================
if(isset($_POST['update'])){

$id   = $_POST['id_user'];
$user = $_POST['user_name'];
$pass = $_POST['password'];

if(!empty($pass)){
$pass = md5($pass);
$sql  = "UPDATE user SET user_name='$user', password='$pass' WHERE id_user='$id'";
}else{
$sql  = "UPDATE user SET user_name='$user' WHERE id_user='$id'";
}

$query = mysqli_query($koneksi,$sql);

if($query){
header("location:daftar_user.php?pesan=update_sukses");
exit;
}

}


// ================= HAPUS =================
if(isset($_GET['hapus'])){

$id = $_GET['hapus'];

$query = mysqli_query($koneksi,"DELETE FROM user WHERE id_user='$id'");

if($query){
header("location:daftar_user.php?pesan=hapus_sukses");
exit;
}

}


// ================= TAMBAH =================
if(isset($_POST['submit'])){

$username = $_POST['u_name'];
$password = md5($_POST['p_word']);

$query = mysqli_query($koneksi,
"INSERT INTO user (user_name,password)
VALUES ('$username','$password')");

if($query){
header("location:daftar_user.php?pesan=tambah_sukses");
exit;
}

}
?>