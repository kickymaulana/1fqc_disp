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
			<a href="module.php?act=fr_oven" class="btn btn-success">Kembali</a>		
			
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
						  <th>No.</th>	
                          <th>No QR Code</th>
                          <th>Nama Operator</th>
                          <th>Departemen</th>
                          <th>Kode Bakar</th>
                          <th>Kode Oven</th>
                          <th>Jenis Oven</th>
                          <th>Line Oven</th>
                          <th>Tgl. Cek</th>
                        </tr>
                      </thead>
                      <tbody>
				<?php for($i=0;$i<sizeof($list_oven);$i++): ?>			
                        <tr>
						  <td><?php echo $i+1; ?></td>	
                          <td><?php echo $list_oven[$i]['id_qrcode']; ?></td>
                          <td><?php echo $list_oven[$i]['nama_opt']; ?></td>
                          <td><?php echo $list_oven[$i]['dept']; ?></td>
                          <td><?php echo $list_oven[$i]['kode_bakar']; ?></td>
                          <td><?php echo $list_oven[$i]['kode_oven']; ?></td>
                          <td><?php echo $list_oven[$i]['jenis_oven']; ?></td>
                          <td><?php echo $list_oven[$i]['line_oven']; ?></td>
                          <td><?php echo $list_oven[$i]['input_date']; ?></td> 
                        </tr>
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