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
include 'koneksi.php'; // Pastikan koneksi database sudah benar
$query = mysqli_query($koneksi, "SELECT * FROM user"); // Ganti 'user' sesuai nama tabelmu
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

<style>
    .card{
border-radius:8px;
box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.card-header{
font-size:18px;
font-weight:600;
}

.table td{
vertical-align:middle;
}

.card-custom{
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.card-header-custom{
    background:#5f86a8;
    color:white;
    font-weight:bold;
    font-size:18px;
}

.btn-tambah{
    background:#5f86a8;
    color:white;
}

.btn-tambah:hover{
    background:#4b6f8d;
}

.card-header-custom{
    background:#5f86a8;
    color:white;
    padding:10px 15px;
}

.card-header-custom h5{
    margin:0;
}

.card-header-custom .btn{
    border-radius:4px;
}

.card{
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.card-header-custom{
    background:#5f86a8;
    color:white;
    padding:12px;
}

.card-header-custom h5{
    margin-bottom:5px;
}
</style>    

    <meta charset="UTF-8">

  <div class="card-header card-header-custom text-center">

    <a href="tambah_admin.php" class="btn btn-light btn-sm font-weight-bold">
        + Tambah User
    </a>

</div>

<div class="card-body p-3">

<table class="table table-hover mb-0">
<thead class="thead-dark">
<tr>
<th>ID</th>
<th>Username</th>
<th>Password (Hashed)</th>
<th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>
<?php while($d = mysqli_fetch_assoc($query)): ?>

<tr>
<td><?= $d['id_user']; ?></td>

<td>
<strong><?= $d['user_name']; ?></strong>
</td>

<td>
<small class="text-muted">
<?= substr($d['password'],0,20); ?>...
</small>
</td>

<td class="text-center">

<a href="edit_user.php?id=<?= $d['id_user']; ?>" 
class="btn btn-warning btn-sm">
Edit
</a>

<a href="proses_user.php?hapus=<?php echo $d['id_user']; ?>" 
class="btn btn-danger tombol-hapus">
Hapus
</a>

</td>
</tr>

<?php endwhile; ?>
</tbody>

</table>

</div>
</div>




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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.tombol-hapus').forEach(function(tombol){

tombol.addEventListener('click', function(e){

e.preventDefault();

const link = this.getAttribute('href');

Swal.fire({
title: 'Yakin hapus user?',
text: "Data user akan dihapus permanen!",
icon: 'warning',
showCancelButton: true,
confirmButtonText: 'Ya, Hapus!',
cancelButtonText: 'Batal'
}).then((result) => {

if(result.isConfirmed){
window.location.href = link;
}

});

});

});

</script>




<?php
if(isset($_GET['pesan'])){

if($_GET['pesan']=="hapus_sukses"){
?>

<script>
Swal.fire({
icon:'success',
title:'Berhasil',
text:'User berhasil dihapus'
})
</script>

<?php
}

if($_GET['pesan']=="update_sukses"){
?>

<script>
Swal.fire({
icon:'success',
title:'Berhasil',
text:'User berhasil diupdate'
})
</script>

<?php
}

if($_GET['pesan']=="tambah_sukses"){
?>

<script>
Swal.fire({
icon:'success',
title:'Berhasil',
text:'User berhasil ditambahkan'
})
</script>

<?php
}

}
?>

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
