<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM telur WHERE id='$id'");

header("Location: telur.php");

?>