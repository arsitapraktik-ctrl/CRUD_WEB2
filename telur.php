<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM telur");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Telur Puyuh</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Data Telur Puyuh</h2>

<a href="dashboard.php" class="btn btn-secondary">
    Kembali
</a>

<a href="telur_tambah.php" class="btn btn-primary">
    Tambah Data
</a>

<hr>

<table class="table table-bordered table-striped">

<tr>
    <th>ID</th>
    <th>Tanggal</th>
    <th>Jumlah Telur</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id']; ?></td>
<td><?= $d['tanggal']; ?></td>
<td><?= $d['jumlah_telur']; ?></td>
<td>Rp <?= number_format($d['harga']); ?></td>

<td>

<a href="telur_edit.php?id=<?= $d['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="telur_hapus.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>