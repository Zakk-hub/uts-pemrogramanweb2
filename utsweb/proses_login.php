<?php

session_start();

include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$status   = $_POST['status'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM users
     WHERE username='$username'
     AND password='$password'
     AND status='$status'"
);

$cek = mysqli_num_rows($data);

if($cek > 0){

    $_SESSION['username'] = $username;
    $_SESSION['status'] = $status;

    header("location:dashboard.php");

}else{

    echo "
    <script>
    alert('Login Gagal');
    window.location='login.php';
    </script>
    ";

}

?>