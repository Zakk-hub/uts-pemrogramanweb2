<?php

include 'koneksi.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$tahun = $_POST['tahun'];

mysqli_query(
    $koneksi,
    "UPDATE buku
    SET
    judul='$judul',
    penulis='$penulis',
    tahun='$tahun'
    WHERE id='$id'"
);

header("location:dashboard.php");

?>