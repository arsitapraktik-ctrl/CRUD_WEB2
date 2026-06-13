<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container-fluid">

<span class="navbar-brand">

Sistem Peternakan Puyuh

</span>

<a href="logout.php"
class="btn btn-light">

Logout

</a>

</div>

</nav>

<div class="container mt-4">

<div class="alert alert-success">

<h4>
Selamat Datang,
<?= $_SESSION['username']; ?>
</h4>

<p>
Status:
<?= $_SESSION['status']; ?>
</p>

</div>

<div class="row">

<div class="col-md-6">

<div class="card shadow">

<div class="card-body text-center">

<h3>Data Telur Puyuh</h3>

<p>Kelola data hasil produksi telur puyuh</p>

<a href="telur.php"
class="btn btn-primary">

Kelola Data

</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card shadow">

<div class="card-body text-center">

<h3>Data Puyuh Afkir</h3>

<p>
Kelola data penjualan puyuh afkir
</p>

<a href="afkir.php"
class="btn btn-success">

Kelola Data

</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>