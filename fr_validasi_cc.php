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
    <!--<link rel="stylesheet" href="barcode/css/animate.css">-->
    <!--<link rel="stylesheet" href="barcode/css/owl.carousel.min.css">-->

    <!--<link rel="stylesheet" href="barcode/fonts/ionicons/css/ionicons.min.css">-->
    <!--<link rel="stylesheet" href="barcode/fonts/fontawesome/css/font-awesome.min.css">-->

    <!-- Theme Style -->
    <!--<link rel="stylesheet" href="barcode/css/style.css">-->
    <link rel="stylesheet" href="barcode/css/main.css">
<style type="text/css">
input[type=checkbox] { 
  transform: scale(2) !important;
  }
div.lp-pom-root .lp-pom-form-field .option  {   
   margin-bottom: 20px !important; 
  }
.item_reject{
	color: #000;
	font-size: 30px;
}  
</style>
	</head>
  <body>

<?php
	$no_qrcode = $_POST['v_barcode'];
	if(!(empty($no_qrcode)))//$_POST['reject']
	{
		
/** Terms FQC **/		
		if($_SESSION['dept'] == "VCUCI_CELUP")
		{
			$qr_qrcode = query_qrcode_vcuci_celup($no_qrcode);
			$reject = query_reject('cuci_celup');
			if(!empty($qr_qrcode[0]['id_qrcode']))
			{
			include "validasi/v_cuci_celup.php";
			}
			else{
				echo"<section class='site-hero overlay' data-stellar-background-ratio='0.4'>";
				echo"<div class='container'>";
				echo"<div class='row align-items-center site-hero-inner justify-content-center'>";
				echo"<div class='col-md-8 text-center'>";
				echo"<div class='mb-5 element-animate'>";
				echo"<h1>Maaf, Bahan Belum Melalui CUCI CELUP</h1>";
				echo"</div></div></div></div></section>";  
				echo "<meta http-equiv='refresh' content='1;URL=main.php?#barcode' />";	
			}
		}
		
	}
	elseif(empty($no_qrcode))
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