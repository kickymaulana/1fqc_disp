<?php
session_name("fqc1_session");
ini_set('session.cookie_lifetime', 0);
session_start();

include "_function.php";

if (isset($_SESSION['user'])) {
?>

	<!doctype html>
	<html lang="en">

	<head>
		<title>Barcode</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!--<link href="vendors/font/font.css?family=Playfair+Display:400,700,900|Raleway" rel="stylesheet">-->
		<link rel="stylesheet" href="barcode/css/bootstrap.css">
		<link rel="stylesheet" href="barcode/css/animate.css">
		<!--<link rel="stylesheet" href="barcode/css/owl.carousel.min.css">-->
		<!--<link rel="stylesheet" href="barcode/fonts/ionicons/css/ionicons.min.css">-->
		<!--<link rel="stylesheet" href="barcode/fonts/fontawesome/css/font-awesome.min.css">-->
		<!-- Theme Style -->
		<link rel="stylesheet" href="barcode/css/style.css">
	</head>

	<body>

		<?php

		if (!(empty($_POST['barcode']))) //$_POST['reject']
		{
			$no_qrcode = strtoupper($_POST['barcode']);

			$true = false;

			if ($true == false) {

				if (strlen($no_qrcode) !== 10) {
					$formattidaksesuai = true;
				} else {
					// cek apakah qrcode sudah di scan
					$dataada = query_data_cek1($no_qrcode);

					if ($dataada > 0) {
						$true = false;
						$dataada = true;
					} else {

						if (
							$_SESSION['pabrik'] === "DALU 1" &&
							(substr($no_qrcode, 0, 2) == 'DN' ||
								substr($no_qrcode, 0, 2) == 'DL' ||
								substr($no_qrcode, 0, 2) == 'MP' ||
								substr($no_qrcode, 0, 3) == 'FQC')
						) {

							// if (substr($no_qrcode, 0, 4) == 'DN23') {
							// 	echo '<script>alert("Barcode Tidak Sesuai dengan bahan pabrik!!.");</script>';
							// 	echo '<script>window.location.href = "main.php";</script>';
							// } else {
							// 	$true = true;
							// }

							$true = true;
						} elseif ($_SESSION['pabrik'] === "DALU 2" && substr($no_qrcode, 0, 2) == 'IO') {
							$true = true;
						} else {
							$true = false;
							//$simpan = simpanoptfqc1($no_qrcode, $_SESSION['idmodel'], $_SESSION['user'], $_SESSION['pabrik']);
							echo '<script>alert("Barcode Tidak Sesuai dengan bahan pabrik!!.");</script>';
							echo '<script>window.location.href = "main.php";</script>';
							exit; // Ensure the script stops here
						}
					}
				}
			}


			if (substr($no_qrcode, 0, 3) === "FQC") {
				$true = true;
				// Cek untuk FQCD1tomi dan FQCD1ricky
				if (strpos($no_qrcode, "FQCD1") === 0) {
					$namaleader = substr($no_qrcode, 5); // Ambil nama leader dari string setelah "FQCD1"
					// Validasi leader yang diizinkan
					if ($namaleader === "ANDINI" || $namaleader === "NICHI" || $namaleader === "ASTRI" || $namaleader === "PUSPA" || $namaleader === "SRISUCI" || $namaleader === "INDAH" || $namaleader === "MAYA" || $namaleader === "DONI") {
						// Buat ID baru berdasarkan aturan Anda
						$today = date('Ymd', strtotime(getDataServer()));
						$char = 'FQCD1' . $namaleader . $today;
						$query = query("SELECT max(id_qrcode) as max_id
										FROM tb_hist_fqc
										WHERE id_qrcode LIKE '{$char}%' AND dept='FQC1' AND date(input_date)=curdate() GROUP BY id_qrcode ORDER BY id_qrcode DESC LIMIT 1");
						$getId = $query[0]['max_id'];
						$no = substr($getId, -8, 8);
						$no = (int) $no;
						$no += 1;
						$newId = $char . sprintf("%08s", $no);
						$no_qrcode = $newId;
					} else {
						echo '<script>alert("Kartu Sakti Tidak Di Kenal !!!.");</script>';
						echo '<script>window.location.href = "main.php";</script>';
						exit; // Memastikan skrip berhenti di sini
					}
				} else {
					echo '<script>alert("Kartu Sakti Tidak Di Kenal !!!.");</script>';
					echo '<script>window.location.href = "main.php";</script>';
					exit; // Memastikan skrip berhenti di sini
				}
			} else {
				// Jika tidak dimulai dengan "FQC", tetapkan nilai seperti semula
				$no_qrcode = $no_qrcode;
			}


			if ($true) {

				/** Terms FQC **/

				//$qrcode_exists = query_qrcode_exists($no_qrcode);//Cek apakah id qrcode sudah didaftarkan FQC1 
				//$fqc2_exists = query_fqc2_exists($no_qrcode);//Cek apakah operator 2 sudah ada.
				$_SESSION['troli'] = $_POST['troli'];
				$_SESSION['kd_oven'] = $_POST['kd_oven'];
				$_SESSION['op_asah'] = $_POST['operator_asah'];
				$_SESSION['op_grating'] = $_POST['operator_grating'];
				$_SESSION['insert_batch'] = isset($_POST['batch']) && !empty($_POST['batch']) ? $_POST['batch']  : '';
				$_SESSION['conveyor'] = $_POST['conveyor'];

				if (!empty($_POST['reject_priority'])) {
					$reject = $_POST['reject_priority'];
				} else {
					$reject = $_POST['reject'];
				}

				$kondisi = ($reject === "OK") ? 'OK' : '-';

				if (!empty($_SESSION['model_fqc'])) {

					$input_qrcode = insert_qrcode_fqc($no_qrcode, $_SESSION['user'], $_SESSION['dept'], $_SESSION['troli'], $_SESSION['kd_oven'], $_SESSION['kd_bkr'], $_SESSION['kd_smple'], $_SESSION['idmodel'], $_SESSION['op_asah'], $_SESSION['op_grating'], $_SESSION['insert_batch'], $_SESSION['conveyor'], $kondisi, $_SESSION['pabrik']);

					$input_packing = insert_qrcode_packing($no_qrcode, $_SESSION['idmodel'], $_SESSION['insert_batch']);

					if ($input_qrcode) {

						$query_ketentuan = query_ketentuan_fqc($reject);

						if ($query_ketentuan) {
							for ($i = 0; $i < sizeof($query_ketentuan); $i++) {
								$input_qrcode_inproses = insert_qrcode_fqc_inproses($no_qrcode, $reject, $query_ketentuan[$i]['dep_inproses'], $query_id_opt[0]['nama_opt'], $_SESSION['user'], $_SESSION['dept'], $_SESSION['troli'], $_SESSION['kd_oven'], $_SESSION['kd_bkr'], $_SESSION['kd_smple'], $_SESSION['op_asah'], $_SESSION['op_grating'], $_SESSION['insert_batch'], $_SESSION['conveyor'], $_SESSION['pabrik']);
							}
						}

						// CEK KONFLIK INPUT GANDA
							if (
								($_POST['buang'] == 1 && $_POST['hold'] == 1) ||
								($_POST['buang'] == 1 && $_POST['tambal'] == 1) ||
								($_POST['buang'] == 1 && $_POST['perlakuan'] == 1)
							) {
								echo "<script>alert('Tidak boleh memilih Buang bersamaan dengan Hold, Tambal, atau Perlakuan!'); window.location.href='main.php';</script>";
								exit;
							}

							// DEFAULT
							$status = 0;

							// TAMBAL
							if ($_POST['tambal'] == 1) {
								$input_qrcode_hold = insert_qrcode_fqc_tambal(
									$no_qrcode, $reject, $query_ketentuan[0]['dep_buang'], $query_id_opt[0]['nama_opt'],
									$_SESSION['user'], $_SESSION['dept'], $_SESSION['troli'], $_SESSION['kd_oven'],
									$_SESSION['kd_bkr'], $_SESSION['kd_smple'], $_SESSION['op_asah'], $_SESSION['op_grating'],
									$_SESSION['insert_batch'], $_SESSION['conveyor'], $_SESSION['pabrik']
								);
								$status = 0;

							// HOLD
							} elseif ($_POST['hold'] == 1) {
								$input_qrcode_hold = insert_qrcode_fqc_hold(
									$no_qrcode, $reject, $query_ketentuan[0]['dep_buang'], $query_id_opt[0]['nama_opt'],
									$_SESSION['user'], $_SESSION['dept'], $_SESSION['troli'], $_SESSION['kd_oven'],
									$_SESSION['kd_bkr'], $_SESSION['kd_smple'], $_SESSION['op_asah'], $_SESSION['op_grating'],
									$_SESSION['insert_batch'], $_SESSION['conveyor'], $_SESSION['pabrik']
								);
								$status = 0;

							// PERLAKUAN
							} elseif ($_POST['perlakuan'] == 1) {
								$input_qrcode_hold2 = insert_qrcode_fqc_hold_perlakuan(
									$no_qrcode, $reject, $query_ketentuan[0]['dep_buang'], $query_id_opt[0]['nama_opt'],
									$_SESSION['user'], $_SESSION['dept'], $_SESSION['troli'], $_SESSION['kd_oven'],
									$_SESSION['kd_bkr'], $_SESSION['kd_smple'], $_SESSION['op_asah'], $_SESSION['op_grating'],
									$_SESSION['insert_batch'], $_SESSION['conveyor'], $_SESSION['pabrik']
								);
								$status = 0;

							// BUANG
							} elseif ($_POST['buang'] == 1) {
								if ($query_ketentuan[0]['dep_buang'] == 'filling') {
									$query_id_opt_buang = query_id_opt_filling($no_qrcode);
									$query_id_opt_buang[0]['nama_opt'] = $query_id_opt_buang[0]['penimbang'];
								} else {
									$query_id_opt_buang = query_id_opt($no_qrcode, $query_ketentuan[0]['dep_buang']);
								}

								$input_qrcode_buang = insert_qrcode_fqc_buang(
									$no_qrcode, $reject, $query_ketentuan[0]['dep_buang'], $query_id_opt_buang[0]['nama_opt'],
									$_SESSION['user'], $_SESSION['dept'], $_SESSION['troli'], $_SESSION['kd_oven'],
									$_SESSION['kd_bkr'], $_SESSION['kd_smple'], $_SESSION['op_asah'], $_SESSION['op_grating'],
									$_SESSION['insert_batch'], $_SESSION['conveyor'], $_SESSION['pabrik']
								);
								$status = 1;
							}


						if (substr($no_qrcode, 0, 3) !== "FQC") {
							$cekadadata = query_status_adadata($no_qrcode);
							if ($cekadadata > 0) {
								$update = update_qrcode_status($no_qrcode, $status);
							} else {
								$insert = insert_qrcode_status($no_qrcode, $status);
							}
						}
					} else {
						echo '<script>alert("Gagal Meyimpan Mohon Scan Ulang Kembali.");</script>';
						echo '<script>window.location.href = "main.php";</script>';
						exit; // Memastikan skrip berhenti di sini
					}
				}
			}
		}
		?>


		<!-- END header -->
		<section class="site-hero overlay" data-stellar-background-ratio="0.4">
			<div class="container">
				<div class="row align-items-center site-hero-inner justify-content-center">
					<div class="col-md-8 text-center">

						<?php if (($_SESSION['dept'] == 'QS') or ($_SESSION['dept'] == 'CUCI_CELUP') or ($_SESSION['dept'] == 'WASHING')) { ?>
							<div class="mb-5 element-animate">
								<h1>No.QR : <?php echo $no_qrcode; ?></h1>
								<h1>Opt : <?php echo $_SESSION['user']; ?></h1>
								<h1>Dept : <?php echo $_SESSION['dept']; ?></h1>
								<h1>Reject : <?php echo $reject; ?></h1>
							</div>
						<?php } elseif ($_SESSION['dept'] == 'FQC1') { ?>

							<?php if ($dataada) { ?>
								<div class="mb-5 element-animate">
									<h1>No.QR : <?php echo $no_qrcode; ?></h1>
									<h1>QRCODE Ini Sudah Di Scan !</h1>
								</div>
								<?php echo "<meta http-equiv='refresh' content='4;URL=main.php' />"; ?>
							<?php } elseif (empty($_SESSION['model_fqc'])) { ?>
								<div class="mb-5 element-animate">
									<h1>Maaf, Model Belum Dipilih</h1>
								</div>
								<?php echo "<meta http-equiv='refresh' content='4;URL=main.php' />"; ?>
							<?php } else { ?>

								<?php if ($true) : ?>
									<div class="mb-5 element-animate">
										<h1>No.QR : <?php echo $no_qrcode; ?></h1>
										<h1>Opt : <?php echo $_SESSION['user']; ?></h1>
										<h1>Dept : <?php echo $_SESSION['dept']; ?></h1>
										<h1>Reject : <?php echo $reject; ?></h1>
										<h1>Model: <?php echo $_SESSION['model_fqc']; ?></h1>
									</div>
									<?php echo "<meta http-equiv='refresh' content='4;URL=main.php' />"; ?>

								<?php elseif ($formattidaksesuai) : ?>
									<div class="mb-5 element-animate">
										<h2 style='color:white;'>Maaf, Barcode Tidak Dapat Disimpan!</h2>
										<h3 style='color:white;'><strong>No Qrcode : <?php echo $no_qrcode; ?></strong></h3>
										<h3 style='color:white;'>Mohon Periksa Scanner Dan Label Qrcode Anda Kembali!</h3>
										<a href="main.php" class="btn btn-primary" style="margin-top: 50px;">
											<h1 style='color:white;'>Klik Disini Untuk Scan Kembali</h1>
										</a>
									</div>
								<?php endif; ?>

							<?php } ?>

							<!-- <?php  } elseif ($_SESSION['dept'] == 'FQC2') { ?>
							<?php if ($filter_fqc > 0) { ?>
								<div class="mb-5 element-animate">
									<h1>No.QR : <?php echo $no_qrcode; ?></h1>
									<h1>Sudah Terdaftar</h1>
								</div>
							<?php } elseif (empty($_SESSION['model_fqc'])) { ?>
								<div class="mb-5 element-animate">
									<h1>Maaf, Model Belum Dipilih</h1>
								</div>
							<?php } else { ?>
								<div class="mb-5 element-animate">
									<h1>No.QR : <?php echo $no_qrcode; ?></h1>
									<h1>Opt : <?php echo $_SESSION['user']; ?></h1>
									<h1>Dept : <?php echo $_SESSION['dept']; ?></h1>
									<h1>Reject : <?php echo $reject; ?></h1>
									<h1>Model : <?php echo $_SESSION['model_fqc']; ?></h1>

								</div>
							<?php } ?>
						<?php } else { ?>
							<div class="mb-5 element-animate">
								<h1>No.QR : <?php echo $no_qrcode; ?></h1>
								<h1>Opt : <?php echo $_SESSION['user']; ?></h1>
								<h1>Dept : <?php echo $_SESSION['dept']; ?></h1>
								<h1>Reject : <?php echo $_POST['reject']; ?></h1>

							</div>
						<?php } ?> -->

					</div>
				</div>
			</div>
		</section>
		<!-- END section -->

		<!-- loader -->

	<?php
	//echo "<script type='text/javascript'>setTimeout('history.go(-1)', 1000);</script>";
	echo "<meta http-equiv='refresh' content='4;URL=main.php' />";
} elseif (empty($_POST['reject'])) {
	echo "<section class='site-hero overlay' data-stellar-background-ratio='0.4'>";
	echo "<div class='container'>";
	echo "<div class='row align-items-center site-hero-inner justify-content-center'>";
	echo "<div class='col-md-8 text-center'>";
	echo "<div class='mb-5 element-animate'>";
	echo "<h1>Maaf, Item Reject Masih Belum Dipilih</h1>";
	echo "</div></div></div></div></section>";
	echo "<script type='text/javascript'>setTimeout('history.go(-1)', 1000);</script>";
	echo "<meta http-equiv='refresh' content='1;URL=main.php?#barcode' />";
} elseif (empty($_POST['barcode'])) {
	echo "<section class='site-hero overlay' data-stellar-background-ratio='0.4'>";
	echo "<div class='container'>";
	echo "<div class='row align-items-center site-hero-inner justify-content-center'>";
	echo "<div class='col-md-8 text-center'>";
	echo "<div class='mb-5 element-animate'>";
	echo "<h1>Maaf, QRCODE  Tidak Boleh Kosong</h1>";
	echo "</div></div></div></div></section>";
	echo "<script type='text/javascript'>setTimeout('history.go(-1)', 1000);</script>";
	echo "<meta http-equiv='refresh' content='1;URL=main.php?#barcode' />";
} else {
	header("location:main.php");
}

	?>
	<script src="barcode/js/jquery-3.2.1.min.js"></script>
	<script src="barcode/js/jquery-migrate-3.0.0.js"></script>
	<script src="barcode/js/popper.min.js"></script>
	<script src="barcode/js/bootstrap.min.js"></script>
	<script src="barcode/js/owl.carousel.min.js"></script>
	<script src="barcode/js/jquery.waypoints.min.js"></script>
	<script src="barcode/js/jquery.stellar.min.js"></script>
	<script src="barcode/js/main.js"></script>
	</body>

	</html>
