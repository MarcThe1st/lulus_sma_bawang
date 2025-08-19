<?php 
include '../config.php';
require 'excelReader/excel_reader2.php';
require 'excelReader/SpreadsheetReader.php';

$fileName = $_FILES["file"]["name"];
			$fileExtension = explode('.', $fileName);
      $fileExtension = strtolower(end($fileExtension));
			$newFileName = date("Y.m.d") . " - " . date("h.i.sa") . "." . $fileExtension;

			$targetDirectory = "uploads/" . $newFileName;
			move_uploaded_file($_FILES['file']['tmp_name'], $targetDirectory);

			$reader = new SpreadsheetReader($targetDirectory);
			foreach($reader as $key => $row){
				$nama = $row[0];
				$jenis_kelamin = $row[1];
				$nisn = $row[2];
				$tempat = $row[3];
				$tanggal_lahir = $row[4];
				$Kelas = $row[5];
				$nomor_ujian = $row[6];
				$keterangan = $row[7];
				mysqli_query($conn, "INSERT INTO daftar_siswa_lulus VALUES('$nama', '$jenis_kelamin', '00$nisn', '$tempat', '$tanggal_lahir', '$Kelas', '$nomor_ujian', '$keterangan')");
			}
 
header("location:tambah_siswa.php?berhasil=$berhasil");
?>

