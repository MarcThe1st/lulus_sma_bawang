<?php

include '../config.php';
$username = $_POST['username'];
$password = $_POST['password'];

mysqli_query($conn, "INSERT INTO admin SET username='$username', password='$password'");

header("location:admin.php");

?>
