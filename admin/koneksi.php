<?php

$koneksi = mysqli_connect("localhost","root","","absen_new");

if(!$koneksi){
    die("Koneksi gagal: ".mysqli_connect_error());
}

?>