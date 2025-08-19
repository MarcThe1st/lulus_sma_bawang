<?php
include "config.php";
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
 
  </head>
    <body>
    <div class="s01">
    <div class="card card-6">
      <div class="card-body">
        <div class="row row-body">
        <?php
      if(isset($_GET['cari'])){
        $cari = $_GET['cari'];
        $data = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE nisn = '$cari'"); 
        if (mysqli_num_rows($data) == 0) {
          echo "NISN atau Nomor Ujian yang Anda Masukan tidak benar silahkan coba lagi";
        }
        else{
        $no=1;
        while($d = mysqli_fetch_array($data)){
          ?>
          <table>
            
            <tr>
              <td><p class="label">Nama</p></td>
              <td><p class="label"><?php echo $d['nama']; ?></p></td>
            </tr>
            
            <tr>
              <td><p class="label">NISN</p></td>
              <td><p class="label"><?php echo $d['nisn']; ?></p></td>
            </tr>
            
            <tr>
              <td><p class="label">Nomor Ujian</p></td>
              <td><p class="label"><?php echo $d['nomor_ujian']; ?></p></td>
            </tr>
            
            <tr>
              <td><p class="label">Jenis Kelamin</p></td>
              <td><p class="label"><?php echo $d['jenis_kelamin']; ?></p></td>
            </tr> 
            
            <tr>
              <td><p class="label">TTL</p></td>
              <td><p class="label"><?php echo $d['tempat']; ?>, <?php echo $d['tanggal_lahir']?></p></td>
            </tr>
            
            <tr>
              <td><p class="label">Kelas</p></td>
              <td><p class="label"><?php echo $d['Kelas']; ?></p></td>
            </tr>
            
            <tr>
              <td><p class="label">Keterangan</p></td>
              <td><p class="label"><u style="font-size:40px;"><i><?php echo $d['keterangan']; ?></i></u></p></td>
            </tr>  

            <tr>
            <td colspan="2"><p class="label">Info Tambahan</p></td>
            </tr>

            <tr>
           <td colspan="2"> <p class="label">1. Surat Keterangan Lulus (SKL) dapat diambil di SMAN 1 Bawang mulai hari tanggal</p></td>
            </tr>

            <tr>
            <td colspan="2"><p class="label">Senin, 08 Mei 2023 Pada Bapak Slamet Santoso S.Pd.I pada jam kerja</p></td>
            </tr>

            <tr>
            <td colspan="2"><p class="label">2. Mengenakan Pakaian Seragam Osis</p></td>
            </tr>

          </table>
          <?php } ?>
          <?php }} ?>
        </div>
        <div class="row row-space">
        <fieldset>
        <form name="form2" action="index.php">
            <button class="button-71" type="submit">Kembali</button>
        </form>
    </fieldset>
      </div>
        </div>
    </div>
  </div>
    </body>
</html>