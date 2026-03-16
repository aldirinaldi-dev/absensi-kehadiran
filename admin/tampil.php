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

<!-- script alert berhasil disimpan -->

<?php
if(isset($_GET['pesan']) && $_GET['pesan'] == "berhasil"){
?>
    <div id="alert-sukses" class="alert alert-success">
        Data berhasil disimpan!
    </div>

    <script>
        setTimeout(function() {
            var alertBox = document.getElementById("alert-sukses");
            if(alertBox){
                alertBox.style.display = "none";
            }
        }, 3000); // 3000 = 3 detik
    </script>
<?php
}
?>

<!-- penutup alert -->


<!-- session login -->

<?php
session_start();
?>

<!-- end login -->


<!DOCTYPE html>
<html lang="en">
<head>
	
	<!-- start: Meta -->
	<meta charset="utf-8">
	<title></title>
	<meta name="description" content="Bootstrap Metro Dashboard">
	<meta name="author" content="Dennis Ji">
	<meta name="keyword" content="Metro, Metro UI, Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Meta -->
	
	<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link id="bootstrap-style" href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="css/style-responsive.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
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
			
			

			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon white edit"></i><span class="break"></span>Absen Masuk</h2>
						<div class="box-icon">
							<a href="tampil_hapusall.php" class="btn-setting"><i class="halflings-icon white wrench"></i></a>
						</div>
					</div>
					<div class="box-content">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">


<div>

</div>

</div>
					
<div class="panel panel-primary">

<div class="panel-heading">
<h3 class="panel-title">
<i class="glyphicon glyphicon-edit"></i>
</h3>
</div>

<div class="panel-body">

<div class="panel-body">



<div class="table-responsive">

<table id="tabel_absensi" class="table table-bordered table-striped">

<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>NIP</th>
<th>Tanggal</th>
<th>Waktu</th>
<th width="70">Aksi</th>
</tr>
</thead>

<tbody>

<?php

$query = "SELECT * FROM absen_masuk order by id desc";

$data = mysqli_query($koneksi,$query);

if(!$data){
    die("Query Error : ".mysqli_error($koneksi));
}

$no=1;

while($d = mysqli_fetch_array($data)){

?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['nip']; ?></td>
<td><?php echo $d['tanggal']; ?></td>
<td><?php echo $d['waktu']; ?></td>

<td>

<a href="tbl_pegawai.php?id=<?=$d['id']?>" class="btn btn-secondary btn-sm">
<i class="fa fa-eye"></i>
</a>

<a href="#" 
onclick="hapusData(<?php echo $d['id']; ?>)" 
class="btn btn-danger btn-sm">
<i class="halflings-icon white trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>


</div>
</div>
</div>

</div>
</div>
</tbody>
</table>

			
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

		<script src="bootstrap/js/bootstrap.min.js"></script>

		<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

     	<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

     	<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

     	<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

		<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

		<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

		<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

		<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

		<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

		<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

	<!-- end: JavaScript-->


<!-- java script otomatis nip -->

<script>
document.getElementById("nama").addEventListener("change", function(){
    document.getElementById("nip").value = this.value;	
});
</script>

<!-- end nip -->


<!-- java script jam -->
<script>
function updateJam() {
    const sekarang = new Date();

    let jam = sekarang.getHours().toString().padStart(2, '0');
    let menit = sekarang.getMinutes().toString().padStart(2, '0');
    let detik = sekarang.getSeconds().toString().padStart(2, '0');

    document.getElementById("jam").innerHTML = jam + ":" + menit + ":" + detik;
}

setInterval(updateJam, 1000);
updateJam();
</script>

<!-- end jam -->


<!-- pagination -->

<style>
.dataTables_length{
margin-right:20px;
}

.dt-buttons{
margin-left:20px;
}
</style>

<script>

$(document).ready(function(){

$('#tabel_absensi').DataTable({

responsive:true,
autoWidth:false,

pageLength:10,

lengthMenu:[
[5,10,25,50,100],
[5,10,25,50,100]
],

dom:'lBfrtip',

buttons:[
'copy',
'excel',
'print'
]

});

});

</script>

<!-- end pagination -->



<script>
document.getElementById("myInput").addEventListener("keyup", function() {
let value = this.value.toLowerCase();
let rows = document.querySelectorAll("tbody tr");

rows.forEach(function(row){
row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
});
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function hapusData(id){

Swal.fire({
  title: 'Yakin hapus data?',
  text: "Data yang dihapus tidak bisa dikembalikan!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#d33',
  cancelButtonColor: '#3085d6',
  confirmButtonText: 'Ya, Hapus!',
  cancelButtonText: 'Batal'
}).then((result) => {
  if (result.isConfirmed) {
      window.location = "hapus.php?id=" + id;
  }
});

}
</script>

<?php if(isset($_GET['pesan']) && $_GET['pesan']=="hapus"){ ?>
<script>
Swal.fire({
icon: 'success',
title: 'Berhasil!',
text: 'Data berhasil dihapus',
confirmButtonColor: '#28a745'
});
</script>
<?php } ?>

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
