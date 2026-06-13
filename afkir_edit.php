<?php
include '../peternakan_puyuh/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query($conn,
"SELECT * FROM puyuh_afkir WHERE id='$id'")
);

if(isset($_POST['update'])){

    $jenis_puyuh = $_POST['jenis_puyuh'];
    $umur        = $_POST['umur'];
    $harga       = $_POST['harga'];

    mysqli_query($conn,
    "UPDATE puyuh_afkir SET
    jenis_puyuh='$jenis_puyuh',
    umur='$umur',
    harga='$harga'
    WHERE id='$id'");

    header("Location: afkir.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data Puyuh Afkir</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Edit Data Puyuh Afkir</h2>

<form method="POST">

<div class="mb-3">
<label>Jenis Puyuh</label>
<input
type="text"
name="jenis_puyuh"
class="form-control"
value="<?= $data['jenis_puyuh']; ?>"
required>
</div>

<div class="mb-3">
<label>Umur (bulan)</label>
<input
type="number"
name="umur"
class="form-control"
value="<?= $data['umur']; ?>"
required>
</div>

<div class="mb-3">
<label>Harga</label>
<input
type="number"
name="harga"
class="form-control"
value="<?= $data['harga']; ?>"
required>
</div>

<button
type="submit"
name="update"
class="btn btn-warning">
Update
</button>

<a href="afkir.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>