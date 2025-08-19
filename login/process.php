<?php
session_start();
include '../config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($conn,"select * from admin where username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
	$data = mysqli_fetch_array($login);

	$_SESSION['username'] = $data['username'];
    $_SESSION['password'] = $data['password'];
	header("location:../admin/index.php");

}else{
	header("location:index.php");
}

?>
