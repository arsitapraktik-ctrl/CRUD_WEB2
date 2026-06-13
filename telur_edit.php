<?php
include '../peternakan_puyuh/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query($conn,
"SELECT * FROM telur WHERE id='$id'")
);

if(isset($_POST['update'])){

    $tanggal = $_POST['tanggal'];
    $jumlah  = $_POST['jumlah'];
    $harga   = $_POST['harga'];

    mysqli_query($conn,
    "UPDATE telur SET
    tanggal='$tanggal',
    jumlah_telur='$jumlah',
    harga='$harga'
    WHERE id='$id'");

    header("Location: telur.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data Telur</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Edit Data Telur</h2>

<form method="POST">

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control"
value="<?= $data['tanggal']; ?>" required>
</div>

<div class="mb-3">
<label>Jumlah Telur</label>
<input type="number" name="jumlah" class="form-control"
value="<?= $data['jumlah_telur']; ?>" required>
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control"
value="<?= $data['harga']; ?>" required>
</div>

<button type="submit" name="update" class="btn btn-warning">
Update
</button>

<a href="telur.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>