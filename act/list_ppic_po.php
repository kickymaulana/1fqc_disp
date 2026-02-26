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
						  <th>No.PO</th>	
                          <th>Model</th>
                          <th>Customer</th>
                          <th>Jumlah</th>
                          <th>Keterangan</th>
                          <th>Spray Kasar</th>
                          <th>Texture</th>
                          <th>Tanggal Input</th>
                          <th>Status</th>
                          <th>#</th>
                        </tr>
                      </thead>
                      <tbody>
				<?php for($i=0;$i<sizeof($q_po);$i++): ?>			
                        <tr>						  
                          <td><?php echo $q_po[$i]['no_po']; ?></td>
                          <td><?php echo $q_po[$i]['model']; ?></td>
                          <td><?php echo $q_po[$i]['customer']; ?></td>
                          <td><?php echo $q_po[$i]['jumlah']; ?></td>
                          <td><?php echo $q_po[$i]['keterangan']; ?></td>
                          <td><?php if($q_po[$i]['spray_kasar'] == 1){ ?>							
							<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
						  <?php } else {?>
							<span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
						  <?php } ?>
						  </td>
                          <td><?php if($q_po[$i]['texture'] == 1){ ?>							
							<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
						  <?php } else {?>
							<span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
						  <?php } ?>
						  </td>
                          <td><?php echo $q_po[$i]['tgl_input']; ?></td> 
                          <td><?php if($q_po[$i]['status'] == 1){ ?>							
							<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
						  <?php } else {?>
							<span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
						  <?php } ?>
						  </td> 
                          <td>
							<div class="col-md-12">
							  <a href="module.php?act=fr_po_edit&id=<?php echo $q_po[$i]['id']; ?>" ><span class="label label-info">Edit</span></a>
							  <a href="module.php?act=delete_po&id=<?php echo $q_po[$i]['id']; ?>" onClick="return confirm('Apakah anda yakin ingin menghapus data ini???');"><span class="label label-danger">Hapus</span></a>
							</div>
						  </td> 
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