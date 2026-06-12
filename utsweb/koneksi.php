<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "uts_web2"
);

if(!$koneksi){
    die("Koneksi gagal");
}
?>