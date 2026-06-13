<?php
include '../peternakan_puyuh/koneksi.php';

if(isset($_POST['simpan'])){

    $jenis_puyuh = $_POST['jenis_puyuh'];
    $umur        = $_POST['umur'];
    $harga       = $_POST['harga'];

    mysqli_query($conn,
    "INSERT INTO puyuh_afkir
    VALUES(NULL,'$jenis_puyuh','$umur','$harga')");

    header("Location: afkir.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data Puyuh Afkir</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Tambah Data Puyuh Afkir</h2>

<form method="POST">

<div class="mb-3">
<label>Jenis Puyuh</label>
<input type="string"
name="jenis_puyuh"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Umur</label>
<input type="number"
name="umur"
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

<a href="afkir.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>