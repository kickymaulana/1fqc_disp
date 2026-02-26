<?php 
ini_set('session.cookie_lifetime', 0);
session_start();

if(session_is_registered('user')){
include"_function.php";
if($_POST['trueqrcode'] == 1)
{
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

    <!--<link href="vendors/font/font.css?family=Playfair+Display:400,700,900|Raleway" rel="stylesheet">-->

    <link rel="stylesheet" href="barcode/css/bootstrap.css">
    <!--<link rel="stylesheet" href="barcode/css/animate.css">-->
    <link rel="stylesheet" href="barcode/css/owl.carousel.min.css">

    <link rel="stylesheet" href="barcode/fonts/ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="barcode/fonts/fontawesome/css/font-awesome.min.css">

    <!-- Theme Style -->
    <link rel="stylesheet" href="barcode/css/style.css">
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
		if(($_SESSION['dept'] == 'FQC1') OR ($_SESSION['dept'] == 'FQC2'))
		{
			$reject = query_ketentuan();
		}
		else
		{
			$reject = query_reject($_SESSION['dept']);
			$rej_prioritas = query_reject_priority($_SESSION['dept']);	
		}
	?>
    <!-- END header -->
    <section class="site-hero overlay" data-stellar-background-ratio="0.4" style="background-image: url(barcode/images/big_image_.jpg);">
      <div class="container">
        <div class="row align-items-center justify-content-center"><!--site-hero-inner-->
          <div class="col-md-8 text-center">

            <div class="mb-5 element-animate">
              <h1><?php echo $_SESSION['user']." - ".$_SESSION['dept']; ?></h1>
            </div>
<!--
            <form class="form-inline element-animate" method="POST" id="search-form" action="input_proses.php" name="qrcode_true">
              <label for="s" class="sr-only">Barcode-Hand Former</label>
			  <table width="100%"><tr><td>
              <input type="text" name="barcode" id="kd_barcode" class="search-input"></td></tr>
			  <tr><td><select name="reject" class="search-input">
			  <option value="OK">OK</option>
			  <?php for($i=0;$i<sizeof($reject);$i++): ?>
				<option value="<?php echo $reject[$i]['item_reject']; ?>"><?php echo $reject[$i]['item_reject']; ?></option>
			  <?php endfor; ?>
			  </select></td></tr>
			  <input type="hidden" name="trueqrcode" value=1>
              <tr><td>
			  <p class="btn btn-primary"><input class="btn btn-primary" type="checkbox" name="buang" value="1">&nbsp;&nbsp;Buang</p>
			  <a href="logout.php" >Logout</a></td></tr></table>
            </form>
-->			
			 <form method="POST" id="search-form" action="input_proses.php" name="qrcode_true">
              <label for="s" class="sr-only">Barcode-Hand Former</label>
			  <table width="100%"><tr><td>
              <input type="text" name="barcode" id="kd_barcode" class="search-input" autofocus /></td></tr>
			  <tr><td><select name="reject" class="search-input">
			  <option value="OK">OK</option>
			  <?php for($i=0;$i<sizeof($reject);$i++): ?>
				<option value="<?php echo $reject[$i]['item_reject']; ?>"><?php echo $reject[$i]['item_reject']; ?></option>
			  <?php endfor; ?>
			  </select></td></tr>
			  <input type="hidden" name="trueqrcode" value=1>
              <tr><td>
			  <label class="container">
			  <p class="btn btn-primary">
				<input class="btn btn-primary" type="checkbox" name="buang" value="1">&nbsp;&nbsp;Buang&nbsp;&nbsp;&nbsp;&nbsp;
			<?php if(($_SESSION['dept'] == "FQC1") OR ($_SESSION['dept'] == "FQC2")): ?>	
				<input class="btn btn-default" type="checkbox" name="hold" value="1">&nbsp;&nbsp;Hold
			<?php endif; ?>	
			  </p><a href="logout.php" >Logout</a> 
			  </label> 			 
			  </td></tr></table>	
				</p> 
			</div>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- END section -->
      
    <!-- loader -->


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
<?php
}
else
{
	header("location:index.php");
}
?>