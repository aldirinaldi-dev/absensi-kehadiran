<?php
session_start();
?>

<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user = '$id'");
$row = mysqli_fetch_assoc($data);
?>

<?php if(isset($_GET['pesan']) && $_GET['pesan']=="update_sukses"){ ?>
<div class="alert alert-success alert-dismissible fade show">
    Data user berhasil diupdate
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php } ?>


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


    <div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-header text-center" style="background:#5f86a8;color:white;">
                    <strong>Edit User ID : <?= $id; ?></strong>
                </div>

                <div class="card-body">

                    <form action="proses_user.php" method="POST">

                        <input type="hidden" name="id_user" value="<?= $row['id_user']; ?>">
                        <br>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="user_name" class="form-control"
                            value="<?= $row['user_name']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru (Kosongkan jika tidak ganti)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <br>
                        <div class="text-center">
                            <button type="submit" name="update" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="daftar_user.php" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>

                    </form>
                    <br>
                </div>
            </div>

        </div>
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

<script>
function validasiUser(){

var username = document.getElementById("username").value;
var password = document.getElementById("password").value;

if(username == "" && password == ""){
alert("Username dan Password harus diisi!");
return false;
}

if(username == ""){
alert("Username harus diisi!");
return false;
}

}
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

</body>
</html>
