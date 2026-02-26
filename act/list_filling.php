<?php
ini_set("memory_limit","1024M");
ini_set("max_execution_time",300);
?>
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
                          <th>Model/Size</th>
                          <th>Operator Timbang</th>
                          <th>Berat</th>
                          <th>Tgl. Cek</th>
                          <th>Mesin</th>
                        </tr>
                      </thead>
                      <tbody>
				<?php for($i=0;$i<sizeof($list_filling);$i++): ?>	
					<?php if($list_filling[$i]['Netto'] > 0): ?>
                        <tr>
                          <td><?php echo $list_filling[$i]['KodeQR']; ?></td>
                          <td><?php echo $list_filling[$i]['Model']; ?></td>
                          <td><?php echo $list_filling[$i]['Penimbang']; ?></td>
                          <td><?php echo $list_filling[$i]['Netto']; ?></td>
                          <td><?php echo $list_filling[$i]['Waktu1']; ?></td>        
						  <td><?php echo $list_filling[$i]['mesin']; ?></td>
                        </tr>
					<?php endif; ?>		
				<?php endfor; ?>		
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