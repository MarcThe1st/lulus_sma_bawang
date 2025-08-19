<?php 
 include "../config.php";
$filecounter=("../counter.txt");
$kunjungan=file($filecounter);
$visitor  = $kunjungan[0];
$visitor++;
$file=fopen($filecounter,"w");
fputs($file,"$visitor");
fclose($file);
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

					<li class="sidebar-item active">
						<a class="sidebar-link" href="index.php">
              <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
            </a>
					</li>

					<li class="sidebar-item">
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

					<h1 class="h3 mb-3">Dashboard</h1>

					<div class="row">
						<div class="col-xl-6 col-xxl-5 d-flex">
							<div class="w-100">
								<div class="row">
									<div class="col-sm-6">
										<div class="card">
											<div class="card-body">
												
												<div class="row">
													
													<div class="col mt-0">
														<h5 class="card-title">Jumlah Siswa</h5>
													</div>

													<div class="col-auto">
														<div class="stat text-primary">
															<i class="align-middle" data-feather="users"></i>
														</div>
													</div>
												</div>

												<?php
												$data_siswa = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus");
												$jumlah = mysqli_num_rows($data_siswa);
												$jumlah_siswa = $jumlah - 1;
												?>

												<h1 class="mt-1 mb-3"><?php echo $jumlah_siswa; ?></h1>
												
											</div>
										</div>
									</div>

									<div class="col-sm-6">
										<div class="card">
											<div class="card-body">
												<div class="row">
													
													<div class="col mt-0">
														<h5 class="card-title">Jumlah Pengunjung</h5>
													</div>

													<div class="col-auto">
														<div class="stat text-primary">
															<i class="align-middle" data-feather="user"></i>
														</div>
													</div>
												</div>

												<h1 class="mt-1 mb-3"><?php echo $kunjungan[0]; ?></h1>

											</div>
										</div>								
									</div>

								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-12 col-md-10 col-xxl-6 d-flex order-3 order-xxl-3">
							<div class="card flex-fill w-100">
								<div class="card-header">

									<h5 class="card-title mb-0">Data Siswa</h5>
								</div>
								<div class="card-body d-flex">
									<div class="align-self-center w-100">
										<div class="py-3">
											<div class="chart chart-xs">
												<canvas id="chartjs-dashboard-pie"></canvas>
											</div>
										</div>

												<?php
												$data_siswa_kelasipa1 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.MIPA.1'");
												$jumlah_kelasipa1 = mysqli_num_rows($data_siswa_kelasipa1);
												$jumlah_siswa_kelasipa1 = $jumlah_kelasipa1 - 1;

												$data_siswa_kelasipa2 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.MIPA.2'");
												$jumlah_kelasipa2 = mysqli_num_rows($data_siswa_kelasipa2);
												$jumlah_siswa_kelasipa2 = $jumlah_kelasipa2 - 1;

												$data_siswa_kelasipa3 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.MIPA.3'");
												$jumlah_kelasipa3 = mysqli_num_rows($data_siswa_kelasipa3);
												$jumlah_siswa_kelasipa3 = $jumlah_kelasipa3 - 1;

												$data_siswa_kelasipa4 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.MIPA.4'");
												$jumlah_kelasipa4 = mysqli_num_rows($data_siswa_kelasipa4);
												$jumlah_siswa_kelasipa4 = $jumlah_kelasipa4 - 1;

												$data_siswa_kelasipa5 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.MIPA.5'");
												$jumlah_kelasipa5 = mysqli_num_rows($data_siswa_kelasipa5);
												$jumlah_siswa_kelasipa5 = $jumlah_kelasipa5 - 1;

												$data_siswa_kelasipa6 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.MIPA.6'");
												$jumlah_kelasipa6 = mysqli_num_rows($data_siswa_kelasipa6);
												$jumlah_siswa_kelasipa6 = $jumlah_kelasipa6 - 1;

												$data_siswa_kelasips1 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.IPS.1'");
												$jumlah_kelasips1 = mysqli_num_rows($data_siswa_kelasips1);
												$jumlah_siswa_kelasips1 = $jumlah_kelasips1 - 1;

												$data_siswa_kelasips2 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.IPS.2'");
												$jumlah_kelasips2 = mysqli_num_rows($data_siswa_kelasips2);
												$jumlah_siswa_kelasips2 = $jumlah_kelasips2 - 1;
												
												$data_siswa_kelasips3 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.IPS.3'");
												$jumlah_kelasips3 = mysqli_num_rows($data_siswa_kelasips3);
												$jumlah_siswa_kelasips3 = $jumlah_kelasips3 - 1;

												$data_siswa_kelasips4 = mysqli_query($conn,"SELECT * FROM daftar_siswa_lulus WHERE Kelas='XII.IPS.4'");
												$jumlah_kelasips4 = mysqli_num_rows($data_siswa_kelasips4);
												$jumlah_siswa_kelasips4 = $jumlah_kelasips4 - 1;
												?>

										<table class="table mb-0">
											<tbody>
												<tr>
													<td>XII MIPA 1</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasipa1; ?></td>
												</tr>
												<tr>
													<td>XII MIPA 2</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasipa2; ?></td>
												</tr>
												<tr>
													<td>XII MIPA 3</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasipa3; ?></td>
												</tr>
												<tr>
													<td>XII MIPA 4</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasipa4; ?></td>
												</tr>
												<tr>
													<td>XII MIPA 5</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasipa5; ?></td>
												</tr>
												<tr>
													<td>XII MIPA 6</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasipa6; ?></td>
												</tr>
												<tr>
													<td>XII IPS 1</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasips1; ?></td>
												</tr>
												<tr>
													<td>XII IPS 2</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasips2; ?></td>
												</tr>
												<tr>
													<td>XII IPS 3</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasips3; ?></td>
												</tr>
												<tr>
													<td>XII IPS 4</td>
													<td class="text-end"><?php echo $jumlah_siswa_kelasips4; ?></td>
												</tr>
											</tbody>
										</table>

									</div>
								</div>
							</div>
						</div>

						<div class="col-12 col-md-10 col-xxl-6 d-flex order-3 order-xxl-3">
							<div class="card flex-fill">
								<div class="card-header">

									<h5 class="card-title mb-0">Calendar</h5>
								</div>
								<div class="card-body d-flex">
									<div class="align-self-center w-100">
										<div class="chart">
											<div id="datetimepicker-dashboard"></div>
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
								<strong>Admin Sistem Kelulusan - SMA Negeri 1 Bawang</strong>&copy;
							</p>
						</div>
						
					</div>
				</div>
			</footer>
		</div>
	</div>

	<script src="js/app.js"></script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			// Pie chart
			new Chart(document.getElementById("chartjs-dashboard-pie"), {
				type: "pie",
				data: {
					labels: ["XII MIPA 1", "XII MIPA 2", "XII MIPA 3", "XII MIPA 4", "XII MIPA 5", "XII MIPA 6", "XII IPS 1", "XII IPS 2", "XII IPS 3", "XII IPS 4"],
					datasets: [{
						data: [<?php echo $jumlah_siswa_kelasipa1; ?>, <?php echo $jumlah_siswa_kelasipa2; ?>, <?php echo $jumlah_siswa_kelasipa3; ?>, <?php echo $jumlah_siswa_kelasipa4; ?>, <?php echo $jumlah_siswa_kelasipa5; ?>, <?php echo $jumlah_siswa_kelasipa6; ?>, <?php echo $jumlah_siswa_kelasips1; ?>, <?php echo $jumlah_siswa_kelasips2; ?>, <?php echo $jumlah_siswa_kelasips3; ?>, <?php echo $jumlah_siswa_kelasips4; ?>],
						backgroundColor: [
							window.theme.primary,
							window.theme.warning,
							window.theme.danger,
							window.theme.primary,
							window.theme.warning,
							window.theme.danger,
							window.theme.primary,
							window.theme.warning,
							window.theme.danger,
							window.theme.primary,
						],
						borderWidth: 5
					}]
				},
				options: {
					responsive: !window.MSInputMethodContext,
					maintainAspectRatio: false,
					legend: {
						display: false
					},
					cutoutPercentage: 75
				}
			});
		});
	</script>
	
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var date = new Date(Date.now() - 24 * 60 * 60);
			var defaultDate = date.getUTCFullYear() + "-" + (date.getUTCMonth() + 1) + "-" + date.getUTCDate();
			document.getElementById("datetimepicker-dashboard").flatpickr({
				inline: true,
				prevArrow: "<span title=\"Previous month\">&laquo;</span>",
				nextArrow: "<span title=\"Next month\">&raquo;</span>",
				defaultDate: defaultDate
			});
		});
	</script>

</body>

</html>