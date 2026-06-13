<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $status   = $_POST['status'];

    mysqli_query($conn,
    "INSERT INTO users(username,password,status)
    VALUES('$username','$password','$status')");

    echo "
    <script>
        alert('Registrasi berhasil!');
        window.location='login.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5 mt-5">

<div class="card shadow">

<div class="card-header text-center">
<h3>Register</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select"
required>

<option value="">-- Pilih Status --</option>
<option value="Admin">Admin</option>
<option value="User">User</option>

</select>

</div>

<button
type="submit"
name="register"
class="btn btn-success w-100">

Register

</button>

</form>

<hr>

<p class="text-center">

Sudah punya akun?

<a href="login.php">
Login
</a>

</p>

</div>
</div>

</div>
</div>
</div>

</body>
</html>