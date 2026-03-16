<?php
// =====================
// KONEKSI DATABASE
// =====================
$koneksi = mysqli_connect("localhost","root","","absen_new");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Supaya error kelihatan saat testing
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
	
	<!-- start: Meta -->
	<meta charset="utf-8">
	<title></title>
	<meta name="description" content="Bootstrap Metro Dashboard">
	<meta name="author" content="Dennis Ji">
	<meta name="keyword" content="Metro, Metro UI, Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
	<!-- end: Meta -->
	
	<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="css/style-responsive.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/3.5.4/select2.css">
	<!-- end: CSS -->
	

	<!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
	  	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
		<link id="ie-style" href="css/ie.css" rel="stylesheet">
	<![endif]-->
	
	<!--[if IE 9]>
		<link id="ie9style" href="css/ie9.css" rel="stylesheet">
	<![endif]-->
		
	<!-- start: Favicon -->
	<link rel="shortcut icon" href="img/favicon.ico">
	<!-- end: Favicon -->
	
		
<style>

.form-box{
max-width:650px;
margin:40px auto;
background:#f5f5f5;
border-radius:8px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.form-header{
background:#5f8fb6;
color:white;
padding:12px;
font-size:18px;
border-radius:8px 8px 0 0;
}

.form-body{
padding:25px;
}

.control-label{
font-weight:bold;
}

.btn-area{
text-align:center;
margin-top:20px;
}

.alert-modern{
    border-radius:6px;
    padding:12px 15px;
    font-size:14px;
    position:relative;
    animation:slideDown 0.5s;
}

.alert-success-modern{
    background:#e9f7ef;
    border-left:5px solid #28a745;
    color:#2e7d32;
}

.alert-error-modern{
    background:#fdecea;
    border-left:5px solid #dc3545;
    color:#b71c1c;
}

.alert-modern i{
    margin-right:8px;
}

@keyframes slideDown{
    from{
        opacity:0;
        transform:translateY(-10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

</style>
		
</head>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<body>
		<!-- start: Header -->
	<div class="navbar">
		<div class="navbar-inner">
			<div class="container-fluid">
				<a class="btn btn-navbar" data-toggle="collapse" data-target=".top-nav.nav-collapse,.sidebar-nav.nav-collapse">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</a>
				<a class="brand"><span>Absensi Kehadiran</span></a>
								
				<!-- start: Header Menu -->
				<div class="nav-no-collapse header-nav">
					<ul class="nav pull-right">
						<li class="dropdown hidden-phone">
							
							<ul class="dropdown-menu notifications">
								<li class="dropdown-menu-title">	
							</ul>
						</li>
						
						
						
						<!-- start: User Dropdown -->
						<li class="dropdown">
							<a class="btn dropdown-toggle" data-toggle="dropdown" href="#">
								<i class="halflings-icon white user"></i>
								<?= $_SESSION['user_name'] ?? 'User'; ?>
								<span class="caret"></span>
							</a>
							<ul class="dropdown-menu">
								<li class="dropdown-menu-title">
 									<span>Account Settings</span>
								</li>
								<li><a href="daftar_user.php"><i class="halflings-icon user"></i> Setting</a></li>
								<li><a href="#" onclick="logout()"><i class="halflings-icon off"></i> Logout</a></li>
							</ul>
						</li>
						<!-- end: User Dropdown -->
					</ul>
				</div>
				<!-- end: Header Menu -->
				
			</div>
		</div>
	</div>
	<!-- start: Header -->
	
		<div class="container-fluid-full">
		<div class="row-fluid">
				
			<!-- start: Main Menu -->
			<div id="sidebar-left" class="span2">
				<div class="nav-collapse sidebar-nav">
					<ul class="nav nav-tabs nav-stacked main-menu">
						<li><a href="index.php"><i class="icon-bar-chart"></i><span class="hidden-tablet"> Dashboard</span></a></li>	
						</li>
						<li>
							<a class="dropmenu" href="#"><i class="icon-folder-close-alt"></i><span class="hidden-tablet"> Input Kehadiran</span></a>
							<ul>
								<li><a class="submenu" href="form.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Absen Masuk</span></a></li>
								<li><a class="submenu" href="form2.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Absen Pulang</span></a></li>
								<li><a class="submenu" href="form3.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Ketidakhadiran</span></a></li>
							</ul>	
						</li>
						
						<li>
							<a class="dropmenu" href="#"><i class="icon-folder-close-alt"></i><span class="hidden-tablet"> Laporan</span></a>
							<ul>
								<li><a class="submenu" href="tampil.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Absen Masuk</span></a></li>
								<li><a class="submenu" href="tampil2.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Absen Pulang</span></a></li>
								<li><a class="submenu" href="tampil3.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Ketidakhadiran</span></a></li>
								<li><a class="submenu" href="laporan.php"><i class="icon-file-alt"></i><span class="hidden-tablet"> Rekap Laporan</span></a></li>
							</ul>	
						</li>
					</ul>
				</div>
			</div>
			<!-- end: Main Menu -->
			
			<noscript>
				<div class="alert alert-block span10">
					<h4 class="alert-heading">Warning!</h4>
					<p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a> enabled to use this site.</p>
				</div>
			</noscript>
			
			<!-- start: Content -->
			<div id="content" class="span10">
			
			
			<ul class="breadcrumb">
				<li>
					<i class="icon-home"></i>
					<a href="index.php">Home</a>
					<i class="icon-angle-right"></i> 
				</li>
				<li>
				</li>
			</ul>
			


<form method="POST" action="simpan3.php" onsubmit="return validasiForm()">

<!-- form -->

<div class="container-fluid">

<div class="row-fluid">

<div class="span6 offset3">

<div class="form-box">

<div class="form-header">
<i class="icon-user"></i> Form Ketidakhadiran
</div>

<div class="form-body">


<!-- Nama Pegawai -->

<div class="control-group">
<label class="control-label">Nama Pegawai</label>

<div class="controls">

<select name="nip" id="pegawai" style="width:100%" class="select2">

<option value="">-- Pilih Pegawai --</option>

<?php
include "koneksi.php";

$data=mysqli_query($koneksi,"SELECT * FROM data_pegawai");

while($d=mysqli_fetch_array($data)){
echo "<option value='".$d['nip']."'>".$d['nama']."</option>";
}
?>

</select>

</div>
</div>


<!-- NIP -->

<div class="control-group">
<label class="control-label">NIP</label>

<div class="controls">
<input type="text" id="nip" class="input-xlarge" readonly>
</div>
</div>


<!-- Tanggal -->

<div class="control-group">
<label class="control-label">Tanggal</label>

<div class="controls">
<input type="date" name="tanggal" class="input-xlarge">
</div>
</div>


<div class="control-group">
<label class="control-label">Alasan</label>
<select name="alasan" class="form-control">
<option value="">-- Pilih Alasan --</option>
<option>Izin</option>
<option>Sakit</option>
<option>Cuti</option>
<option>Dinas Luar</option>
</select>

<br>

<div class="control-group">
<label class="control-label">Keterangan</label>
<textarea name="keterangan" rows="5" class="form-control"></textarea>

<br>


<div class="btn-area">

<button class="btn btn-primary">
<i class="icon-save"></i> Simpan
</button>

<button type="reset" class="btn">
<i class="icon-refresh"></i> Reset
</button>

</div>

</form>

</div>
</div>

</div>
</div>

</div>

<!-- penutup form -->

</div>
</div>

</div>

</div>
</div>

</div>
</div>

</body>

<script>

function isiNip(){

var select = document.getElementById("nip_select");
var nip = select.value;

document.getElementById("nip").value = nip;

}

</script>

<script>

$(document).ready(function() {

$('.select2').select2({
placeholder:"Pilih Nama Pegawai",
allowClear:true
});

});

</script>

<script>

function validasiForm(){

var nama = document.getElementById("nama").value;
var tanggal = document.getElementById("tanggal").value;

if(nama == ""){
alert("Nama harus dipilih!");
return false;
}

if(tanggal == ""){
alert("Tanggal harus diisi!");
return false;
}

return true;

}

</script>

<script>

$(document).ready(function(){

$("#pegawai").select2({
placeholder:"Pilih Pegawai"
});

$("#pegawai").change(function(){

var nip=$(this).val();

$("#nip").val(nip);

});

});


function jam(){

var waktu=new Date();

var j=waktu.getHours();
var m=waktu.getMinutes();
var s=waktu.getSeconds();

document.getElementById("jam").value=j+":"+m+":"+s;

}

setInterval(jam,1000);

Swal.fire({
  icon: 'success',
  title: 'Success!',
  text: 'Data absensi berhasil disimpan',
  showConfirmButton: true,
  confirmButtonText: 'Ok',
  confirmButtonColor: '#5f8fb6'
})

</script>

<script>
function logout(){

Swal.fire({
title:'Logout?',
text:'Yakin ingin keluar dari sistem?',
icon:'warning',
showCancelButton:true,
confirmButtonText:'Ya, Logout',
cancelButtonText:'Tidak'
}).then((result)=>{

if(result.isConfirmed){
window.location='../logout.php';
}

});

}
</script>


					</div>
				</div><!--/span-->
			</div><!--/row-->
	</div><!--/.fluid-container-->
			<!-- end: Content -->
		</div><!--/#content.span10-->
		</div><!--/fluid-row-->
		
	
	
	<div class="clearfix"></div>
	
	<footer>

		<p>
			<span style="text-align:left;float:left">&copy; 2026 <a href="http://themifycloud.com/downloads/janux-free-responsive-admin-dashboard-template/" alt="Bootstrap_Metro_Dashboard"></a></span>
			
		</p>

	</footer>
	
	<!-- start: JavaScript-->

		<script src="js/jquery-1.9.1.min.js"></script>

		<script src="js/jquery-migrate-1.0.0.min.js"></script>
	
		<script src="js/jquery-ui-1.10.0.custom.min.js"></script>
	
		<script src="js/jquery.ui.touch-punch.js"></script>
	
		<script src="js/modernizr.js"></script>
	
		<script src="js/bootstrap.min.js"></script>
	
		<script src="js/jquery.cookie.js"></script>
	
		<script src='js/fullcalendar.min.js'></script>
	
		<script src='js/jquery.dataTables.min.js'></script>

		<script src="js/excanvas.js"></script>

		<script src="js/jquery.flot.js"></script>

		<script src="js/jquery.flot.pie.js"></script>

		<script src="js/jquery.flot.stack.js"></script>

		<script src="js/jquery.flot.resize.min.js"></script>
	
		<script src="js/jquery.chosen.min.js"></script>
	
		<script src="js/jquery.uniform.min.js"></script>
		
		<script src="js/jquery.cleditor.min.js"></script>
	
		<script src="js/jquery.noty.js"></script>
	
		<script src="js/jquery.elfinder.min.js"></script>
	
		<script src="js/jquery.raty.min.js"></script>
	
		<script src="js/jquery.iphone.toggle.js"></script>
	
		<script src="js/jquery.uploadify-3.1.min.js"></script>
	
		<script src="js/jquery.gritter.min.js"></script>
	
		<script src="js/jquery.imagesloaded.js"></script>
	
		<script src="js/jquery.masonry.min.js"></script>
	
		<script src="js/jquery.knob.modified.js"></script>
	
		<script src="js/jquery.sparkline.min.js"></script>
	
		<script src="js/counter.js"></script>
	
		<script src="js/retina.js"></script>

		<script src="js/custom.js"></script>
		
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

		<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/3.5.4/select2.min.js"></script>
	<!-- end: JavaScript-->

<?php
if(isset($_GET['pesan'])){
    if($_GET['pesan']=="berhasil"){
?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Success!',
  text: 'Data ketidakhadiran berhasil disimpan',
  confirmButtonText: 'OK',
  confirmButtonColor: '#5f8fb6'
});
</script>
<?php
    }elseif($_GET['pesan']=="gagal"){
?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal!',
  text: 'Data tidak boleh kosong'
});
</script>
<?php
    }
}
?>

</body>
</html>
