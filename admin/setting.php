<?php
include "koneksi.php";

$data = mysqli_query($koneksi,"SELECT * FROM user WHERE id_user='1'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Setting Admin</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(120deg,#6a82fb,#fc5c7d);
font-family:arial;
}

.box-login{
width:400px;
background:white;
padding:30px;
border-radius:5px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="box-login">

<h5 class="mb-4 text-center">Setting Admin</h5>

<?php
if(isset($_GET['pesan'])){
?>
<div class="alert alert-success">
Admin berhasil diubah
</div>
<?php
}
?>

<form action="proses_setting.php" method="POST">

<input type="hidden" name="id_user" value="<?php echo $d['id_user']; ?>">

<div class="mb-3">
<label>Username</label>
<input type="text" name="user_name" class="form-control"
value="<?php echo $d['user_name']; ?>">
</div>

<div class="mb-3">
<label>Password Baru</label>
<input type="password" name="password" class="form-control">
</div>

<button class="btn btn-primary mb-3">Simpan Setting</button>

</form>

<a href="index.php" class="btn btn-secondary">
← Kembali ke Dashboard
</a>

<a href="tambah_admin.php" class="btn btn-secondary">
Tambah User
</a>

</form>

</div>

</body>
</html>