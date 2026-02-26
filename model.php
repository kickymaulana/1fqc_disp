<?php
session_name("fqc1_session");
ini_set('session.cookie_lifetime', 0); 
session_start();

if(isset($_SESSION['user'])){
include"_function.php";
if($_POST['trueqrcode'] == 1)
{
	$no_qrcode = $_POST['barcode'];
	echo $no_qrcode;
}
$model = query_model();
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Barcode</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--<link href="vendors/font/font.css?family=Playfair+Display:400,700,900|Raleway" rel="stylesheet">-->

    <link rel="stylesheet" href="barcode/css/bootstrap.css">
    <link rel="stylesheet" href="chosen/chosen.css">
    <!--<link rel="stylesheet" href="barcode/css/owl.carousel.min.css">-->

    <!--<link rel="stylesheet" href="barcode/fonts/ionicons/css/ionicons.min.css">-->
    <!--<link rel="stylesheet" href="barcode/fonts/fontawesome/css/font-awesome.min.css">-->

    <!-- Theme Style -->
    <!--<link rel="stylesheet" href="barcode/css/style.css">-->
    <link rel="stylesheet" href="barcode/css/main.css">
<script>
$('document').ready(function(){
	$("#chosen-example").chosen();
})
</script>
<script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else {
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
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
    <!-- END header -->
<!-- FORM VALIDASI -->	
	
	<div class="s01">
      <form action="main.php" name="qrcode_true" method="POST" id="fqc">
        <fieldset>
          <legend><?php echo $_SESSION['user']." - ".$_SESSION['dept']; ?>&nbsp; <p class="btn btn-primary"><?php echo $_SESSION['model_fqc']; ?></p>&nbsp;<p class="btn btn-primary"> <?php echo $_SESSION['min']." gr - ".$_SESSION['max']." gr"; ?></p>
		  </legend>  		  
        </fieldset>
        <div class="inner-form">
          <div class="input-field first-wrap">
            <select id="chosen-example" class="chosen-example" name="model3" type="text" onchange="showUser(this.value)">
			<?php for($i=0;$i<sizeof($model);$i++): ?>
			<option value="<?php echo $model[$i]['customer']; ?>"><?php echo $model[$i]['customer']; ?></option>
			<?php endfor; ?>
			</select>
          </div> 
		<div id="txtHint" class="input-field first-wrap">
			<b>Pilih Customer Untuk Memilih Model</b>
		</div><br>		  
		  <div class="input-field third-wrap">
			<a href="logout.php"><p class="btn btn-primary">Logout</p></a>
			<a href="main.php"><p class="btn btn-primary">Kembali</p></a>
			<input type="submit" value="Ubah Model">
          </div>		  
        </div>	
		
      </form>
    </div>

<!-- END FORM EX VALIDASI -->	
    <script src="barcode/js/jquery-3.2.1.min.js"></script>
    <script src="barcode/js/jquery-migrate-3.0.0.js"></script>
    <script src="barcode/js/popper.min.js"></script>
    <script src="barcode/js/bootstrap.min.js"></script>
    <script src="chosen/jquery.min.js"></script>
    <script src="chosen/chosen.jquery.js"></script>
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
