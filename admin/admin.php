<?php
include "../config.php";
 session_start();
  
 if (!isset($_SESSION['username'])) {
	 header("Location: ../login/index.php");
 }
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="../images/smaba.ico" />

	<title>Admin Sistem Kelulusan SMABA</title>

	<link href="css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="index.html">
          <span class="align-middle">Admin Sistem Kelulusan SMABA</span>
        </a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Admin
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="index.php">
              <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
            </a>
					</li>

					<li class="sidebar-item active">
						<a class="sidebar-link" href="admin.php">
              <i class="align-middle" data-feather="user"></i> <span class="align-middle">Admin</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="siswa.php">
              <i class="align-middle" data-feather="users"></i> <span class="align-middle">Siswa</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="tambah_siswa.php">
              <i class="align-middle" data-feather="user-plus"></i> <span class="align-middle">Database Siswa</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="logout.php">
              <i class="align-middle" data-feather="log-out"></i> <span class="align-middle">Log Out</span>
            </a>
					</li>

			</div>
		</nav>

		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
          			<i class="hamburger align-self-center"></i>
        		</a>
			</nav>

			<main class="content">
				<div class="container-fluid p-0">

					<h1 class="h3 mb-3">Admin</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Daftar Admin</h5>
								</div>
								<div class="card-body">

								<form class="form-inline" action="tambah_admin.php">
                            <div class="input-group col-md-12">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary"><span>Tambah Akun Admin</span></button>
                                </span>
                            </div>
                        </form>

								<?php
            

                        $tabel = mysqli_query($conn,"select * from admin order by username ");
                      
             ?>
            <div class="row">
              <div class="col-md-12">
                <div class="table-wrap">
                  <table class="table table-hover my-0">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Password</th>
                        <th>&nbsp;</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      while ($hasil = mysqli_fetch_array($tabel)) {
                       ?>
                       <tr>
                         <td><?php echo $no++; ?></td>
                         <td><?php echo $hasil['username']; ?></td>
                         <td><?php echo $hasil['password']; ?></td>
                         <td>
                           <a href="admin.php"><span data-feather="edit"></span><span> Edit</span></a>
                           <br>
						   <br>
                           <a href="admin.php"><span data-feather="x-circle"></span><span> Delete</span></a>
                         </td>
                       </tr>
                       <?php
                     }
                        ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</main>

			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-start">
							<p class="mb-0">
								<strong>Admin Sistem Kelulusan - SMA Negeri 1 Bawang</strong></a>&copy;
							</p>
						</div>			
					</div>
			
				</div>
			</footer>
		</div>
	</div>

	<script src="js/app.js"></script>

</body>

</html>