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
	<fieldset>
	  <div class="control-group">
		<div class="controls">
		  <div class="col-md-11 xdisplay_inputx form-group has-feedback">
			<a href="module.php?act=fr_filling" class="btn btn-success">Kembali</a>
<?php echo $today."<br>".$tomorrow; ?>			
			
		  </div>
		</div>
	  </div>
	</fieldset>
</div>
<!-- End Date Picker -->

			<div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_content">
                    <table id="datatable-buttons" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th>No QR Code</th>
                          <th>Nama Operator</th>
                          <th>Departemen</th>
                          <th>Tgl. Cek</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>		  
                        <tr>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>        
						  <td><a href="#">Edit</a> | <a href="#">Hapus</a></td>
                        </tr>						
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>			
			
		  </div>
		</div>
	  </div>
	</div>
  </div>
</div>