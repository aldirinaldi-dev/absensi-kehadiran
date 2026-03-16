<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "admin/koneksi.php";

if(isset($_POST['username'])){

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,"SELECT * FROM user WHERE user_name='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if($data){
    // simpan session
    $_SESSION['user_name'] = $data['user_name'];
    $_SESSION['id_user'] = $data['id_user'];
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Proses Login</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if(isset($data) && $data){ ?>

<script>
Swal.fire({
icon:'success',
title:'Login Berhasil',
text:'Selamat datang <?= $_SESSION['user_name']; ?>',
timer:2000,
showConfirmButton:false
}).then(function(){
window.location='admin/index.php';
});
</script>

<?php } else if(isset($_POST['username'])) { ?>

<script>
Swal.fire({
icon:'error',
title:'Login Gagal',
text:'Username atau Password salah'
}).then(function(){
window.location='index.php';
});
</script>

<?php } ?>

</body>
</html>