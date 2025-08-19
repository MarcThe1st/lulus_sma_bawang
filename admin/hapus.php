<?php 
include '../config.php';

mysqli_query($conn, "DELETE FROM daftar_siswa_lulus");

header("location:tambah_siswa.php?hapus=$berhasil");
?>