<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM buku WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Edit Buku</h2>

<form action="update.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $d['id']; ?>">

<div class="mb-3">
<label>Judul</label>
<input
type="text"
name="judul"
class="form-control"
value="<?php echo $d['judul']; ?>">
</div>

<div class="mb-3">
<label>Penulis</label>
<input
type="text"
name="penulis"
class="form-control"
value="<?php echo $d['penulis']; ?>">
</div>

<div class="mb-3">
<label>Tahun</label>
<input
type="text"
name="tahun"
class="form-control"
value="<?php echo $d['tahun']; ?>">
</div>

<button class="btn btn-warning">
Update
</button>

<a href="dashboard.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>