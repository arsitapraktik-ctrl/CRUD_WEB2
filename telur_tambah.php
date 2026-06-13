<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $tanggal = $_POST['tanggal'];
    $jumlah  = $_POST['jumlah'];
    $harga   = $_POST['harga'];

    mysqli_query($conn,
    "INSERT INTO telur
    VALUES(NULL,'$tanggal','$jumlah','$harga')");

    header("Location: telur.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data Telur</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Tambah Data Telur</h2>

<form method="POST">

<div class="mb-3">
<label>Tanggal</label>
<input type="date"
name="tanggal"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Jumlah Telur</label>
<input type="number"
name="jumlah"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number"
name="harga"
class="form-control"
required>
</div>

<button name="simpan"
class="btn btn-primary">
Simpan
</button>

<a href="telur.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>