<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function validasi(){

var username = document.getElementById("username").value;
var password = document.getElementById("password").value;

if(username == "" && password == ""){
Swal.fire({
icon:'warning',
title:'Oops...',
text:'Username dan Password harus diisi!'
});
return false;
}

if(username == ""){
Swal.fire({
icon:'warning',
title:'Oops...',
text:'Username harus diisi!'
});
return false;
}

if(password == ""){
Swal.fire({
icon:'warning',
title:'Oops...',
text:'Password harus diisi!'
});
return false;
}

}
</script>
	
	<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Absensi Kehadiran</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BACKGROUND */
body{
height:100vh;
background:url('admin/img/gallery/IMG5.jpg');
background-size:cover;
background-position:center;
display:flex;
align-items:center;
justify-content:center;
animation: bgMove 25s linear infinite;
}

/* animasi background */
@keyframes bgMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* overlay gelap */
body::before{
content:"";
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.45);
}

/* GLASS LOGIN BOX */
.login-box{
position:relative;
width:380px;
padding:40px;
border-radius:15px;

background:rgba(255,255,255,0.08);
backdrop-filter:blur(10px);
border:1px solid rgba(255,255,255,0.2);

box-shadow:0 10px 30px rgba(0,0,0,0.5);
color:white;
}

/* logo */
.logo{
font-size:35px;
font-weight:bold;
letter-spacing:2px;
color:#0d6efd;
text-align:center;
}

/* input icon */
.input-group-text{
background:transparent;
border:1px solid rgba(255,255,255,0.3);
color:white;
}

.form-control{
background:transparent;
border:1px solid rgba(255,255,255,0.3);
color:white;
}

.form-control::placeholder{
color:#ddd;
}

/* button */
.btn-login{
background:#0d6efd;
border:none;
font-weight:bold;
color:white;
}

.btn-login:hover{
background:#0b5ed7;
}

.btn-login:hover{
background:#5f8fb6;
}

/* responsive */
@media(max-width:500px){

.login-box{
width:90%;
padding:30px;
}

}

</style>

</head>

<body>


<div class="login-box">

<div class="logo">
ABSENSI
</div>

<form method="POST" action="login.php" onsubmit="return validasi()">

<div class="mb-3 input-group">

<span class="input-group-text">
<i class="fa fa-user"></i>
</span>

<input type="text" name="username" class="form-control" placeholder="Username">

</div>

<div class="mb-4 input-group">

<span class="input-group-text">
<i class="fa fa-lock"></i>
</span>

<input type="password" name="password" class="form-control" placeholder="Password">

</div>

<button class="btn btn-login w-100">
<i class="fa fa-sign-in-alt"></i> Masuk
</button>

</form>

</div>

<?php if(isset($_GET['logout'])){ ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
Swal.fire({
icon:'success',
title:'Logout Berhasil',
text:'Anda telah keluar dari sistem',
timer:2000,
showConfirmButton:false
});

// menghapus parameter logout dari URL
window.history.replaceState({}, document.title, "index.php");
</script>

<?php } ?>

</body>
</html>
