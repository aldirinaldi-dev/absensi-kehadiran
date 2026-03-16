<?php

include "koneksi.php";

$id_user = $_POST['id_user'];
$user_name = $_POST['user_name'];
$pass = $_POST['password'];

if($pass!=""){

$pass = md5($pass);

$query = "UPDATE user SET 
user_name='$user_name',
password='$pass'
WHERE id_user='$id_user'";

}else{

$query = "UPDATE user SET 
user_name='$user_name'
WHERE id_user='$id_user'";

}

mysqli_query($koneksi,$query);

echo "<script>
alert('Password berhasil diubah');
window.location='daftar_user.php';
</script>";

?>