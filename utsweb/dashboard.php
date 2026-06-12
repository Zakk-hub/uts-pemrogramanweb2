<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

    <h2>Dashboard</h2>

    <p>
        Selamat Datang
        <b><?php echo $_SESSION['username']; ?></b>
        (<?php echo $_SESSION['status']; ?>)
    </p>

    <a href="tambah.php" class="btn btn-success">
        Tambah Buku
    </a>

    <a href="logout.php" class="btn btn-danger">
        Logout
    </a>

    <hr>

    <?php
    include 'koneksi.php';

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku"
    );
    ?>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_array($data)){
        ?>

        <tr>

            <td><?php echo $no++; ?></td>

            <td><?php echo $d['judul']; ?></td>

            <td><?php echo $d['penulis']; ?></td>

            <td><?php echo $d['tahun']; ?></td>

            <td>

                <a
                href="edit.php?id=<?php echo $d['id']; ?>"
                class="btn btn-warning btn-sm">
                Edit
                </a>

                <a
                href="hapus.php?id=<?php echo $d['id']; ?>"
                class="btn btn-danger btn-sm">
                Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>