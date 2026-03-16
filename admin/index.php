<?php
include "koneksi.php";

$hadir = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM absen_masuk"));
$pulang = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM absen_pulang"));
$tidak = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM ketidakhadiran"));

// TOTAL PEGAWAI
$qpegawai = mysqli_query($koneksi,"SELECT * FROM data_pegawai");
$total_pegawai = $qpegawai ? mysqli_num_rows($qpegawai) : 0;

// ABSEN MASUK
$qmasuk = mysqli_query($koneksi,"
SELECT COUNT(*) as total 
FROM absen_masuk 
WHERE DATE(tanggal)=CURDATE()
");

if($qmasuk){
    $dataMasuk = mysqli_fetch_assoc($qmasuk);
    $absen_masuk = $dataMasuk['total'];
}else{
    $absen_masuk = 0;
}

// ABSEN PULANG
$qmasuk = mysqli_query($koneksi,"
SELECT COUNT(*) as total 
FROM absen_pulang 
WHERE DATE(tanggal)=CURDATE()
");

if($qmasuk){
    $dataPulang = mysqli_fetch_assoc($qmasuk);
    $absen_pulang = $dataPulang['total'];
}else{
    $absen_pulang = 0;
}

// TIDAK HADIR
$tidak_hadir = $total_pegawai - $absen_masuk;

?>

<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	
	<!-- start: Meta -->
	<meta charset="utf-8">
	<title>Absensi</title>
	<meta name="description" content="Bootstrap Metro Dashboard">
	<meta name="author" content="Dennis Ji">
	<meta name="keyword" content="Metro, Metro UI, Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
	<!-- end: Meta -->
	
	<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
	<link id="bootstrap-style" href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="css/style-responsive.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
.card{
border-radius:10px;
padding:20px;
text-align:center;
color:white;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.bg-primary{background:#2d7be5;}
.bg-success{background:#1f8f5c;}
.bg-info{background:#17a2b8;}
.bg-danger{background:#dc3545;}

.card h2{
font-size:32px;
font-weight:bold;
margin-bottom:10px;
}

.dashboard-cards{
display:flex;
flex-wrap:wrap;
gap:20px;
margin-bottom:20px;
}

.dashboard-card{
flex:1 1 calc(25% - 20px);
color:white;
padding:25px;
border-radius:10px;
position:relative;
font-family:Arial;
}

.dashboard-card h2{
margin:0;
font-size:32px;
font-weight:bold;
}

.dashboard-card p{
margin:5px 0 0;
opacity:0.9;
}

.card-blue{
background:#3b82f6;
}

.card-green{
background:#22c55e;
}

.card-cyan{
background:#06b6d4;
}

.card-red{
background:#ef4444;
}

.dashboard-card i{
position:absolute;
right:20px;
top:20px;
font-size:30px;
opacity:0.4;
}

@media(max-width:1000px){
.dashboard-card{
flex:1 1 calc(50% - 20px);
}
}

@media(max-width:600px){
.dashboard-card{
flex:1 1 100%;
}
}

.chart-container{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
margin-top:20px;
}

canvas{
max-width:100%;
height:300px !important;
}

.chart-row{
display:flex;
gap:20px;
margin-top:20px;
flex-wrap:wrap;
}


</style>	
		
		
</head>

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


<!-- Grafik Bar -->
<div class="dashboard-cards">

<div class="dashboard-card card-blue">
<h2><?php echo $total_pegawai; ?></h2>
<p>Total Pegawai</p>
<i class="fas fa-users"></i>
</div>

<div class="dashboard-card card-green">
<h2><?php echo $absen_masuk; ?></h2>
<p>Hadir Hari Ini</p>
<i class="fas fa-check"></i>
</div>

<div class="dashboard-card card-cyan">
<h2><?php echo $absen_pulang; ?></h2>
<p>Absen Pulang</p>
<i class="fas fa-clock"></i>
</div>

<div class="dashboard-card card-red">
<h2><?php echo $tidak_hadir; ?></h2>
<p>Tidak Hadir</p>
<i class="fas fa-times"></i>
</div>

</div>

<div class="chart-row">

<div class="chart-box">
<h3>Grafik Kehadiran Hari Ini</h3>
<canvas id="pieChart"></canvas>
</div>

<div class="chart-card">

<h4>Absensi Per Bulan</h4>

<div class="chart-container">
<canvas id="barChart"></canvas>
</div>

</div>
			</ul>
			<div class="row-fluid">
			</div>		
		</div>
			</div>
			</div>
			
			
	</div><!--/.fluid-container-->
	
			<!-- end: Content -->
		</div><!--/#content.span10-->
		</div><!--/fluid-row-->
	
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

		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

		<script src="assets/js/jquery.min.js"></script>

		<script src="assets/bootstrap/js/bootstrap.min.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.min.js"></script>
	<!-- end: JavaScript-->

	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const pieCtx = document.getElementById("pieChart");

var pieChart = new Chart(pieCtx,{
type:'pie',
data:{
labels:['Hadir','Pulang','Tidak Hadir'],
datasets:[{
data:[0,0,0],
backgroundColor:[
'#28a745',
'#17a2b8',
'#dc3545'
]
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

function loadAbsensi(){

fetch("get_absensi.php")
.then(response => response.json())
.then(data => {

pieChart.data.datasets[0].data = [
data.hadir,
data.pulang,
data.tidak
];

pieChart.update();

});

}

loadAbsensi();
setInterval(loadAbsensi,5000); // update tiap 5 detik

function loadBulanan(){

fetch("get_absensi_bulanan.php")
.then(res => res.json())
.then(data => {

barChart.data.datasets[0].data = data;
barChart.update();

})
.catch(err => console.log(err));

}

loadBulanan();
setInterval(loadBulanan,5000);

const ctx = document.getElementById('barChart');

var barChart = new Chart(ctx,{
type:'bar',
data:{
labels:['Jan','Feb','Mar','Apr','Mei','Jun'],
datasets:[{
label:'Jumlah Kehadiran',
data:[120,150,170,160,180,200],
backgroundColor:'#1e88e5'
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
	
</body>
</html>
