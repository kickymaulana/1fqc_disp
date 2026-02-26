<?php

include "function_db.php";

date_default_timezone_set("Asia/Jakarta");

function tomorrow($date)
{
	$d = new DateTime($date . '+1day');
	$tomorrow = $d->format('Y-m-d 07:00:00');
	return $tomorrow;
}
function tomorrow_odbc($date)
{
	$d = new DateTime($date . '+1day');
	$tomorrow = $d->format('m/d/Y 07:00:00');
	return $tomorrow;
}

function query_dept()
{
	$connection = connection();
	$query = sprintf("SELECT dept FROM tb_dept_produksi");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_perlakuan($dept)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_perlakuan
					  WHERE
					  dept = '%s'",
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_po($dept)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_ppic_po
					  WHERE
					  " . $dept . " = '%s'
					  AND
					  status = '%s'",
		mysql_real_escape_string(1),
		mysql_real_escape_string(1)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_reject($dept)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_reject_all
					  WHERE
					  dep_pemeriksa = '%s'
					  ORDER BY item_reject ASC",
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_reject_not_priority($dept)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_reject_all
					  WHERE
					  dep_pemeriksa = '%s'
					  AND 
					  prioritas = '%s'
					  ORDER BY item_reject ASC",
		mysql_real_escape_string($dept),
		mysql_real_escape_string(0)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_reject_priority($dept)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_reject_all
					  WHERE
					  dep_pemeriksa = '%s'
					  AND 
					  prioritas = '%s'
					  ORDER BY urutan ASC",
		mysql_real_escape_string($dept),
		mysql_real_escape_string(1)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function insert_qrcode($no_qrcode, $table, $user, $dept, $reject)
{

	$connection = connection();
	$query = sprintf(
		"INSERT INTO " . $table . "
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($reject),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
	return $result;
}

function query_hist_filling_odbc($today, $tomorrow)
{
	$connection = odbc_connect("produksi_qrcode", "administrator", "dynamics") or die(odbc_errormsg());
	$query = "SELECT * FROM TblHasilTimbang
			  WHERE 
			  CDate(Waktu1) BETWEEN '#" . $today . "#'
			  AND
			  '#" . $tomorrow . "#'";
	echo $query;
	$result = odbc_exec($connection, $query);
	$result_array = result_odbc_array($result);
	return $result_array;
}

function query_hist_filling($today, $tomorrow)
{
	$connection = connection_filling();
	$query = sprintf("SELECT * FROM tblhasiltimbang
					  WHERE 
					  waktu1 >= '" . $today . "' AND waktu1 < '" . $tomorrow . "'
					  GROUP BY KodeQR");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//WASHING
function query_hist_washing($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_washing
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_inproses_washing($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_washing_inproses
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_buang_washing($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_washing_buang
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

//END WASHING
//VALIDASI WASHING
function query_hist_validasi_washing($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_vwashing
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_validasi_buang_washing($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_vwashing_buang
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//END VALIDASI WASHING
//CUCI CELUP
function query_hist_cuci_celup($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_cuci_celup
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	echo $query;
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_inproses_cuci_celup($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_cuci_celup_inproses
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_buang_cuci_celup($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_cuci_celup_buang
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//END CUCI CELUP
//TEXTURE
function query_hist_texture($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_texture
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_inproses_texture($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_texture_inproses
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//END TEXTURE
function query_hist_spray_halus($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_spray_halus
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_hist_spray_kasar($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_spray_kasar
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//QS
function query_hist_qs($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_qs
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_inproses_qs($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_qs_inproses
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_buang_qs($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_qs_buang
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//END QS
//OVEN
function query_hist_oven($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_oven
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_inproses_oven($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_oven_inproses
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function query_buang_oven($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_oven_buang
					  WHERE 
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//END OVEN
//FQC
function query_qrcode_exists($id_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT EXISTS(SELECT id_qrcode FROM tb_hist_fqc
					  WHERE
					  id_qrcode = '%s')",
		mysql_real_escape_string($id_qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_fqc2_exists($id_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT EXISTS(SELECT dept2 FROM tb_hist_fqc
					  WHERE
					  id_qrcode = '%s'
					  AND
					  balance = '%s')",
		mysql_real_escape_string($id_qrcode),
		mysql_real_escape_string(1)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_hist_fqc($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_hist_fqc
					  WHERE 
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "'
					  GROUP BY id_qrcode");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
/**
function query_inproses_fqc($today,$tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_fqc_inproses
					  WHERE 
					  tanggal_input >= '".$today."' AND tanggal_input < '".$tomorrow."'");					  
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
 **/
function query_inproses_fqc($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT 
							tb_rej_fqc_inproses.id_qrcode,
							tb_rej_fqc_inproses.item_reject,
							tb_rej_fqc_inproses.id_opt_fqc,
							tb_rej_fqc_inproses.id_opt_dept as id_opt_dept_infqc,
							tb_rej_fqc_inproses.dept as dept_infqc,
							tb_rej_fqc_inproses.tanggal_input as tanggal_input_fqc,
							tb_rej_fqc_inproses.checker,
							tb_hist_oven.kode_bakar,
							tb_hist_oven.kode_oven,
							tb_hist_oven.line_oven,
							tb_hist_oven.jenis_oven							
					  FROM tb_rej_fqc_inproses
					  INNER JOIN tb_hist_oven ON tb_rej_fqc_inproses.id_qrcode = tb_hist_oven.id_qrcode
					  AND tb_rej_fqc_inproses.tanggal_input >= '" . $today . "'
					  AND tb_rej_fqc_inproses.tanggal_input < '" . $tomorrow . "'");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
/**
function query_buang_fqc($today,$tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_fqc_buang
					  WHERE 
					  tanggal_input >= '".$today."' AND tanggal_input < '".$tomorrow."'
					  GROUP BY id_qrcode");					  
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
 **/
function query_buang_fqc($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT 
							tb_rej_fqc_buang.id_qrcode,
							tb_rej_fqc_buang.item_reject,
							tb_rej_fqc_buang.id_opt_fqc,
							tb_rej_fqc_buang.id_opt_dept as id_opt_dept_infqc,
							tb_rej_fqc_buang.dept as dept_infqc,
							tb_rej_fqc_buang.tanggal_input as tanggal_input_fqc,
							tb_rej_fqc_buang.checker,
							tb_hist_oven.kode_bakar,
							tb_hist_oven.kode_oven,
							tb_hist_oven.line_oven,
							tb_hist_oven.jenis_oven							
					  FROM tb_rej_fqc_buang
					  INNER JOIN tb_hist_oven ON tb_rej_fqc_buang.id_qrcode = tb_hist_oven.id_qrcode
					  AND tb_rej_fqc_buang.tanggal_input >= '" . $today . "'
					  AND tb_rej_fqc_buang.tanggal_input < '" . $tomorrow . "'");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
/**
function query_hold_fqc($today,$tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_rej_fqc_hold
					  WHERE 
					  tanggal_input >= '".$today."' AND tanggal_input < '".$tomorrow."'
					  GROUP BY id_qrcode");					  
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
 **/
function query_hold_fqc($today, $tomorrow)
{
	$connection = connection();
	$query = sprintf("SELECT 
							tb_rej_fqc_hold.id_qrcode,
							tb_rej_fqc_hold.item_reject,
							tb_rej_fqc_hold.id_opt_fqc,
							tb_rej_fqc_hold.id_opt_dept as id_opt_dept_infqc,
							tb_rej_fqc_hold.dept as dept_infqc,
							tb_rej_fqc_hold.tanggal_input as tanggal_input_fqc,
							tb_rej_fqc_hold.checker,
							tb_hist_oven.kode_bakar,
							tb_hist_oven.kode_oven,
							tb_hist_oven.line_oven,
							tb_hist_oven.jenis_oven							
					  FROM tb_rej_fqc_hold
					  INNER JOIN tb_hist_oven ON tb_rej_fqc_hold.id_qrcode = tb_hist_oven.id_qrcode
					  AND tb_rej_fqc_hold.tanggal_input >= '" . $today . "'
					  AND tb_rej_fqc_hold.tanggal_input < '" . $tomorrow . "'");
	$result	= mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
//END FQC
function query_cek_hist($qrcode)
{
	$odbc = odbc_connect("produksi_qrcode", "administrator", "dynamics") or die(odbc_errormsg());
	$query = "SELECT * FROM TblHasilTimbang
			  WHERE
			  KodeQR = '" . $qrcode . "'";
	$result = odbc_exec($odbc, $query);
	$result_array = result_odbc_array($result);
	return $result_array;
}

function query_cek_dept($qrcode, $tabel)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM %s
					  WHERE
					  id_qrcode = '%s'",
		mysql_real_escape_string($tabel),
		mysql_real_escape_string($qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_cek_hist_filling($qrcode)
{
	$connection = connection_filling();
	$query = sprintf(
		"SELECT * FROM tblhasiltimbang
					  WHERE
					  kodeqr = '%s'",
		mysql_real_escape_string($qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_ketentuan()
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_fqc_ketentuan
					  WHERE 
					  prioritas = '%s'
					  GROUP BY item_reject 
					  ORDER BY item_reject ASC",
		mysql_real_escape_string(0)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_ketentuan_prioritas()
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_fqc_ketentuan
					  WHERE
					  prioritas = '%s'
					  GROUP BY item_reject 
					  ORDER BY item_reject ASC",
		mysql_real_escape_string(1)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_ketentuan_fqc($item_reject)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_fqc_ketentuan
					  WHERE
					  item_reject = '%s'",
		mysql_real_escape_string($item_reject)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_ketentuan_all($item_reject, $dept_pemeriksa)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_reject_all
					  WHERE
					  item_reject = '%s'
					  AND
					  dep_pemeriksa = '%s'",
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($dept_pemeriksa)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_id_opt($no_qrcode, $dept)
{
	$connection = connection();
	if ($dept == 'washing') {
		$query = sprintf(
			"SELECT nama_opt FROM tb_hist_" . $dept . "
				  WHERE
				  id_qrcode = '%s'
				  AND
				  sub_dept = 'ipqc'
				  ORDER BY id ASC LIMIT 1",
			mysql_real_escape_string($no_qrcode)
		);
	} else {
		$query = sprintf(
			"SELECT nama_opt FROM tb_hist_" . $dept . "
					  WHERE
					  id_qrcode = '%s'
					  ORDER BY id ASC LIMIT 1",
			mysql_real_escape_string($no_qrcode)
		);
	}
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_id_opt_odbc($no_qrcode)
{
	$odbc = odbc_connect("produksi_qrcode", "administrator", "dynamics") or die(odbc_errormsg());
	$query = "SELECT TOP 1 penimbang FROM TblHasilTimbang
			  WHERE
			  KodeQR = '" . $no_qrcode . "'";
	$result = odbc_exec($odbc, $query);
	$result_array = result_odbc_array($result);
	return $result_array;
}

function query_id_opt_filling($no_qrcode)
{

	$connection2 = connection_filling();
	$query = sprintf(
		"SELECT penimbang FROM tblhasiltimbang
					  WHERE
					  KodeQR = '%s'",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

// function query_detail_opt_odbc($no_qrcode)
// {
// $odbc = odbc_connect("produksi_qrcode", "administrator", "dynamics") or die (odbc_errormsg());
// $query = "SELECT TOP 1 netto,penimbang,tanggalM,waktu1,kodeQR,model FROM TblHasilTimbang
// WHERE
// KodeQR = '".$no_qrcode."'";		  
// $result = odbc_exec($odbc,$query);
// $result_array = result_odbc_array($result);
// return $result_array;
// }

function query_detail_opt_odbc($no_qrcode)
{

	$connection2 = connection_filling();
	$query = sprintf(
		"SELECT * FROM tblhasiltimbang
					  WHERE
					  KodeQR = '%s'",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

/** Query Master Data **/
function insert_qrcode_fqc($no_qrcode, $user, $dept, $troli, $kd_oven, $kd_bakar, $kd_sample, $model, $opasah, $opgrating, $batch, $conveyor, $kondisi, $pabrik)
{
	$connection = connection();
	$date_system = date("Y-m-d H:i:s");
	$query = sprintf(
		"INSERT INTO tb_hist_fqc
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  input_date = '%s',
					  dept = '%s',
					  troli = '%s',
					  kd_oven = '%s',
					  kd_bakar = '%s',
					  kd_sample = '%s',
					  model = '%s',
					  op_asah = '%s',
					  op_grating = '%s',
					  batch = '%s',
					  conveyor = '%s',
					  kondisi_item = '%s',  
					  pabrik = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($date_system),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($troli),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_sample),
		mysql_real_escape_string($model),
		mysql_real_escape_string($opasah),
		mysql_real_escape_string($opgrating),
		mysql_real_escape_string($batch),
		mysql_real_escape_string($conveyor),
		mysql_real_escape_string($kondisi),
		mysql_real_escape_string($pabrik)
	);
	$result = mysql_query($query);

	if ($result) {
		// Query berhasil dieksekusi
		return true;
	} else {
		// Query gagal dieksekusi
		error_log("MySQL query error: " . mysql_error());
		return false;
	}
}

function insert_qrcode_oven($no_qrcode, $table, $user, $dept, $reject, $kd_oven, $kd_bakar, $jenis_oven, $line_oven)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO " . $table . "
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  nama_opt = '%s',
					  dept = '%s',
					  kode_bakar = '%s',
					  kode_oven = '%s',
					  jenis_oven = '%s',
					  line_oven = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($reject),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($jenis_oven),
		mysql_real_escape_string($line_oven)
	);
	$result = mysql_query($query);
	//return $result;

	// Cek hasil eksekusi
	if ($result) {
		// Tutup koneksi
		mysql_close($connection);
		return true; // Data berhasil disimpan
	} else {
		// Tutup koneksi
		mysql_close($connection);
		return false; // Terjadi kesalahan dalam menyimpan data
	}
}

function insert_qrcode_washing($no_qrcode, $user, $dept, $line, $sub_dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_washing
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s',
					  no_mesin = '%s',
					  sub_dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($line),
		mysql_real_escape_string($sub_dept)
	);
	$result = mysql_query($query);
}

function insert_qrcode_cuci_celup($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_cuci_celup
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_spray_halus($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_spray_halus
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_spray_kasar($no_qrcode, $user, $dept, $perlakuan, $no_po)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_spray_kasar
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s',
					  no_po = '%s',
					  jenis_perlakuan = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($no_po),
		mysql_real_escape_string($perlakuan)
	);
	$result = mysql_query($query);
}
function insert_qrcode_asah($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_asah
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_grating($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_grating
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_texture($no_qrcode, $user, $dept, $perlakuan, $no_po)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_texture
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  jenis_perlakuan = '%s',				  
					  no_po = '%s',				  
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($perlakuan),
		mysql_real_escape_string($no_po),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_qs($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_qs
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_vwashing($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_vwashing
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}

function insert_qrcode_vcuci_celup($no_qrcode, $user, $dept)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_hist_vcuci_celup
					  SET
					  id_qrcode = '%s',
					  nama_opt = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($user),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
/** End Query Master Data **/

/** Query Inproses **/
function insert_qrcode_oven_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $kd_oven, $kd_bakar, $jenis_oven, $line_oven)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_oven_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_oven = '%s',
					  id_opt_dept = '%s',
					  dept = '%s',
					  kode_bakar = '%s',
					  kode_oven = '%s',
					  jenis_oven = '%s',
					  line_oven = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($jenis_oven),
		mysql_real_escape_string($line_oven)
	);
	$result = mysql_query($query);
}
function insert_qrcode_qs_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_qs_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_qs = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_texture_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $perlakuan, $no_po)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_texture_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  jenis_perlakuan = '%s',
					  no_po = '%s',
					  id_opt_texture = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($perlakuan),
		mysql_real_escape_string($no_po),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_grating_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_grating_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_grating = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_asah_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_asah_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_asah = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_spray_kasar_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $perlakuan, $no_po)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_spray_kasar_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  jenis_perlakuan = '%s',
					  no_po = '%s',
					  id_opt_spray_kasar = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($perlakuan),
		mysql_real_escape_string($no_po),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_spray_halus_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_spray_halus_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_spray_halus = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_cuci_celup_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_cuci_celup_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_cuci_celup = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}
function insert_qrcode_washing_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_washing_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_washing = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$result = mysql_query($query);
}

function insert_qrcode_fqc_inproses($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $checker, $troli, $kd_oven, $kd_bakar, $kd_sample, $opasah, $opgrating, $batch, $conveyor, $pabrik)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_fqc_inproses
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_fqc = '%s',
					  id_opt_dept = '%s',
					  dept = '%s',
					  checker = '%s',
					  troli = '%s',
					  kd_oven = '%s',
					  kd_bakar = '%s',
					  kd_sample = '%s',
					  op_asah = '%s',
					  op_grating = '%s',
					  batch = '%s',
					  conveyor = '%s',
					  pabrik ='%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($checker),
		mysql_real_escape_string($troli),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_sample),
		mysql_real_escape_string($opasah),
		mysql_real_escape_string($opgrating),
		mysql_real_escape_string($batch),
		mysql_real_escape_string($conveyor),
		mysql_real_escape_string($pabrik)
	);
	$result = mysql_query($query);
}
/** End Query Inproses **/

/** Query Hold**/
function insert_qrcode_fqc_hold($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $checker, $troli, $kd_oven, $kd_bakar, $kd_sample, $opasah, $opgrating, $batch, $conveyor, $pabrik)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_fqc_hold
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_fqc = '%s',
					  id_opt_dept = '%s',
					  dept = '%s',
					  checker = '%s',
					  troli = '%s',
					  kd_oven = '%s',
					  kd_bakar = '%s',
					  kd_sample = '%s',
					  op_asah = '%s',
					  op_grating ='%s',
					  batch ='%s',
					  conveyor ='%s',
					  pabrik = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($checker),
		mysql_real_escape_string($troli),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_sample),
		mysql_real_escape_string($opasah),
		mysql_real_escape_string($opgrating),
		mysql_real_escape_string($batch),
		mysql_real_escape_string($conveyor),
		mysql_real_escape_string($pabrik)

	);
	$query = mysql_query($query);
}

function insert_qrcode_fqc_tambal($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $checker, $troli, $kd_oven, $kd_bakar, $kd_sample, $opasah, $opgrating, $batch, $conveyor, $pabrik)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_fqc_tambal
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_fqc = '%s',
					  id_opt_dept = '%s',
					  dept = '%s',
					  checker = '%s',
					  troli = '%s',
					  kd_oven = '%s',
					  kd_bakar = '%s',
					  kd_sample = '%s',
					  op_asah = '%s',
					  op_grating ='%s',
					  batch ='%s',
					  conveyor ='%s',
					  pabrik = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($checker),
		mysql_real_escape_string($troli),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_sample),
		mysql_real_escape_string($opasah),
		mysql_real_escape_string($opgrating),
		mysql_real_escape_string($batch),
		mysql_real_escape_string($conveyor),
		mysql_real_escape_string($pabrik)
	);

	$query = mysql_query($query);
}

function insert_qrcode_fqc_hold_perlakuan($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $checker, $troli, $kd_oven, $kd_bakar, $kd_sample, $opasah, $opgrating, $batch, $conveyor, $pabrik)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_fqc_hold_perlakuan
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_fqc = '%s',
					  id_opt_dept = '%s',
					  dept = '%s',
					  checker = '%s',
					  troli = '%s',
					  kd_oven = '%s',
					  kd_bakar = '%s',
					  kd_sample = '%s',
					  op_asah = '%s',
					  op_grating ='%s',
					  batch ='%s',
					  conveyor ='%s',
					  pabrik = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($checker),
		mysql_real_escape_string($troli),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_sample),
		mysql_real_escape_string($opasah),
		mysql_real_escape_string($opgrating),
		mysql_real_escape_string($batch),
		mysql_real_escape_string($conveyor),
		mysql_real_escape_string($pabrik)
	);
	$query = mysql_query($query);
}

/** End Query Hold**/
/** Query Buang **/
function insert_qrcode_fqc_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $checker, $troli, $kd_oven, $kd_bakar, $kd_sample, $opasah, $opgrating, $batch, $conveyor, $pabrik)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_fqc_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_fqc = '%s',
					  id_opt_dept = '%s',
					  dept = '%s',
					  checker = '%s',
					  troli = '%s',
					  kd_oven = '%s',
					  kd_bakar = '%s',
					  kd_sample = '%s',
					  op_asah = '%s',
					  op_grating = '%s',
					  batch = '%s',
					  conveyor = '%s',
					  pabrik = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept),
		mysql_real_escape_string($checker),
		mysql_real_escape_string($troli),
		mysql_real_escape_string($kd_oven),
		mysql_real_escape_string($kd_bakar),
		mysql_real_escape_string($kd_sample),
		mysql_real_escape_string($opasah),
		mysql_real_escape_string($opgrating),
		mysql_real_escape_string($batch),
		mysql_real_escape_string($conveyor),
		mysql_real_escape_string($pabrik)
	);
	$query = mysql_query($query);
}
function insert_qrcode_washing_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_washing_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_washing = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_cuci_celup_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_cuci_celup_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_cuci_celup = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_spray_halus_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_spray_halus_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_spray_halus = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_spray_kasar_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $perlakuan, $no_po)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_spray_kasar_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  jenis_perlakuan = '%s',
					  no_po = '%s',
					  id_opt_spray_kasar = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($perlakuan),
		mysql_real_escape_string($no_po),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_asah_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_asah_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_asah = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_grating_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_grating_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_grating = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_texture_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user, $perlakuan, $no_po)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_texture_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  jenis_perlakuan = '%s',
					  no_po = '%s',
					  id_opt_texture = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($perlakuan),
		mysql_real_escape_string($no_po),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_qs_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_qs_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_qs = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_oven_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_oven_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_oven = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
function insert_qrcode_vwashing_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_vwashing_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_washing = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}

function insert_qrcode_vcuci_celup_buang($no_qrcode, $item_reject, $dept, $id_opt_dept, $id_user)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_rej_vcuci_celup_buang
					  SET
					  id_qrcode = '%s',
					  item_reject = '%s',
					  id_opt_washing = '%s',
					  id_opt_dept = '%s',
					  dept = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($item_reject),
		mysql_real_escape_string($id_user),
		mysql_real_escape_string($id_opt_dept),
		mysql_real_escape_string($dept)
	);
	$query = mysql_query($query);
}
/** End Query Buang **/
function query_qrcode_vwashing($no_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_rej_washing_buang
					  WHERE
					  id_qrcode = '%s'",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_qrcode_vcuci_celup($no_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_rej_cuci_celup_inproses
					  WHERE
					  id_qrcode = '%s'",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
/** Query Validasi **/

/** End Query Validasi **/
/** Query Update FQC2 **/
function update_balance($no_qrcode, $user, $dept, $balance)
{
	$connection = connection();
	$date_system = date("Y-m-d H:i:s");
	$query = sprintf(
		"UPDATE tb_hist_fqc
					  SET
					  nama_opt2 = '%s',
					  input_date2 = '%s',
					  dept2 = '%s',
					  balance = '%s'
					  WHERE
					  id_qrcode = '%s'
					  ",
		mysql_real_escape_string($user),
		mysql_real_escape_string($date_system),
		mysql_real_escape_string($dept),
		mysql_real_escape_string(1),
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
}
/** End Update FQC2 **/
function query_filter_fqc($no_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT id_qrcode FROM tb_hist_fqc
					  WHERE
					  id_qrcode = '%s' AND dept='FQC1'
					  GROUP BY id_qrcode",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$num_rows = mysql_num_rows($result);
	return $num_rows;

	// if ($num_rows > 0) {
	// 	return true;
	// } else {
	// 	return false;
	// }
}



/**PPIC FUNCTION **/
function query_model_former()
{
	$connection = connection();
	$query = sprintf("SELECT model FROM tb_spec_former
					  GROUP BY model ORDER BY model ASC");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_customer()
{
	$connection = connection();
	$query = sprintf("SELECT NmRelasi FROM tb_spec_former
					  GROUP BY NmRelasi ORDER BY NmRelasi ASC");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function insert_ppic_po($params)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_ppic_po
					  SET
					  no_po = '%s',
					  model = '%s',
					  customer = '%s',
					  jumlah = '%s',
					  keterangan = '%s',
					  spray_kasar = '%s',
					  texture = '%s',
					  status = '%s'",
		mysql_real_escape_string($params['nomor_po']),
		mysql_real_escape_string($params['model']),
		mysql_real_escape_string($params['customer']),
		mysql_real_escape_string($params['jumlah']),
		mysql_real_escape_string($params['keterangan']),
		mysql_real_escape_string($params['dept_sk']),
		mysql_real_escape_string($params['dept_text']),
		mysql_real_escape_string($params['status'])
	);
	$result = mysql_query($query);
	//$result_array = result_to_array($result);
	return $result;
}
function query_ppic_po()
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_ppic_po");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function q_detail_po($id)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_ppic_po
					  WHERE
					  id = '%s'",
		mysql_real_escape_string($id)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
function update_po($params)
{
	$connection = connection();
	$query = sprintf(
		"UPDATE tb_ppic_po	
					  SET
					  no_po = '%s',
					  model = '%s',
					  customer = '%s',
					  jumlah = '%s',
					  keterangan = '%s',
					  spray_kasar = '%s',
					  texture = '%s',
					  status = '%s'
					  WHERE
					  id = '%s'",
		mysql_real_escape_string($params['nomor_po']),
		mysql_real_escape_string($params['model']),
		mysql_real_escape_string($params['customer']),
		mysql_real_escape_string($params['jumlah']),
		mysql_real_escape_string($params['keterangan']),
		mysql_real_escape_string($params['dept_sk']),
		mysql_real_escape_string($params['dept_text']),
		mysql_real_escape_string($params['status']),
		mysql_real_escape_string($params['id'])
	);
	//echo $query;
	$result = mysql_query($query);
	return $result;
}
function delete_po($id)
{
	$connection = connection();
	$query = sprintf(
		"DELETE FROM tb_ppic_po
					  WHERE
					  id = '%s'",
		mysql_real_escape_string($id)
	);
	$result = mysql_query($query);
	return $result;
}
/**END PPIC FUNCTION**/
/** QUERY FQC DETAIL **/
function query_customer_fqc()
{
	$connection = connection();
	$query = sprintf("SELECT customer FROM tb_spec_fqc GROUP BY customer
					  ORDER BY customer ASC");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_model_fqc()
{
	$connection = connection();
	$query = sprintf("SELECT model FROM tb_spec_fqc GROUP BY model
					  ORDER BY model ASC");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}
/** END QUERY FQC DETAIL **/

function insert_qrcode_packing($no_qrcode, $model, $batch)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_qrcode_packing
					  SET
					  KodeQR = '%s',
					  Model = '%s',
					  batch = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($model),
		mysql_real_escape_string($batch)

	);
	$result = mysql_query($query);
	//$result_array = result_to_array($result);
	return $result;
}

function query_model()
{
	$connection = connection();
	$query = sprintf("SELECT customer FROM tb_spec_fqc1
	                  WHERE st=0
					  GROUP BY customer 
					  ORDER BY customer ASC");
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_berat_model($model)
{
	$connection = connection();
	$query = sprintf(
		"SELECT min,max FROM tb_spec_fqc1
					  WHERE
					  id = '%s'",
		mysql_real_escape_string($model)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function count_fqc($today, $tomorrow, $user)
{
	$connection = connection();
	$query = sprintf(
		"SELECT COUNT(id_qrcode) as total FROM tb_hist_fqc
					  WHERE
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "' AND nama_opt = '%s' AND dept='FQC1'
					  GROUP BY id_qrcode",
		mysql_real_escape_string($user)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function count_fqc_manual($today, $tomorrow, $user)
{
	$connection = connection();
	$query = sprintf(
		"SELECT COUNT(id_qrcode) as total FROM tb_hist_fqc
					  WHERE
					  input_date >= '" . $today . "' AND input_date < '" . $tomorrow . "' AND nama_opt = '%s' AND dept='FQC1' AND SUBSTR( id_qrcode, 1, 3 ) = 'FQC'
					  GROUP BY id_qrcode",
		mysql_real_escape_string($user)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function count_reject_tambal($today, $tomorrow, $user)
{
	$connection = connection();
	$query = sprintf(
		"SELECT COUNT(id_qrcode) as total FROM tb_rej_fqc_tambal
					  WHERE
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "' AND id_opt_fqc = '%s' AND checker='FQC1'
					  GROUP BY id_qrcode",
		mysql_real_escape_string($user)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function count_reject_hold($today, $tomorrow, $user)
{
	$connection = connection();
	$query = sprintf(
		"SELECT COUNT(id_qrcode) as total FROM tb_rej_fqc_hold
					  WHERE
					  tanggal_input >= '" . $today . "' AND tanggal_input < '" . $tomorrow . "' AND id_opt_fqc = '%s' AND checker='FQC1'
					  GROUP BY id_qrcode",
		mysql_real_escape_string($user)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}



function query($query)
{
	$connection = connection();
	$result = mysql_query($query) or die(mysql_error());

	$result_array = array();
	for ($i = 0; $row = mysql_fetch_assoc($result); $i++) {
		$result_array[$i] = $row;
	}

	return $result_array;
}

function getDataServer()
{
	$connection = connection();
	$query = "SELECT CURDATE() AS tanggal_server";
	$result = mysql_query($query);

	// Memeriksa apakah query berhasil
	if (!$result) {
		die("Query gagal: " . mysql_error());
	}

	// Mengambil hasil query
	$row = mysql_fetch_assoc($result);

	// Menutup koneksi
	mysql_close($connection);

	// Mengembalikan hasil
	return $row['tanggal_server'];
}

function query_status_adadata($no_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_status_fqc2
					  WHERE
					  idqrcode = '%s' AND dept='FQC1'
					  GROUP BY idqrcode LIMIT 1",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$num_rows = mysql_num_rows($result);
	return $num_rows;
}


function insert_qrcode_status($no_qrcode, $status)
{
	$connection = connection();
	$date_system = date("Y-m-d H:i:s");
	$query = sprintf(
		"INSERT INTO tb_status_fqc2
					  SET
					  idqrcode = '%s',
					  input_date = '%s',
					  dept='FQC1',
					 `status` = '%s'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($date_system),
		mysql_real_escape_string($status)
	);

	$result = mysql_query($query);
}


function update_qrcode_status($no_qrcode, $status)
{
	$connection = connection();
	$date_system = date("Y-m-d H:i:s");
	$query = sprintf(
		"UPDATE tb_status_fqc2
					  SET
					 `status` = '%s'
					  WHERE idqrcode='$no_qrcode' AND dept='FQC1'",
		mysql_real_escape_string($status)
	);
	$result = mysql_query($query);
}

function query_data_cek1($no_qrcode)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_hist_fqc
					  WHERE
					  id_qrcode = '%s' AND dept='FQC1'
					  GROUP BY id_qrcode LIMIT 1",
		mysql_real_escape_string($no_qrcode)
	);
	$result = mysql_query($query);
	$num_rows = mysql_num_rows($result);
	return $num_rows;
}

function simpanoptfqc1($no_qrcode, $model, $namaopt, $pabrik)
{
	$connection = connection();
	$query = sprintf(
		"INSERT INTO tb_salah
					  SET
					  idqrcode = '%s',
					  idmodel = '%s',
					  nama_opt = '%s',
					  pabrik = '%s',
					  dept='FQC1'",
		mysql_real_escape_string($no_qrcode),
		mysql_real_escape_string($model),
		mysql_real_escape_string($namaopt),
		mysql_real_escape_string($pabrik)
	);
	$result = mysql_query($query);
}
