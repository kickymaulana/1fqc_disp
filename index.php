<?php
session_name("fqc1_session");
session_start();
include "_function.php"; 

$pabrik = array('DALU 1', 'DALU 2');

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>MDI Tbk - Login FQC1</title>

	<!-- Bootstrap -->
	<link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Font Awesome -->
	<link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<!-- NProgress -->
	<link href="vendors/nprogress/nprogress.css" rel="stylesheet">
	<!-- Animate.css -->
	<link href="vendors/animate.css/animate.min.css" rel="stylesheet">

	<!-- Custom Theme Style -->
	<link href="build/css/custom.min.css" rel="stylesheet">

</head>
<?php $dept = query_dept(); ?>
<?php $q_perlakuan_spray_kasar = query_perlakuan('spray_kasar'); ?>
<?php $q_perlakuan_texture = query_perlakuan('texture'); ?>
<?php $q_po_texture = query_po('texture'); ?>
<?php $q_po_spray_kasar = query_po('spray_kasar'); ?>
<?php $customer = query_customer_fqc(); ?>
<?php $model = query_model_fqc(); ?>

<body class="login">
	<div>
		<a class="hiddenanchor" id="signup"></a>
		<a class="hiddenanchor" id="signin"></a>

		<div class="login_wrapper">
			<div class="animate form login_form">
				<section class="login_content">
					<form name="login" method="POST" action="login_proses.php">
					<?php
							$err = isset($_GET['err']) ? (int)$_GET['err'] : 0;

							if ($err === 1) {
								echo '<div class="alert alert-danger" style="text-align:left;">
										<b>Login gagal!</b><br>
										Username / Password / Dept salah.
									</div>';
							} elseif ($err === 2) {
								echo '<div class="alert alert-warning" style="text-align:left;">
										<b>Akun tidak aktif!</b><br>
										Hubungi IT untuk aktivasi akun.
									</div>';
							}
						?>
						<h1>Login Form FQC1</h1>
						<div>
							<input type="text" name="login[username]" class="form-control" placeholder="Username" required="" />
						</div>
						<div>
							<input type="password" name="login[password]" class="form-control" placeholder="Password" required="" />
						</div>
						<div>
							<input type="date" class="form-control" name="login[tgl]" placeholder="Tanggal">
						</div><br>
						<div>
							<select class="form-control" name="login[dept]" onChange="show()" id="dept">
								<?php $fqc1 = 'FQC1'; ?>
								<?php for ($i = 0; $i < sizeof($dept); $i++) : ?>
									<?php if ($fqc1 === $dept[$i]['dept']) : ?>
										<option value="<?php echo $dept[$i]['dept']; ?>"><?php echo $dept[$i]['dept']; ?></option>
									<?php endif; ?>
								<?php endfor; ?>
							</select>
						</div>
						<br />

						<div>
							<select class="form-control" name="login[pabrik]" required>
								<?php $selected = 'DALU 1'; ?>
								<option value="">PILIH PABRIK</option>
								<?php foreach ($pabrik as $row) : ?>
								<?php if ($selected === $row) : ?>
									<option value="<?php echo $row ?>" selected><?php echo $row; ?></option>
								<?php endif; ?>
									<?php endforeach; ?>
							</select>
						</div>





						<div id="dept_fqc">
							<select name="detail[customer]" class="form-control" id="customer" style="display:none">
								<option value="0">..Pilih Customer..</option>
								<?php for ($d = 0; $d < sizeof($customer); $d++) : ?>
									<option value="<?php echo $customer[$d]['customer']; ?>"><?php echo $customer[$d]['customer']; ?></option>
								<?php endfor; ?>
							</select><br />
							<select name="detail[model]" class="form-control" id="model" style="display:none">
								<option value="0">..Pilih Model..</option>
								<?php for ($f = 0; $f < sizeof($model); $f++) : ?>
									<option value="<?php echo $model[$f]['model']; ?>"><?php echo $model[$f]['model']; ?></option>
								<?php endfor; ?>
							</select><br />
							<input type="text" name="detail[kd_bakar]" class="form-control" id="kd_bakar" style="display:none;" placeholder="Kode Bakar">
							<input type="text" name="detail[kd_sample]" class="form-control" id="kd_sample" style="display:none;" placeholder="Kode Sample">
						</div>
						<div id="dept_oven">
							<input type="text" name="detail[kode_oven]" class="form-control" id="kode_oven" style="display:none;" placeholder="Kode Oven ex:01-02/1 2 3">
							<input type="text" name="detail[jenis_oven]" class="form-control" id="jenis_oven" style="display:none;" placeholder="Jenis Oven ex:Panjang/Pendek">
							<input type="text" name="detail[kode_bakar]" class="form-control" id="kode_bakar" style="display:none;" placeholder="Kode Bakar ex:660/427">
							<input type="text" name="detail[line_oven]" class="form-control" id="line_oven" style="display:none;" placeholder="Line Oven ex:Kanan/Kiri/7A/7B">
						</div>
						<div id="dept_washing">
							<input type="text" name="detail[line_washing]" class="form-control" id="line_washing" style="display:none" placeholder="Line Washing">
						</div>
						<div id="dept_spray_kasar">
							<select name="detail[perlakuan_spray_kasar]" class="form-control" id="perlakuan_spray_kasar" style="display:none">
								<option value="0">..Pilih Perlakuan Spray Kasar..</option>
								<?php for ($j = 0; $j < sizeof($q_perlakuan_spray_kasar); $j++) : ?>
									<option value="<?php echo $q_perlakuan_spray_kasar[$j]['jenis_perlakuan']; ?>"><?php echo $q_perlakuan_spray_kasar[$j]['jenis_perlakuan']; ?></option>
								<?php endfor; ?>
							</select>
						</div>
						<div id="dept_texture">
							<select name="detail[perlakuan_texture]" class="form-control" id="perlakuan_texture" style="display:none">
								<option value="0">..Pilih Perlakuan Texture..</option>
								<?php for ($k = 0; $k < sizeof($q_perlakuan_texture); $k++) : ?>
									<option value="<?php echo $q_perlakuan_texture[$k]['jenis_perlakuan']; ?>"><?php echo $q_perlakuan_texture[$k]['jenis_perlakuan']; ?></option>
								<?php endfor; ?>
							</select>
						</div><br />
						<div id="po_dept_texture">
							<select name="detail[po_texture]" class="form-control" id="po_texture" style="display:none">
								<option value="0">..Pilih PO Texture..</option>
								<?php for ($l = 0; $l < sizeof($q_po_texture); $l++) : ?>
									<option value="<?php echo $q_po_texture[$l]['no_po']; ?>"><?php echo $q_po_texture[$l]['no_po']; ?></option>
								<?php endfor; ?>
							</select>
						</div>
						<div id="po_dept_spray_kasar">
							<select name="detail[po_spray_kasar]" class="form-control" id="po_spray_kasar" style="display:none">
								<option value="0">..Pilih PO Spray Kasar..</option>
								<?php for ($m = 0; $m < sizeof($q_po_spray_kasar); $m++) : ?>
									<option value="<?php echo $q_po_spray_kasar[$m]['no_po']; ?>"><?php echo $q_po_spray_kasar[$m]['no_po']; ?></option>
								<?php endfor; ?>
							</select>
						</div>
						<div class="clearfix"></div>
						<br />
						<div>
							<input type="submit" class="btn btn-default submit" value="Log In">
						</div>

						<div class="clearfix"></div>

						<div class="separator">
							<p class="change_link">Halaman
								<a href="#signup" class="to_register"> Ganti Password </a>
							</p>

							<div class="clearfix"></div>
							<br />

							<div>
								<h1><i class="fa fa-paw"></i> MDI Tbk - Production</h1>
								<p>©2019 All Rights Reserved.</p>
							</div>
						</div>
					</form>
				</section>
			</div>

			<div id="register" class="animate form registration_form">
				<section class="login_content">
					<form method="POST" action="ubah_pass.php" name="ubah_pass">
						<h1>Ubah Password</h1>
						<small>Hubungi Admin Untuk Serial ID</small>
						<div>
							<input type="text" name="ganti[id]" class="form-control" placeholder="Serial ID" required="" />
						</div>
						<div>
							<input type="text" name="ganti[username]" class="form-control" placeholder="Username" required="" />
						</div>
						<div>
							<input type="password" name="ganti[password_lama]" class="form-control" placeholder="Password Lama" required="" />
						</div>
						<div>
							<input type="password" name="ganti[password_baru]" class="form-control" placeholder="Password Baru" required="" />
						</div>
						<div>
							<select class="form-control" name="ganti[dept]" id="dept">
								<?php for ($i = 0; $i < sizeof($dept); $i++) : ?>
									<option value="<?php echo $dept[$i]['dept']; ?>"><?php echo $dept[$i]['dept']; ?></option>
								<?php endfor; ?>
							</select>
						</div>
						<br />
						<div>
							<input type="submit" class="btn btn-default submit" value="Ganti">
						</div>

						<div class="clearfix"></div>

						<div class="separator">
							<p class="change_link">Halaman
								<a href="#signin" class="to_register"> Log in </a>
							</p>

							<div class="clearfix"></div>
							<br />

							<div>
								<h1><i class="fa fa-paw"></i> MDI Tbk - Production</h1>
								<p>©2019 All Rights Reserved.</p>
							</div>
						</div>
					</form>
				</section>
			</div>

		</div>




	</div>
</body>

</html>
<script type="text/javascript">
	function show() {
		var option = document.getElementById("dept").value;
		if (option == "OVEN") {
			document.getElementById("kode_oven").style.display = "block";
			document.getElementById("jenis_oven").style.display = "block";
			document.getElementById("kode_bakar").style.display = "block";
			document.getElementById("line_oven").style.display = "block";
			document.getElementById("perlakuan_spray_kasar").style.display = "none";
			document.getElementById("perlakuan_texture").style.display = "none";
			document.getElementById("po_texture").style.display = "none";
			document.getElementById("po_spray_kasar").style.display = "none";
		} else if (option == "WASHING") {
			document.getElementById("line_washing").style.display = "block";
			document.getElementById("kode_oven").style.display = "none";
			document.getElementById("jenis_oven").style.display = "none";
			document.getElementById("kode_bakar").style.display = "none";
			document.getElementById("line_oven").style.display = "none";
			document.getElementById("perlakuan_spray_kasar").style.display = "none";
			document.getElementById("perlakuan_texture").style.display = "none";
			document.getElementById("po_texture").style.display = "none";
			document.getElementById("po_spray_kasar").style.display = "none";
		} else if (option == "SPRAY_KASAR") {
			document.getElementById("line_washing").style.display = "none";
			document.getElementById("kode_oven").style.display = "none";
			document.getElementById("jenis_oven").style.display = "none";
			document.getElementById("kode_bakar").style.display = "none";
			document.getElementById("line_oven").style.display = "none";
			document.getElementById("perlakuan_spray_kasar").style.display = "block";
			document.getElementById("perlakuan_texture").style.display = "none";
			document.getElementById("po_texture").style.display = "none";
			document.getElementById("po_spray_kasar").style.display = "block";
		} else if (option == "TEXTURE") {
			document.getElementById("line_washing").style.display = "none";
			document.getElementById("kode_oven").style.display = "none";
			document.getElementById("jenis_oven").style.display = "none";
			document.getElementById("kode_bakar").style.display = "none";
			document.getElementById("line_oven").style.display = "none";
			document.getElementById("perlakuan_spray_kasar").style.display = "none";
			document.getElementById("perlakuan_texture").style.display = "block";
			document.getElementById("po_texture").style.display = "block";
			document.getElementById("po_spray_kasar").style.display = "none";
		} else if (option == "FQC1") {
			document.getElementById("line_washing").style.display = "none";
			document.getElementById("kode_oven").style.display = "none";
			document.getElementById("jenis_oven").style.display = "none";
			document.getElementById("kode_bakar").style.display = "none";
			document.getElementById("line_oven").style.display = "none";
			document.getElementById("perlakuan_spray_kasar").style.display = "none";
			document.getElementById("perlakuan_texture").style.display = "none";
			document.getElementById("po_texture").style.display = "none";
			document.getElementById("po_spray_kasar").style.display = "none";
			document.getElementById("customer").style.display = "block";
			document.getElementById("model").style.display = "block";
			document.getElementById("kd_bakar").style.display = "block";
			document.getElementById("kd_sample").style.display = "block";
		} else if (option == "FQC2") {
			document.getElementById("line_washing").style.display = "none";
			document.getElementById("kode_oven").style.display = "none";
			document.getElementById("jenis_oven").style.display = "none";
			document.getElementById("kode_bakar").style.display = "none";
			document.getElementById("line_oven").style.display = "none";
			document.getElementById("perlakuan_spray_kasar").style.display = "none";
			document.getElementById("perlakuan_texture").style.display = "none";
			document.getElementById("po_texture").style.display = "none";
			document.getElementById("po_spray_kasar").style.display = "none";
			document.getElementById("customer").style.display = "block";
			document.getElementById("model").style.display = "block";
			document.getElementById("kd_bakar").style.display = "block";
			document.getElementById("kd_sample").style.display = "block";
		} else {
			document.getElementById("kode_oven").style.display = "none";
			document.getElementById("jenis_oven").style.display = "none";
			document.getElementById("kode_bakar").style.display = "none";
			document.getElementById("line_oven").style.display = "none";
			document.getElementById("line_washing").style.display = "none";
			document.getElementById("perlakuan_spray_kasar").style.display = "none";
			document.getElementById("perlakuan_texture").style.display = "none";
			document.getElementById("po_texture").style.display = "none";
			document.getElementById("po_spray_kasar").style.display = "none";
		}
	}
</script>