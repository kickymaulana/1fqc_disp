<div class="right_col" role="main">
  <div class="">

	<div class="row">
	  <div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
		  <div class="x_title">
			<h2>List Data QR Code</h2>
			<div class="clearfix"></div>
		  </div>
		  <div class="x_content">
		  
<!--Date Picker -->
<form action="module.php?act=list_cek" method="POST">		  
<div class="col-md-3">
	<fieldset>
	  <div class="control-group">
		<div class="controls">
		  <div class="col-md-11 xdisplay_inputx form-group has-feedback">
			<input type="text" class="form-control has-feedback-left" name="qrcode" placeholder="QR Code" autofocus />			
		  </div>
		</div>
	  </div>
	</fieldset>
</div>
</form>
<!-- End Date Picker -->

	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
		  <div class="x_content">
			<table id="datatable" class="table table-striped table-bordered"><!-- id="datatable-button" -->
			  <thead>
				<tr>
				  <th>No QR Code</th>
				  <th>Kode Operator</th>
				  <th>Departemen</th>
				  <th>Keterangan</th>
				  <th>Tgl. Timbang</th>
				  <th>Model Size</th>
				  <th>Status</th>
				</tr>
			  </thead>
			  <tbody>
<?php if(!empty($filling[0]['KodeQR'])): ?>			  
				<tr>
				  <td><?php echo $filling[0]['KodeQR']; ?></td>
				  <td><?php echo $filling[0]['Penimbang']; ?></td>
				  <td>FILLING</td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $filling[0]['Waktu1']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td>&nbsp;</td>
				</tr>
<?php endif; ?>				
<!-- Start Record Dept Washing -->				
	<?php if(!empty($washing[0]['id_qrcode'])): ?>	
		<?php for($i=0;$i<sizeof($washing);$i++): ?>
				<tr>
				  <td><?php echo $washing[$i]['id_qrcode']; ?></td>
				  <td><?php echo $washing[$i]['nama_opt']; ?></td>
				  <td><?php echo $washing[$i]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $washing[$i]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $washing[$i]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>		
<!-- End Record Dept Washing -->		
<!-- Start Record Dept Asah -->		
	<?php if(!empty($asah[0]['id_qrcode'])): ?>	
		<?php for($j=0;$j<sizeof($asah);$j++): ?>
				<tr>
				  <td><?php echo $asah[$j]['id_qrcode']; ?></td>
				  <td><?php echo $asah[$j]['nama_opt']; ?></td>
				  <td><?php echo $asah[$j]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $asah[$j]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $asah[$j]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Asah -->
<!-- Start Record Dept Texture -->		
	<?php if(!empty($texture[0]['id_qrcode'])): ?>	
		<?php for($k=0;$k<sizeof($texture);$k++): ?>
				<tr>
				  <td><?php echo $texture[$k]['id_qrcode']; ?></td>
				  <td><?php echo $texture[$k]['nama_opt']; ?></td>
				  <td><?php echo $texture[$k]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $texture[$k]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $texture[$k]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Texture -->
<!-- Start Record Dept Spray Halus -->		
	<?php if(!empty($spray_halus[0]['id_qrcode'])): ?>	
		<?php for($l=0;$l<sizeof($spray_halus);$l++): ?>
				<tr>
				  <td><?php echo $spray_halus[$l]['id_qrcode']; ?></td>
				  <td><?php echo $spray_halus[$l]['nama_opt']; ?></td>
				  <td><?php echo $spray_halus[$l]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $spray_halus[$l]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $spray_halus[$l]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Sprah Halus -->
<!-- Start Record Dept Spray Kasar -->		
	<?php if(!empty($spray_kasar[0]['id_qrcode'])): ?>	
		<?php for($m=0;$m<sizeof($spray_kasar);$m++): ?>
				<tr>
				  <td><?php echo $spray_kasar[$m]['id_qrcode']; ?></td>
				  <td><?php echo $spray_kasar[$m]['nama_opt']; ?></td>
				  <td><?php echo $spray_kasar[$m]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $spray_kasar[$m]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $spray_kasar[$m]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Sprah Kasar -->
<!-- Start Record Dept Cuci Celup -->		
	<?php if(!empty($cuci_celup[0]['id_qrcode'])): ?>	
		<?php for($n=0;$n<sizeof($cuci_celup);$n++): ?>
				<tr>
				  <td><?php echo $cuci_celup[$n]['id_qrcode']; ?></td>
				  <td><?php echo $cuci_celup[$n]['nama_opt']; ?></td>
				  <td><?php echo $cuci_celup[$n]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $cuci_celup[$n]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $cuci_celup[$n]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Cuci Celup -->
<!-- Start Record Dept QS -->		
	<?php if(!empty($qs[0]['id_qrcode'])): ?>	
		<?php for($p=0;$p<sizeof($qs);$p++): ?>
				<tr>
				  <td><?php echo $qs[$p]['id_qrcode']; ?></td>
				  <td><?php echo $qs[$p]['nama_opt']; ?></td>
				  <td><?php echo $qs[$p]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $qs[$p]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $qs[$p]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept QS -->	
<!-- Start Record Dept Oven -->		
	<?php if(!empty($oven[0]['id_qrcode'])): ?>	
		<?php for($q=0;$q<sizeof($oven);$q++): ?>
				<tr>
				  <td><?php echo $oven[$q]['id_qrcode']; ?></td>
				  <td><?php echo $oven[$q]['nama_opt']; ?></td>
				  <td><?php echo $oven[$q]['dept']; ?></td>
				  <td>
					<p><small>Kode Bakar: <?php echo $oven[$q]['kode_bakar']; ?></small></p>
					<p><small>Kode Oven : <?php echo $oven[$q]['kode_oven']; ?></small></p>
					<p><small>Jenis Oven : <?php echo $oven[$q]['jenis_oven']; ?></small></p>
					<p><small>Line Oven : <?php echo $oven[$q]['line_oven']; ?></small></p>
				  </td>        
				  <td><?php echo $oven[$q]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $oven[$q]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Oven -->
<!-- Start Record Dept Grating -->		
	<?php if(!empty($grating[0]['id_qrcode'])): ?>	
		<?php for($r=0;$r<sizeof($grating);$r++): ?>
				<tr>
				  <td><?php echo $grating[$r]['id_qrcode']; ?></td>
				  <td><?php echo $grating[$r]['nama_opt']; ?></td>
				  <td><?php echo $grating[$r]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $grating[$r]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $grating[$r]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Grating -->
<!-- Start Record Dept Grating -->		
	<?php if(!empty($fqc[0]['id_qrcode'])): ?>	
		<?php for($s=0;$s<sizeof($fqc);$s++): ?>
				<tr>
				  <td><?php echo $fqc[$s]['id_qrcode']; ?></td>
				  <td><?php echo $fqc[$s]['nama_opt']; ?></td>
				  <td><?php echo $fqc[$s]['dept']; ?></td>
				  <td><?php echo $filling[0]['Netto']; ?></td>        
				  <td><?php echo $fqc[$s]['input_date']; ?></td>        
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $fqc[$s]['item_reject']; ?></td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept Grating -->		
			  </tbody>
			</table>
		  </div>
		</div>
<!--	</div>			-->
FQC
<!-- <div class="col-md-12 col-sm-12 col-xs-12"> -->
		<div class="x_panel">
		  <div class="x_content">
			<table id="datatable" class="table table-striped table-bordered"><!-- id="datatable-button" -->
			  <thead>
				<tr>
				  <th>No QR Code</th>
				  <th>Kode Operator</th>
				  <th>Dept. Reject</th>
				  <th>Nama Customer</th>
				  <th>Rejection</th>
				  <th>Inproses/Buang</th>
				</tr>
			  </thead>
			  <tbody>		  
<!-- Start Record Dept FQC -->		
	<?php if(!empty($fqc_inp[0]['id_qrcode'])): ?>	
		<?php for($s=0;$s<sizeof($fqc_inp);$s++): ?>
				<tr>
				  <td><?php echo $fqc_inp[$s]['id_qrcode']; ?></td>
				  <td><?php echo $fqc_inp[$s]['id_opt_dept']; ?></td>
				  <td><?php echo $fqc_inp[$s]['dept']; ?></td>       
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $fqc_inp[$s]['item_reject']; ?></td>
				  <td>Inproses</td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept FQC -->
<!-- Start Record Dept FQC -->		
	<?php if(!empty($fqc_buang[0]['id_qrcode'])): ?>	
		<?php for($s=0;$s<sizeof($fqc_buang);$s++): ?>
				<tr>
				  <td><?php echo $fqc_buang[$s]['id_qrcode']; ?></td>
				  <td>&nbsp;</td>
				  <td><?php echo $fqc_buang[$s]['dept']; ?></td>       
				  <td><?php echo $filling[0]['NamaPerusahaan']; ?></td>
				  <td><?php echo $fqc_buang[$s]['item_reject']; ?></td>
				  <td>Buang</td>
				</tr>
		<?php endfor; ?>		
	<?php endif; ?>	
<!-- End Record Dept FQC -->		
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