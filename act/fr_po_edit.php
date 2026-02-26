<div class="right_col" role="main">
<div class="x_panel">
  <div class="x_title">
	<h2>Form Edit Puchase Order</h2>
	<div class="clearfix"></div>
  </div>
  <div class="x_content">

	<form class="form-horizontal form-label-left" novalidate method="POST" action="main2.php?act=edit_po">

	  <div class="item form-group">
		<label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Nomor P.O <span class="required">*</span>
		</label>
		<div class="col-md-6 col-sm-6 col-xs-12">
		  <input id="name" class="form-control col-md-7 col-xs-12" name="po[nomor_po]" value="<?php echo $q_detail_po[0]['no_po']; ?>" type="text">
		  <input id="name" class="form-control col-md-7 col-xs-12" name="po[id]" value="<?php echo $id; ?>" type="hidden">
		</div>
	  </div>	  
		  <div class="item form-group">
			<label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Model /Size <span class="required">*</span>
			</label>
			<div class="col-md-6 col-sm-6 col-xs-12">
			<select required="required" data-placeholder="Pilih Model..." id="model" class="chosen-select form-control col-md-12 col-xs-12" tabindex="2" name="po[model]">
			<option value=""></option>
			<?php for($i=0;$i<sizeof($q_model);$i++): ?>
					<option value="<?php echo $q_model[$i]['model']; ?>" <?php if($q_detail_po[0]['model'] == $q_model[$i]['model']) {echo "selected";}?>><?php echo $q_model[$i]['model']; ?></option>
			<?php endfor; ?>
			</select>
			</div>
		  </div>	  	  		 
	  <div class="item form-group">
		<label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Customer <span class="required">*</span>
		</label>
		<div class="col-md-6 col-sm-6 col-xs-12">
		<select data-placeholder="Pilih Customer..." id="customer" class="chosen-select form-control col-md-12 col-xs-12" tabindex="2" name="po[customer]">
		<option value=""></option>
		<?php for($j=0;$j<sizeof($q_customer);$j++): ?>
		<option value="<?php echo $q_customer[$j]['NmRelasi']; ?>" <?php if($q_detail_po[0]['customer'] == $q_customer[$j]['NmRelasi']) {echo "selected";}?>><?php echo $q_customer[$j]['NmRelasi']; ?></option>
		<?php endfor; ?>
		</select>
		</div>
	  </div>		  
	  <div class="item form-group">
		<label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Jumlah <span class="required">*</span>
		</label>
		<div class="col-md-6 col-sm-6 col-xs-12">
		  <input id="jumlah" class="form-control col-md-7 col-xs-12" name="po[jumlah]" type="text" value="<?php echo $q_detail_po[0]['jumlah']; ?>">
		</div>
	  </div>		 
	  <div class="item form-group">
		<label class="control-label col-md-3 col-sm-3 col-xs-12" for="textarea">Keterangan <span class="required">*</span>
		</label>
		<div class="col-md-6 col-sm-6 col-xs-12">
		  <textarea id="keterangan" name="po[keterangan]" class="form-control col-md-7 col-xs-12"><?php echo $q_detail_po[0]['keterangan']; ?></textarea>
		</div>
	  </div>
	  <div class="form-group">
		<label class="control-label col-md-3 col-sm-3 col-xs-12">Departemen</label>
		<div class="col-md-9 col-sm-9 col-xs-12">
		  <div class="">
			<label>
			  <input type="checkbox" class="js-switch" name="po[dept_sk]" value="1" <?php if($q_detail_po[0]['spray_kasar'] ==1 ){echo "checked";} ?> /> SPRAY KASAR
			</label>  
		  </div>
		</div>		<div class="col-md-9 col-sm-9 col-xs-12">
		  <div class="">
			<label>
			  <input type="checkbox" class="js-switch" name="po[dept_text]" value="1" <?php if($q_detail_po[0]['texture'] ==1 ){echo "checked";} ?> /> TEXTURE
			</label>
		  </div>
		</div>
	  </div>	  
	  <div class="form-group">
		<label class="control-label col-md-3 col-sm-3 col-xs-12">Status</label>
		<div class="col-md-9 col-sm-9 col-xs-12">
		  <div class="">
			<label>
			  <input type="checkbox" class="js-switch" name="po[status]" value="1" <?php if($q_detail_po[0]['status'] ==1 ){echo "checked";} ?> /> AKTIF/NON AKTIF
			</label>
		  </div>
		</div>
	  </div>		  
	  <div class="form-group">
		<div class="col-md-6 col-md-offset-6">
		  <a href="module.php?act=list_po" class="btn btn-primary">Batal</a>
		  <button id="send" type="submit" class="btn btn-success">Selanjutnya</button>
		</div>
	  </div>
	</form>
  </div>
</div>
</div>
