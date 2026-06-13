<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $status   = $_POST['status'];

    $query = mysqli_query($conn,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    AND status='$status'");

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['status'] = $status;

        header("Location: dashboard.php");

    }else{
        echo "
        <script>
        alert('Login gagal');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5 mt-5">

<div class="card shadow">

<div class="card-header text-center">
<h3>Login</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text"
name="username"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password"
name="password"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Status</label>

<select name="status"
class="form-select">

<option value="Admin">Admin</option>
<option value="User">User</option>

</select>

</div>

<button
type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

<hr>

<p class="text-center">

Belum punya akun?

<a href="register.php">
Register
</a>

</p>

</div>
</div>

</div>
</div>
</div>

</body>
</html>