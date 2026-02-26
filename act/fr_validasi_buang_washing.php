<script type="text/javascript">
$(document).ready(function(){
	$("#single_cal3").datepicker({
		format:'yyyy-mm-dd'
	});
	$("#single_cal3")on("change",function(){
		var fromdate = $(this).val();
		alert(fromdate);
	});
});
</script>

<div class="right_col" role="main">
  <div class="">

	<div class="row">
	  <div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
		  <div class="x_title">
			<h2><?php echo $_GET['act']; ?> QR Code</h2>
			<div class="clearfix"></div>
		  </div>
		  <div class="x_content">
		  
<!--Date Picker -->		  
<div class="col-md-3">
	<form action="module.php?act=list_validasi_buang_washing" method="POST"> 
	  <div class="control-group">
	  <label class="control-label col-md-12 col-sm-12 col-xs-12">Pilih Tanggal</label>
		<div class="controls">
		  <div class="col-md-12 xdisplay_inputx form-group has-feedback">
			<input type="text" class="form-control has-feedback-left" name="tgl" id="single_cal3" placeholder="First Name">	
			<br>
			<button type="submit" class="btn btn-success">Preview</button>			
		  </div>
		</div>
	  </div>
	</form>
</div>
<!-- End Date Picker -->		
			
		  </div>
		</div>
	  </div>
	</div>
  </div>
</div>