<div class="s01">
  <form action="input_validasi_cc.php" name="qrcode_true" method="POST">
	<fieldset>
	  <legend><?php echo $_SESSION['user']." - ".$_SESSION['dept']; ?>&nbsp; <p class="btn btn-primary"><?php echo $_SESSION['perlakuan_texture'].$_SESSION['perlakuan_spray_kasar']; ?></p></legend>
	</fieldset>
	<div class="inner-form">
	  <div class="input-field first-wrap">
		<input id="kd_barcode" name="barcode" type="text" value="<?php echo $qr_qrcode[0]['id_qrcode']; ?>" placeholder="Tap Disini Sebelum Scan..." autofocus />
	  </div>
	  <div class="input-field second-wrap">
		<select name="reject" class="search-input">
		  <option value="OK">OK</option>
		  <?php for($i=0;$i<sizeof($reject);$i++): ?>
			<option value="<?php echo $reject[$i]['item_reject']; ?>" <?php if($reject[$i]['item_reject'] == $qr_qrcode[0]['item_reject']){echo "selected";}?>>
			<?php echo $reject[$i]['item_reject']; ?></option>
		  <?php endfor; ?>
		</select>
	  </div>
	  <input type="submit" class="btn btn-primary" value="Proses">
	  <div class="input-field third-wrap">
	  </div>	  
	</div>	
	<div class="inner-form">
	<fieldset>
		<a href="main.php"><p class="btn btn-default">Kembali</p></a>
		<a href="logout.php"><p class="btn btn-default">Logout</p></a>
	</fieldset>	
	</div>
  </form>
</div>