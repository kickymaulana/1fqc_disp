<?php
session_name("fqc1_session");
ini_set('session.cookie_lifetime', 0);
session_start();

if (isset($_SESSION['user'])) {
	include "_function.php";
	if ($_POST['trueqrcode'] == 1) {
		$no_qrcode = $_POST['barcode'];
		echo $no_qrcode;
	}
?>
	<!doctype html>
	<html lang="en">

	<head>
		<title>Barcode</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Bootstrap 4.6 (no internal CSS) -->
		<link rel="stylesheet" href="barcode/css/bootstrap.min.css">
	</head>

	<body class="bg-light">

		<?php
		if (($_SESSION['dept'] == 'FQC1') or ($_SESSION['dept'] == 'FQC2')) {
			$reject = query_ketentuan();
			$rej_prioritas = query_ketentuan_prioritas();
		} else {
			$reject = query_reject_not_priority($_SESSION['dept']);
			$rej_prioritas = query_reject_priority($_SESSION['dept']);
		}
		?>

		<!-- NAVBAR -->
		<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
			<a class="navbar-brand" href="#">Scanning</a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="topNav">
				<ul class="navbar-nav mr-auto">
					<li class="nav-item active"><span class="nav-link">Home</span></li>
				</ul>
				<span class="navbar-text">
					<span class="badge badge-info mr-2"><?php echo $_SESSION['user']; ?></span>
					<span class="badge badge-secondary mr-2"><?php echo $_SESSION['dept']; ?></span>
					<?php if (!empty($_SESSION['pabrik'])) : ?>
						<span class="badge badge-secondary mr-2"><?php echo $_SESSION['pabrik']; ?></span>
					<?php endif; ?>
					<a href="logout.php" class="btn btn-outline-danger btn-sm ml-2">Logout</a>
				</span>
			</div>
		</nav>

		<div class="container-fluid px-4">

			<?php if ($_SESSION['dept'] == 'VWASHING') { ?>
				<!-- ====== VWASHING ====== -->
				<div class="row justify-content-center">
					<div class="col-lg-7">
						<div class="card shadow-sm">
							<div class="card-header d-flex align-items-center justify-content-between">
								<div>
									<strong><?php echo $_SESSION['user'] . " - " . $_SESSION['dept']; ?></strong>
								</div>
								<div>
									<span class="badge badge-primary">
										<?php echo $_SESSION['perlakuan_texture'] . $_SESSION['perlakuan_spray_kasar']; ?>
									</span>
								</div>
							</div>
							<div class="card-body">
								<form action="fr_validasi.php" name="qrcode_true" method="POST" class="needs-validation" novalidate>
									<div class="form-group">
										<label for="kd_barcode">Scan Barcode</label>
										<input id="kd_barcode" name="v_barcode" type="text" class="form-control form-control-lg" placeholder="Tap Disini Sebelum Scan..." autofocus />
									</div>
									<div class="d-flex justify-content-end">
										<a href="logout.php" class="btn btn-outline-danger">Logout</a>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>

			<?php } elseif ($_SESSION['dept'] == 'VCUCI_CELUP') { ?>
				<!-- ====== VCUCI_CELUP ====== -->
				<div class="row justify-content-center">
					<div class="col-lg-7">
						<div class="card shadow-sm">
							<div class="card-header d-flex align-items-center justify-content-between">
								<div>
									<strong><?php echo $_SESSION['user'] . " - " . $_SESSION['dept']; ?></strong>
								</div>
								<div>
									<span class="badge badge-primary">
										<?php echo $_SESSION['perlakuan_texture'] . $_SESSION['perlakuan_spray_kasar']; ?>
									</span>
								</div>
							</div>
							<div class="card-body">
								<form action="fr_validasi_cc.php" name="qrcode_true" method="POST" class="needs-validation" novalidate>
									<div class="form-group">
										<label for="kd_barcode">Scan Barcode</label>
										<input id="kd_barcode" name="v_barcode" type="text" class="form-control form-control-lg" placeholder="Tap Disini Sebelum Scan..." autofocus />
									</div>
									<div class="d-flex justify-content-end">
										<a href="logout.php" class="btn btn-outline-danger">Logout</a>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>

			<?php } else { ?>

				<?php
				if (isset($_POST['model2'])) {
					unset($_SESSION['model_fqc']);
					unset($_SESSION['insert_batch']);

					$id = $_POST['model2'];
					$spec = query("SELECT * FROM tb_spec_fqc1 WHERE id=$id");
					$model = $spec[0]['model'] . ' | ' . $spec[0]['spesifikasi'] . ' | ' . $spec[0]['warna_base'];

					$query_berat = query_berat_model($_POST['model2']);
					$_SESSION['customer'] = $_POST['model3'];
					$_SESSION['idmodel'] = $id;
					$_SESSION['model_fqc'] = $model;
					$_SESSION['min'] = $query_berat[0]['min'];
					$_SESSION['max'] = $query_berat[0]['max'];

					$idbatch = array('1279', '1280', '1281', '1287', '1288', '1289', '1285', '1282', '1283', '1284', '1286', '1298', '1290', '1313', '1314', '1315', '1316', '1128', '1350', '1352', '968', '969', '970', '971', '972', '973', '1468', '1478', '1479', '1480', '1481', '1482', '1483', '1525', '1526', '1527', '1452', '1451', '1312');
					$_SESSION['batch'] = false;
					foreach ($idbatch as $id_batch) {
						if ($id_batch == $id) {
							$_SESSION['batch'] = true;
							$_SESSION['id_batch'] = $id;
							break;
						}
					}
				}

				if (isset($_POST['kode_bakar'])) {
					unset($_SESSION['kd_bkr']);
					$_SESSION['kd_bkr'] = $_POST['kode_bakar'];
				}
				$counter = count_fqc($_SESSION['today'], $_SESSION['tomorrow'], $_SESSION['user']);
				$counter_manual = count_fqc_manual($_SESSION['today'], $_SESSION['tomorrow'], $_SESSION['user']);
				$count_reject_tambal = count_reject_tambal($_SESSION['today'], $_SESSION['tomorrow'], $_SESSION['user']);
				$count_reject_hold = count_reject_hold($_SESSION['today'], $_SESSION['tomorrow'], $_SESSION['user']);

				$tgllogin = date('Y-m-d', strtotime($_SESSION['today']));
				?>

				<!-- ====== MAIN FQC FORM ====== -->
				<div class="row">
					<div class="col-12">
						<div class="card shadow-sm mb-4" style="max-width: 100%;">
							<div class="card-header">
								<div class="d-flex flex-wrap align-items-center">
									<div class="mr-2"><strong><?php echo $_SESSION['user'] . " - " . $_SESSION['dept'] . " - " . $_SESSION['pabrik'] . " - " . $tgllogin; ?></strong></div>
									<a href="model.php" class="badge badge-success mr-2"><?php echo empty($_SESSION['model_fqc']) ? "Pilih Customer" : $_SESSION['model_fqc']; ?></a>
									<span class="badge badge-info mr-2"><?php echo empty($_SESSION['customer']) ? "Customer" : $_SESSION['customer']; ?></span>
									<span class="badge badge-secondary mr-2"><?php echo $_SESSION['min'] . " gr - " . $_SESSION['max'] . " gr"; ?></span>
									<a href="fr_kdbakar.php" class="badge badge-primary mr-2">
										<?php echo empty($_SESSION['kd_bkr']) ? "Buat Kode Bakar" : $_SESSION['kd_bkr']; ?>
									</a>
								</div>
							</div>
							<div class="card-body">
								<form action="input_proses.php" name="qrcode_true" method="POST" id="fqc">
									<div class="form-row">
										<div class="form-group col-md-4">
											<label>Kode Oven</label>
											<select name="kd_oven" class="custom-select" required>
												<?php if (empty($_SESSION['kd_oven'])) { ?>
													<option value="">--Pilih Oven--</option>
													<option value="1kanan">1 Kanan</option>
													<option value="1kiri">1 Kiri</option>
													<option value="2kanan">2 Kanan</option>
													<option value="2kiri">2 Kiri</option>
													<option value="3kanan">3 Kanan</option>
													<option value="3kiri">3 Kiri</option>
													<option value="1a">1a</option>
													<option value="1b">1b</option>
													<option value="2a">2a</option>
													<option value="2b">2b</option>
													<option value="3a">3a</option>
													<option value="3b">3b</option>
													<option value="5a">5a</option>
													<option value="5b">5b</option>
													<option value="Oven Mini">Oven Mini</option>
													<option value="None">None</option>
												<?php } else { ?>
													<option value="1kanan" <?php if ($_SESSION['kd_oven'] == "1kanan") {
																				echo "selected";
																			} ?>>1 Kanan</option>
													<option value="1kiri" <?php if ($_SESSION['kd_oven'] == "1kiri") {
																				echo "selected";
																			} ?>>1 Kiri</option>
													<option value="2kanan" <?php if ($_SESSION['kd_oven'] == "2kanan") {
																				echo "selected";
																			} ?>>2 Kanan</option>
													<option value="2kiri" <?php if ($_SESSION['kd_oven'] == "2kiri") {
																				echo "selected";
																			} ?>>2 Kiri</option>
													<option value="3kanan" <?php if ($_SESSION['kd_oven'] == "3kanan") {
																				echo "selected";
																			} ?>>3 Kanan</option>
													<option value="3kiri" <?php if ($_SESSION['kd_oven'] == "3kiri") {
																				echo "selected";
																			} ?>>3 Kiri</option>
													<option value="1a" <?php if ($_SESSION['kd_oven'] == "1a") {
																			echo "selected";
																		} ?>>1a</option>
													<option value="1b" <?php if ($_SESSION['kd_oven'] == "1b") {
																			echo "selected";
																		} ?>>1b</option>
													<option value="2a" <?php if ($_SESSION['kd_oven'] == "2a") {
																			echo "selected";
																		} ?>>2a</option>
													<option value="2b" <?php if ($_SESSION['kd_oven'] == "2b") {
																			echo "selected";
																		} ?>>2b</option>
													<option value="3a" <?php if ($_SESSION['kd_oven'] == "3a") {
																			echo "selected";
																		} ?>>3a</option>
													<option value="3b" <?php if ($_SESSION['kd_oven'] == "3b") {
																			echo "selected";
																		} ?>>3b</option>
													<option value="5a" <?php if ($_SESSION['kd_oven'] == "5a") {
																			echo "selected";
																		} ?>>5a</option>
													<option value="5b" <?php if ($_SESSION['kd_oven'] == "5b") {
																			echo "selected";
																		} ?>>5b</option>
													<option value="Oven Mini" <?php if ($_SESSION['kd_oven'] == "Oven Mini") {
																					echo "selected";
																				} ?>>Oven Mini</option>
													<option value="None" <?php if ($_SESSION['kd_oven'] == "None") {
																				echo "selected";
																			} ?>>None</option>
												<?php } ?>
											</select>
										</div>

										<div class="form-group col-md-4">
											<label>Troly</label>
											<select name="troli" class="custom-select" required>
												<?php if (empty($_SESSION['troli'])) { ?>
													<option value="">--Pilih Troly--</option>
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="00-01">00-01</option>
													<option value="01-02">01-02</option>
													<option value="02-03">02-03</option>
													<option value="03-04">03-04</option>
													<option value="04-05">04-05</option>
													<option value="05-06">05-06</option>
													<option value="06-07">06-07</option>
													<option value="07-08">07-08</option>
													<option value="08-09">08-09</option>
													<option value="09-10">09-10</option>
													<option value="10-11">10-11</option>
													<option value="11-12">11-12</option>
													<option value="12-13">12-13</option>
													<option value="13-14">13-14</option>
													<option value="14-15">14-15</option>
													<option value="15-16">15-16</option>
													<option value="16-17">16-17</option>
													<option value="17-18">17-18</option>
													<option value="18-19">18-19</option>
													<option value="19-20">19-20</option>
													<option value="20-21">20-21</option>
													<option value="21-22">21-22</option>
													<option value="22-23">22-23</option>
													<option value="23-24">23-24</option>
													<option value="Oven Mini">Oven Mini</option>
													<option value="None">None</option>
												<?php } else { ?>
													<option value="1" <?php if ($_SESSION['troli'] == "1") {
																			echo "selected";
																		} ?>>1</option>
													<option value="2" <?php if ($_SESSION['troli'] == "2") {
																			echo "selected";
																		} ?>>2</option>
													<option value="3" <?php if ($_SESSION['troli'] == "3") {
																			echo "selected";
																		} ?>>3</option>
													<option value="4" <?php if ($_SESSION['troli'] == "4") {
																			echo "selected";
																		} ?>>4</option>
													<option value="5" <?php if ($_SESSION['troli'] == "5") {
																			echo "selected";
																		} ?>>5</option>
													<option value="6" <?php if ($_SESSION['troli'] == "6") {
																			echo "selected";
																		} ?>>6</option>
													<option value="00-01" <?php if ($_SESSION['troli'] == "00-01") {
																				echo "selected";
																			} ?>>00-01</option>
													<option value="01-02" <?php if ($_SESSION['troli'] == "01-02") {
																				echo "selected";
																			} ?>>01-02</option>
													<option value="02-03" <?php if ($_SESSION['troli'] == "02-03") {
																				echo "selected";
																			} ?>>02-03</option>
													<option value="03-04" <?php if ($_SESSION['troli'] == "03-04") {
																				echo "selected";
																			} ?>>03-04</option>
													<option value="04-05" <?php if ($_SESSION['troli'] == "04-05") {
																				echo "selected";
																			} ?>>04-05</option>
													<option value="05-06" <?php if ($_SESSION['troli'] == "05-06") {
																				echo "selected";
																			} ?>>05-06</option>
													<option value="06-07" <?php if ($_SESSION['troli'] == "06-07") {
																				echo "selected";
																			} ?>>06-07</option>
													<option value="07-08" <?php if ($_SESSION['troli'] == "07-08") {
																				echo "selected";
																			} ?>>07-08</option>
													<option value="08-09" <?php if ($_SESSION['troli'] == "08-09") {
																				echo "selected";
																			} ?>>08-09</option>
													<option value="09-10" <?php if ($_SESSION['troli'] == "09-10") {
																				echo "selected";
																			} ?>>09-10</option>
													<option value="10-11" <?php if ($_SESSION['troli'] == "10-11") {
																				echo "selected";
																			} ?>>10-11</option>
													<option value="11-12" <?php if ($_SESSION['troli'] == "11-12") {
																				echo "selected";
																			} ?>>11-12</option>
													<option value="12-13" <?php if ($_SESSION['troli'] == "12-13") {
																				echo "selected";
																			} ?>>12-13</option>
													<option value="13-14" <?php if ($_SESSION['troli'] == "13-14") {
																				echo "selected";
																			} ?>>13-14</option>
													<option value="14-15" <?php if ($_SESSION['troli'] == "14-15") {
																				echo "selected";
																			} ?>>14-15</option>
													<option value="15-16" <?php if ($_SESSION['troli'] == "15-16") {
																				echo "selected";
																			} ?>>15-16</option>
													<option value="16-17" <?php if ($_SESSION['troli'] == "16-17") {
																				echo "selected";
																			} ?>>16-17</option>
													<option value="17-18" <?php if ($_SESSION['troli'] == "17-18") {
																				echo "selected";
																			} ?>>17-18</option>
													<option value="18-19" <?php if ($_SESSION['troli'] == "18-19") {
																				echo "selected";
																			} ?>>18-19</option>
													<option value="19-20" <?php if ($_SESSION['troli'] == "19-20") {
																				echo "selected";
																			} ?>>19-20</option>
													<option value="20-21" <?php if ($_SESSION['troli'] == "20-21") {
																				echo "selected";
																			} ?>>20-21</option>
													<option value="21-22" <?php if ($_SESSION['troli'] == "21-22") {
																				echo "selected";
																			} ?>>21-22</option>
													<option value="22-23" <?php if ($_SESSION['troli'] == "22-23") {
																				echo "selected";
																			} ?>>22-23</option>
													<option value="23-24" <?php if ($_SESSION['troli'] == "23-24") {
																				echo "selected";
																			} ?>>23-24</option>
													<option value="Oven Mini" <?php if ($_SESSION['troli'] == "Oven Mini") {
																					echo "selected";
																				} ?>>Oven Mini</option>
													<option value="None" <?php if ($_SESSION['troli'] == "None") {
																				echo "selected";
																			} ?>>None</option>
												<?php } ?>
											</select>
										</div>

										<div class="form-group col-md-4">
											<label>Conveyor</label>
											<select name="conveyor" id="conveyor" class="custom-select" required>
												<option value="">PILIH CONVEYOR</option>
												<option value="1" <?php echo ($_SESSION['conveyor'] === "1") ? "selected" : ''; ?>>1</option>
												<option value="2kanan" <?php echo ($_SESSION['conveyor'] === "2kanan") ? "selected" : ''; ?>>2 Kanan</option>
												<option value="None" <?php echo ($_SESSION['conveyor'] === "None") ? "selected" : ''; ?>>None</option>
											</select>
										</div>
									</div>

									<div class="form-row">
										<div class="form-group col-md-6">
											<label>Operator Asah</label>
											<select name="operator_asah" class="custom-select" required>
												<?php
												$operator_asah_list = array(
													"ADE P", "ADI TYA", "AGUNG PRATAMA", "AGUNG RAMADHAN", "AGUNG SURYADI", "AGUNG WIJAYA", "ALFIN R", "ANDRE", "ANDRIAN", "ANGGA", "APRIZALDI", "BAGAS A", "CAHAYA", "DIAN", "DIAN PRATAMA", "DIRGA", "EDI PRAMONO", "EDI SYAHPUTRA", "EDO FARERA", "ERIS", "FAHRI", "FARIQ", "FENDI", "GAFAR RINALDI", "HANCEN", "HARIANTO Z", "IDRIS", "ILHAM", "JEFRI", "JON", "KHAIRI", "M ALWAZI", "M FAUZI", "M RIKI", "M RIZAL", "M SATRIA", "MARDIANSYAH", "PUTRA", "RAJA", "RIDWAN", "RIWAN", "RIZKI", "RUDI", "SABAT", "SAHABAT", "SANDI", "SAYUTI PAZRIL", "SHEFA", "TOMMY", "YOGA PRASWARA", "YOGI PRATAMA", "YUDHA", "YUNIFATI ZEGA", "None"
												);
												if (empty($_SESSION['op_asah'])) echo '<option value="">--Operator Asah--</option>';
												foreach ($operator_asah_list as $op_asah) {
													$selected = (!empty($_SESSION['op_asah']) && $_SESSION['op_asah'] === $op_asah) ? 'selected' : '';
													echo '<option value="' . $op_asah . '" ' . $selected . '>' . $op_asah . '</option>';
												}
												?>
											</select>
										</div>

										<div class="form-group col-md-6">
											<label>Operator Grating</label>
											<select name="operator_grating" class="custom-select" required>
												<?php
												$operator_grating_list = array(
													"ADE P", "ADI TYA", "AGUNG PRATAMA", "AGUNG RAMADHAN", "AGUNG SURYADI", "AGUNG WIJAYA", "ALFIN R", "ANDRE", "ANDRIAN", "ANGGA", "APRIZALDI", "BAGAS A", "CAHAYA", "DIAN", "DIAN PRATAMA", "DIRGA", "EDI PRAMONO", "EDI SYAHPUTRA", "EDO FARERA", "ERIS", "FAHRI", "FARIQ", "FENDI", "GAFAR RINALDI", "HANCEN", "HARIANTO Z", "IDRIS", "ILHAM", "JEFRI", "JON", "KHAIRI", "M ALWAZI", "M FAUZI", "M RIKI", "M RIZAL", "M SATRIA", "MARDIANSYAH", "PUTRA", "RAJA", "RIDWAN", "RIWAN", "RIZKI", "RUDI", "SABAT", "SAHABAT", "SANDI", "SAYUTI PAZRIL", "SHEFA", "TOMMY", "YOGA PRASWARA", "YOGI PRATAMA", "YUDHA", "YUNIFATI ZEGA", "FRANDO", "SISKY", "AZHARI", "None"
												);
												if (empty($_SESSION['op_grating'])) echo '<option value="">--Operator Grating--</option>';
												foreach ($operator_grating_list as $op_grating) {
													$selected = (!empty($_SESSION['op_grating']) && $_SESSION['op_grating'] === $op_grating) ? 'selected' : '';
													echo '<option value="' . $op_grating . '" ' . $selected . '>' . $op_grating . '</option>';
												}
												?>
											</select>
										</div>
									</div>

									<div class="row">
										<div class="col-md-3 mb-3">
											<div class="card text-center">
												<div class="card-body">
													<div>OK Barcode</div>
													<h4 class="mb-0 text-success"><?php echo sizeof($counter) - sizeof($counter_manual); ?></h4>
												</div>
											</div>
										</div>
										<div class="col-md-3 mb-3">
											<div class="card text-center">
												<div class="card-body">
													<div>kartu Sakti</div>
													<h4 class="mb-0 text-danger"><?php echo sizeof($counter_manual); ?></h4>
												</div>
											</div>
										</div>
										<div class="col-md-3 mb-3">
											<div class="card text-center">
												<div class="card-body">
													<div>Reject Tambal</div>
													<h4 class="mb-0"><?php echo sizeof($count_reject_tambal); ?></h4>
												</div>
											</div>
										</div>
										<div class="col-md-3 mb-3">
											<div class="card text-center">
												<div class="card-body">
													<div>Reject Hold</div>
													<h4 class="mb-0"><?php echo sizeof($count_reject_hold); ?></h4>
												</div>
											</div>
										</div>
									</div>

									<?php if (isset($_SESSION['batch']) && $_SESSION['batch']) : ?>
										<div class="form-group">
											<label>Pilih Batch</label>
											<select class="custom-select" name="batch" id="batch" required>
												<option value="">PILIH BATCH</option>
												<?php
												if (isset($_SESSION['id_batch']) && !empty($_SESSION['id_batch'])) {
													$model_id = intval($_SESSION['id_batch']);
													$batches = array(
														1279 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1280 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1281 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1287 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1288 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1289 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1285 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1282 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1283 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1284 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1286 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1298 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1290 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "STAMP TANGGAL"),
														1313 => array("PMP Z00C", "PMP Z01C", "PMP Z02C", "PMP Z03C", "PMP Z04C", "PMP Z05C", "PMP Z06C", "PMP Z07C", "PMP Z08C", "PMP Z09C", "PMP Z10C", "PMP Z11C", "PMP Z12C", "PMP Z13C", "PMP Z14C", "STAMP TANGGAL"),
														1314 => array("PMP Z00C", "PMP Z01C", "PMP Z02C", "PMP Z03C", "PMP Z04C", "PMP Z05C", "PMP Z06C", "PMP Z07C", "PMP Z08C", "PMP Z09C", "PMP Z10C", "PMP Z11C", "PMP Z12C", "PMP Z13C", "PMP Z14C", "PMP Z15C", "PMP Z16C", "PMP Z17C", "PMP Z18C", "PMP Z19C", "PMP Z20C", "PMP Z21C", "PMP Z22C", "STAMP TANGGAL"),
														1315 => array("PMP Z00C", "PMP Z01C", "PMP Z02C", "PMP Z03C", "PMP Z04C", "PMP Z05C", "PMP Z06C", "PMP Z07C", "PMP Z08C", "PMP Z09C", "PMP Z10C", "PMP Z11C", "PMP Z12C", "PMP Z13C", "PMP Z14C", "STAMP TANGGAL"),
														1316 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMP Z13C", "PMP Z14C", "STAMP TANGGAL"),
														1350 => array("PMG Z00C", "PMG Z01C", "PMG Z02C", "PMG Z03C", "PMG Z04C", "PMG Z05C", "PMG Z06C", "PMG Z07C", "PMG Z08C", "PMG Z09C", "PMG Z10C", "PMG Z11C", "PMG Z12C", "PMG Z13C", "PMG Z14C", "PMG Z15C", "PMG Z16C", "PMG Z17C", "PMG Z18C", "PMG Z19C", "PMG Z20C", "PMG Z21C", "PMG Z22C", "STAMP TANGGAL"),
														1352 => array("PMP Z00C", "PMP Z01C", "PMP Z02C", "PMP Z03C", "PMP Z04C", "PMP Z05C", "PMP Z06C", "PMP Z07C", "PMP Z08C", "PMP Z09C", "PMP Z10C", "PMP Z11C", "PMP Z12C", "PMP Z13C", "PMP Z14C", "STAMP TANGGAL"),
														1128 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														1312 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														1451 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														1452 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														1525 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														1526 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														1527 => array("YA001", "YA002", "YA003", "YA004", "YA005", "YA006", "YA007", "YA008", "YA009", "YA010", "YA011", "YA012", "YA013", "YA014", "YA015", "YA016", "YA017", "YA018", "YA019", "YA020", "STAMP TANGGAL"),
														968 => array("STAMP Q1", "STAMP Q2", "STAMP Q3", "STAMP Q4"),
														969 => array("STAMP Q1", "STAMP Q2", "STAMP Q3", "STAMP Q4"),
														970 => array("STAMP Q1", "STAMP Q2", "STAMP Q3", "STAMP Q4"),
														971 => array("STAMP Q1", "STAMP Q2", "STAMP Q3", "STAMP Q4"),
														972 => array("STAMP Q1", "STAMP Q2", "STAMP Q3", "STAMP Q4"),
														973 => array("STAMP Q1", "STAMP Q2", "STAMP Q3", "STAMP Q4"),
														1468 => array("YA001-1-061"),
														1478 => array("FS", "R1", "R2"),
														1479 => array("FS", "R1", "R2"),
														1480 => array("FS", "R1", "R2"),
														1481 => array("FS", "R1", "R2"),
														1482 => array("FS", "R1", "R2"),
														1483 => array("FS", "R1", "R2")

													);
													if (array_key_exists($model_id, $batches)) {
														foreach ($batches[$model_id] as $batch) {
															$selected = (isset($_SESSION['insert_batch']) && $_SESSION['insert_batch'] === $batch) ? "selected" : "";
															echo '<option value="' . $batch . '" ' . $selected . '>' . $batch . '</option>';
														}
													}
												}
												?>
											</select>
										</div>
									<?php endif; ?>

									<div class="form-row align-items-start">
										<div class="form-group col-md-6">
											<label for="kd_barcode">Scan Barcode</label>
											<input id="kd_barcode" name="barcode" type="text" class="form-control form-control-lg" placeholder="Tap Disini Sebelum Scan..." autofocus autocomplete="off">
										</div>

										<div class="form-group col-md-6">
											<label>REJECT</label>
											<div class="form-row">
												<div class="col-12 mb-2">
												<select name="reject" class="custom-select custom-select-lg">
													<option value="OK">OK</option>
													<?php
													$priority = array("SENGET", "SENGET BODY", "JARI BENGKOK");
													foreach ($priority as $p) {
														echo '<option value="' . $p . '">' . $p . '</option>';
													}
													for ($i = 0; $i < sizeof($reject); $i++) {
														$item = $reject[$i]['item_reject'];
														// Mengecek jika item bukan "FORMER KOTOR FQC" dan bukan salah satu dalam array $priority
														if ($item != "FORMER KOTOR FQC" && !in_array($item, $priority)) {
															echo '<option value="' . $item . '">' . $item . '</option>';
														}
													}
													?>
												</select>
													<input type="hidden" name="trueqrcode" value="1">
												</div>
												<div class="col-12" style="font-size: 20px;">
													<div class="form-check form-check-inline">
														<input class="form-check-input" type="checkbox" name="buang" value="1" id="chkBuang">
														<span class="badge badge-primary">
															<label class="form-check-label" for="chkBuang">Buang</label>
														</span>
													</div>
													<?php if (($_SESSION['dept'] == "FQC1") or ($_SESSION['dept'] == "FQC2")) : ?>
														<div class="form-check form-check-inline">
															<input class="form-check-input" type="checkbox" name="hold" value="1" id="chkHold">
															<span class="badge badge-primary">
																<label class="form-check-label" for="chkHold">Hold</label>
															</span>
														</div>
														<div class="form-check form-check-inline">
															<input class="form-check-input" type="checkbox" name="tambal" value="1" id="chkTambal">
															<span class="badge badge-primary">
																<label class="form-check-label" for="chkTambal">Tambal</label>
															</span>
														</div>
														<div class="form-check form-check-inline">
															<input class="form-check-input" type="checkbox" name="perlakuan" value="1" id="chkPerlakuan">
															<span class="badge badge-primary">
																<label class="form-check-label" for="chkPerlakuan">H.Perlakuan</label>
															</span>
														</div>

													<?php endif; ?>
												</div>
											</div>
										</div>
									</div>

									<!-- Reject Prioritas (pakai badge Bootstrap 4.6) -->
									<div class="form-group">
										<label class="d-block mb-2">Reject Prioritas</label>
										<div class="card" style="font-size: 23px;">
											<div class="card-body py-3">
												<div class="d-flex flex-wrap">
													<?php
													// Variasi warna badge biar hidup
													$badgeClasses = array('badge-primary', 'badge-success', 'badge-info', 'badge-warning', 'badge-danger', 'badge-secondary', 'badge-dark');
													for ($n = 0; $n < sizeof($rej_prioritas); $n++) :
														$val   = $rej_prioritas[$n]['item_reject'];
														$id    = 'rp_' . $n;
														$bcls  = $badgeClasses[$n % count($badgeClasses)];
													?>
														<div class="custom-control custom-checkbox mr-3 mb-2">
															<input type="checkbox" class="custom-control-input" id="<?php echo $id; ?>" name="reject_priority" value="<?php echo $val; ?>">
															<label class="custom-control-label" for="<?php echo $id; ?>">
																<span class="badge badge-pill <?php echo $bcls; ?>">
																	<?php echo $val; ?>
																</span>
															</label>
														</div>
													<?php endfor; ?>
												</div>
											</div>
										</div>
									</div>

									<!-- Reject Prioritas (dikelompokkan per abjad) -->
									<!-- Reject Prioritas (Accordion per huruf ditampilkan 2 kolom) -->
									<!-- <div class="form-group">
										<label class="d-block mb-3 font-weight-bold">Reject Prioritas</label>

										<?php
										// --- Grouping huruf pertama ---
										$groups = array();
										if (is_array($rej_prioritas)) {
											foreach ($rej_prioritas as $row) {
												$val = isset($row['item_reject']) ? $row['item_reject'] : '';
												$first = strtoupper(substr($val, 0, 1));
												if (!ctype_alpha($first)) {
													$first = '#';
												}
												if (!isset($groups[$first])) {
													$groups[$first] = array();
												}
												$groups[$first][] = $val;
											}
										}
										ksort($groups);
										$badgeClasses = array('badge-primary', 'badge-success', 'badge-info', 'badge-warning', 'badge-danger', 'badge-secondary', 'badge-dark');

										// pisahkan menjadi dua kolom besar
										$letters = array_keys($groups);
										$half = ceil(count($letters) / 2);
										$chunks = array_chunk($letters, $half);
										?>

										<div class="row">
											<?php
											$col = 0;
											foreach ($chunks as $chunk) :
											?>
												<div class="col-md-6 col-sm-12">
													<div id="accordionReject<?php echo $col; ?>">
														<?php foreach ($chunk as $letter) : ?>
															<?php $items = $groups[$letter]; ?>
															<div class="card mb-2 border-0 shadow-sm">
																<div class="card-header py-2" id="heading<?php echo $letter; ?>">
																	<h6 class="mb-0">
																		<button type="button" class="btn btn-link text-dark font-weight-bold" data-toggle="collapse" data-target="#collapse<?php echo $letter; ?>" aria-expanded="false" aria-controls="collapse<?php echo $letter; ?>">
																			<?php echo $letter; ?>
																		</button>
																	</h6>
																</div>

																<div id="collapse<?php echo $letter; ?>" class="collapse" aria-labelledby="heading<?php echo $letter; ?>" data-parent="#accordionReject<?php echo $col; ?>">
																	<div class="card-body py-3">
																		<div class="d-flex flex-wrap">
																			<?php
																			$i = 0;
																			foreach ($items as $val) :
																				$bcls = $badgeClasses[$i % count($badgeClasses)];
																				$id   = 'rp_' . $letter . '_' . $i;
																			?>
																				<div class="custom-control custom-checkbox mr-3 mb-2">
																					<input type="checkbox" class="custom-control-input" id="<?php echo $id; ?>" name="reject_priority" value="<?php echo $val; ?>">
																					<label class="custom-control-label" for="<?php echo $id; ?>">
																						<span class="badge badge-pill <?php echo $bcls; ?> p-2 px-3" style="font-size:14px;">
																							<?php echo strtoupper($val); ?>
																						</span>
																					</label>
																				</div>
																			<?php $i++;
																			endforeach; ?>
																		</div>
																	</div>
																</div>
															</div>
														<?php endforeach; ?>
													</div>
												</div>
											<?php
												$col++;
											endforeach;
											?>
										</div>
									</div> -->





									<!-- (Tidak ada submit button di file asli; dibiarkan apa adanya) -->
								</form>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>

		</div>

		<!-- JS: jQuery + Popper + Bootstrap 4.6 (no internal JS) -->
		<script src="barcode/js/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
		<script src="barcode/js/popper.min.js" crossorigin="anonymous"></script>
		<script src="barcode/js/bootstrap.min.js" crossorigin="anonymous"></script>
	</body>

	</html>
<?php
} else {
	header("location:index.php");
}
?>
