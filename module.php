<?php 
ini_set('session.cookie_lifetime', 0);
session_start();

if(session_is_registered('user')){

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>.::Barcode - Admin::.</title>

    <!-- Bootstrap -->
    <link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="vendors/nprogress/nprogress.css" rel="stylesheet">
	<!-- bootstrap-datetimepicker -->
    <link href="vendors/bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="vendors/iCheck/skins/flat/green.css" rel="stylesheet">
    <!-- bootstrap-progressbar -->
    <link href="vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
	<!-- Datatables -->
	<link href="vendors/datatables.net/jquery.dataTables.min.css" rel="stylesheet">
	<link href="vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">
	<!-- Choosen -->
	<link href='vendors/choosen/chosen.css' rel='stylesheet'>
	<!-- Switchery -->
    <link href="vendors/switchery/dist/switchery.min.css" rel="stylesheet">
	 <!-- bootstrap-daterangepicker -->
    <link href="vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="build/css/custom.min.css" rel="stylesheet">
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="http://www.markdynamicsindo.com" class="site_title"><span>QR Code Informations</span></a>
            </div>

            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3>General</h3>
                <ul class="nav side-menu">
                  <li><a><i class="fa fa-home"></i> Home</a>
                  </li>
                  <li><a><i class="fa fa-edit"></i> Hist. QR Code<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="module.php?act=list_cek">Hist. QR Code</a></li>
                      <li><a href="module.php?act=list_filling">Filling</a></li>
                      <li><a href="module.php?act=list_washing">Washing</a></li>
                    </ul>
                  </li>                  
				  <li><a><i class="fa fa-edit"></i> PPIC<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="module.php?act=fr_po">Buat PO</a></li>
                      <li><a href="module.php?act=list_po">Daftar PO</a></li>
                    </ul>
                  </li>
				  <li><a><i class="fa fa-edit"></i> Filling<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_filling">Daily Filling</a></li>
                      <li><a href="#">Inproses Filling</a></li>
                      <li><a href="#">Buang Filling</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> Washing<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_washing">Daily Washing</a></li>
                      <li><a href="module.php?act=fr_inproses_washing">Inproses Washing</a></li>
                      <li><a href="module.php?act=fr_buang_washing">Buang Washing</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i>Validasi Washing<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_validasi_washing">Daily Validasi Washing</a></li>
                      <li><a href="module.php?act=fr_validasi_buang_washing">Buang Washing</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> Cuci Celup<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_cuci_celup">Daily Cuci Celup</a></li>
                      <li><a href="module.php?act=fr_inproses_cuci_celup">Inproses Cuci Celup</a></li>
                      <li><a href="module.php?act=fr_buang_cuci_celup">Buang Cuci Celup</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> Texture<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_texture">Daily Texture</a></li>
                      <li><a href="module.php?act=fr_inproses_texture">Inproses Texture</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> Spray Halus<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_spray_halus">Daily Spray Halus</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> Spray Kasar<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_spray_kasar">Daily Spray Kasar</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> QS<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_qs">Daily QS</a></li>
                      <li><a href="module.php?act=fr_inproses_qs">Inproses QS</a></li>
                      <li><a href="module.php?act=fr_buang_qs">Buang QS</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> Oven<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_oven">Daily Oven</a></li>
                      <li><a href="module.php?act=fr_inproses_oven">Inproses Oven</a></li>
                      <li><a href="module.php?act=fr_buang_oven">Buang Oven</a></li>
					</ul>
				  </li>				  
				  <li><a><i class="fa fa-edit"></i> FQC<span class="fa fa-chevron-down"></span></a>
					<ul class="nav child_menu">
                      <li><a href="module.php?act=fr_fqc">Daily FQC</a></li>
                      <li><a href="module.php?act=fr_inproses_fqc">Inproses FQC</a></li>
                      <li><a href="module.php?act=fr_buang_fqc">Buang FQC</a></li>
                      <li><a href="module.php?act=fr_hold_fqc">HOLD FQC</a></li>
					</ul>
				  </li>				  
                </ul>
              </div>

            </div>
            <!-- /sidebar menu -->

            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Logout" href="logout.php">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a>
            </div>
            <!-- /menu footer buttons -->
          </div>
        </div>

        <!-- top navigation -->
        <div class="top_nav">
          <div class="nav_menu">
            <nav>
              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>

              <ul class="nav navbar-nav navbar-right">
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <img src="images/user.png" alt=""><?php echo $_SESSION['type']; ?>
                    <span class=" fa fa-angle-down"></span>
                  </a>
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                    <li><a href="javascript:;"> Profile</a></li>
                    <li>
                      <a href="javascript:;">
                        <span class="badge bg-red pull-right">50%</span>
                        <span>Settings</span>
                      </a>
                    </li>
                    <li><a href="javascript:;">Help</a></li>
                    <li><a href="logout.php"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                  </ul>
                </li>                
              </ul>
            </nav>
          </div>
        </div>
        <!-- /top navigation -->

        <!-- page content -->
        <?php include "main2.php"; ?>
        <!-- /page content -->

        <!-- footer content -->
        <footer>
          <div class="pull-right">
            Barcode - Development by <a href="http://www.markdynamicsindo.com">IT</a>
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->
      </div>
    </div>

   <!-- jQuery -->
    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="vendors/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="vendors/Chart.js/dist/Chart.min.js"></script>
    <!-- gauge.js -->
    <script src="vendors/gauge.js/dist/gauge.min.js"></script>
    <!-- bootstrap-progressbar -->
    <script src="vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <!-- iCheck -->
    <script src="vendors/iCheck/icheck.min.js"></script>
    <!-- Skycons -->
    <script src="vendors/skycons/skycons.js"></script>
    <!-- Flot -->
    <script src="vendors/Flot/jquery.flot.js"></script>
    <script src="vendors/Flot/jquery.flot.pie.js"></script>
    <script src="vendors/Flot/jquery.flot.time.js"></script>
    <script src="vendors/Flot/jquery.flot.stack.js"></script>
    <script src="vendors/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="vendors/flot.orderbars/js/jquery.flot.orderBars.js"></script>
    <script src="vendors/flot-spline/js/jquery.flot.spline.min.js"></script>
    <script src="vendors/flot.curvedlines/curvedLines.js"></script>
    <!-- DateJS -->
    <script src="vendors/DateJS/build/date.js"></script>
    <!-- JQVMap -->
    <script src="vendors/jqvmap/dist/jquery.vmap.js"></script>
    <script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="vendors/moment/min/moment.min.js"></script>
    <script src="vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
	<!-- Datatables -->
	<script src="vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="vendors/jszip/dist/jszip.min.js"></script>
    <script src="vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="vendors/pdfmake/build/vfs_fonts.js"></script>
	<!-- Choosen -->
	<script src="vendors/choosen/chosen.jquery.js"></script>
	<script src="vendors/choosen/init.js"></script>
	<!-- Validator -->
    <script src="vendors/validator/validator.js"></script>	
	<!-- Date Time Picker -->
	<script src="vendors/moment/min/moment.min.js"></script>
    <script src="vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
	<!-- Switchery -->
    <script src="vendors/switchery/dist/switchery.min.js"></script>
    <!-- Custom Theme Scripts -->
    <script src="build/js/custom.min.js"></script>
	
	<script type="text/javascript">
	$('#myDatepicker2').datetimepicker({
        format: 'YYYY-MM-DD',
		ignoreReadonly: true,
        allowInputToggle: true
    });	
    
    $('#myDatepicker3').datetimepicker({
        format: 'YYYY-MM-DD',
		ignoreReadonly: true,
        allowInputToggle: true
    });
    
    $('#myDatepicker4').datetimepicker({
        ignoreReadonly: true,
        allowInputToggle: true
    });    

    $('#datetimepicker6').datetimepicker();
    
    $('#datetimepicker7').datetimepicker({
        useCurrent: false
    });
    
    $("#datetimepicker6").on("dp.change", function(e) {
        $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
    });
    
    $("#datetimepicker7").on("dp.change", function(e) {
        $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
    });
</script>
  </body>
</html>
<?php 
}
else
{
	header("location:index.php");
}
?>