<?php
ini_set('session.cookie_lifetime', 0); 
session_start();

include"_function.php";

if(session_is_registered('user')){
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
    <link rel="stylesheet" href="barcode/css/owl.carousel.min.css">
    <link rel="stylesheet" href="barcode/fonts/ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="barcode/fonts/fontawesome/css/font-awesome.min.css">
    <!-- Theme Style -->
    <link rel="stylesheet" href="barcode/css/style.css">
  </head>
  <body>

<?php

	if(!(empty($_POST['barcode'])))//$_POST['reject']
	{
		$no_qrcode = $_POST['barcode'];
/** Terms FQC **/		
		if($_SESSION['dept'] == "VCUCI_CELUP")
		{
			$item_reject = $_POST['reject'];
			$query_ketentuan = query_ketentuan_all($_POST['reject'],'cuci_celup');
			if($_POST['reject'] == 'OK')
			{
				$input_qrcode = insert_qrcode_vcuci_celup($no_qrcode,$_SESSION['user'],$_SESSION['dept']);/** Insert Master Data **/
			}
			else
			{
				for($i=0;$i<sizeof($query_ketentuan);$i++)
				{
					if($query_ketentuan[$i]['dep_toleransi'] == 'filling')
					{
						$query_id_opt = query_id_opt_filling($no_qrcode);
						$query_id_opt[0]['nama_opt'] = $query_id_opt[0]['penimbang'];
					}
					else
					{
						$query_id_opt = query_id_opt($no_qrcode, $query_ketentuan[$i]['dep_toleransi']);
					}
				}
				$input_qrcode = insert_qrcode_vcuci_celup($no_qrcode,$_SESSION['user'],$_SESSION['dept']);/** Insert Master Data **/
				$input_qrcode_buang = insert_qrcode_vcuci_celup_buang($no_qrcode, $item_reject, $query_ketentuan[0]['dep_buang'], $query_id_opt[0]['nama_opt'], $_SESSION['user']);
			}
		}
	?>	
		<section class="site-hero overlay" data-stellar-background-ratio="0.4">
		  <div class="container">
			<div class="row align-items-center site-hero-inner justify-content-center">
			  <div class="col-md-8 text-center">
				<div class="mb-5 element-animate">
				  <h1>No.QR : <?php echo $no_qrcode; ?></h1>
				  <h1>Opt : <?php echo $_SESSION['user']; ?></h1>
				  <h1>Dept : <?php echo $_SESSION['dept']; ?></h1>
				  <h1>Reject : <?php echo $_POST['reject']; ?></h1>
				</div>		
			  </div>
			</div>
		  </div>
		</section>
		<!-- END section -->
		  
		<!-- loader -->

	<?php
		echo "<meta http-equiv='refresh' content='1;URL=main.php' />";
		
	}
	elseif(empty($_POST['reject']))
	{
		echo $_POST['reject'];
		echo"<section class='site-hero overlay' data-stellar-background-ratio='0.4'>";
		echo"<div class='container'>";
		echo"<div class='row align-items-center site-hero-inner justify-content-center'>";
		echo"<div class='col-md-8 text-center'>";
		echo"<div class='mb-5 element-animate'>";
		echo"<h1>Maaf, Item Reject Masih Belum Dipilih</h1>";
		echo"</div></div></div></div></section>";  
		echo "<meta http-equiv='refresh' content='1;URL=main.php?#barcode' />";	  
	}
	elseif(empty($_POST['barcode']))
	{
		echo $_POST['reject'];
		echo"<section class='site-hero overlay' data-stellar-background-ratio='0.4'>";
		echo"<div class='container'>";
		echo"<div class='row align-items-center site-hero-inner justify-content-center'>";
		echo"<div class='col-md-8 text-center'>";
		echo"<div class='mb-5 element-animate'>";
		echo"<h1>Maaf, QRCODE  Tidak Boleh Kosong</h1>";
		echo"</div></div></div></div></section>";  
		echo "<meta http-equiv='refresh' content='1;URL=main.php?#barcode' />";	  
	}
	else
	{
		header("location:main.php");
	}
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