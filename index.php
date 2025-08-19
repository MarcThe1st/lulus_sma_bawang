<?php
include "config.php";
include "counter.php";
?>
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet" />
    <link href="css/main.css" rel="stylesheet" type="text/css" media="all"/>
    <link rel="icon" type="image/x-icon" href="images/smaba.ico">
    <title>Garlic Kelulusan</title>
    <link href="https://fonts.googleapis.com/css?family=Lato:100,100i,300,300i,400,400i,700,700i,900,900i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <style type="text/css">
			.img-wrap, h1{
				text-align: center;
			
			}
			.img-wrap a img{
 					display:block;
			}
			.img-wrap > a{
 					display:inline-block;
 					vertical-align: middle;
 					border: 1px solid #555
			}
		</style>
  </head>
  <body>

  <script>
var countDownDate = new Date("May 9, 2023 13:22:10").getTime();

var x = setInterval(function() {

  var now = new Date().getTime();
    
  var distance = countDownDate - now;
    
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
  document.getElementById("countdown").innerHTML = days + "d " + hours + "h "
  + minutes + "m " + seconds + "s ";
    
  if (distance < 0) {
    clearInterval(x);
    window.location.href = "cari.php";
  }
}, 1000);
</script>

    <div class="s01">
      <form name="form1" method="get" action="hasil.php">
        <div class="img-wrap">
      <img src="images/dindik.png" width="150px" height="150px">
      <img src="images/smaba.png" width="150px" height="150px">
        </div>
      <fieldset>
        <h1 align="center" style="color:white;">Pengumuman Kelulusan</h1>
        <h1 align="center" style="color:white;">Siswa Kelas XII</h1>
        <h2 align="center" style="color:white;">SMA Negeri 1 Bawang</h2>
        <h3 align="center" style="color:white;">Tahun Pelajaran 2022/2023</h3>
      </fieldset>
      <h1 align="center" style="color:white; font-size: 60px;" id="countdown"></h1>
      </form>
  </div>
</body>
</html>
