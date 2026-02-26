<?php
session_name("fqc1_session");
ini_set('session.cookie_lifetime', 0);
session_start();
include "function_db.php";

$params = $_POST['login'];
$detail_oven = $_POST['detail'];

$date = date_create($params['tgl']);
$today = date_format($date, 'Y-m-d 02:00:00');
$tomorrow = tomorrow($params['tgl']);

$spek = query_berat_model($detail_oven['model']);
$login = query_login($params, $detail_oven, $today, $tomorrow);

$_SESSION['min'] = $spek[0]['min'];
$_SESSION['max'] = $spek[0]['max'];
$_SESSION['model_fqc'] = $detail_oven['model'];
$_SESSION['customer_fqc'] = $detail_oven['customer'];

function query_berat_model($model)
{
	$connection = connection();
	$query = sprintf(
		"SELECT min,max FROM tb_spec_fqc
					  WHERE
					  model = '%s'",
		mysql_real_escape_string($model)
	);
	$result = mysql_query($query);
	$result_array = result_to_array($result);
	return $result_array;
}

function query_login($params, $detail_oven, $today, $tomorrow)
{
	$connection = connection();
	$query = sprintf(
		"SELECT * FROM tb_opt_produksi
					  WHERE
					  username = '%s'
					  AND
					  password = '%s'
					  AND
					  dept = '%s'",
		mysql_real_escape_string($params['username']),
		mysql_real_escape_string(md5($params['password'])),
		mysql_real_escape_string($params['dept'])
	);
	$result = mysql_query($query);
	$num_rows = mysql_num_rows($result);
	$result_array = result_to_array($result);
	if ($num_rows > 0) {
		
		$user = $result_array[0];

        // ✅ Cek apakah akun aktif
        if (isset($user['is_active']) && $user['is_active'] == 0) {
            header("location:index.php?err=2"); // akun tidak aktif
            exit;
        }

        // ✅ Update last_login
        $now = date('Y-m-d H:i:s');
        $update_login = sprintf(
            "UPDATE tb_opt_produksi SET last_login = '%s' WHERE id = %d",
            mysql_real_escape_string($now),
            intval($user['id'])
        );
        mysql_query($update_login);


		session_start();
		foreach ($result_array as $value) {
			$_SESSION['id']		= $value['id'];
			$_SESSION['user']	= $value['username'];
			$_SESSION['pass']	= $value['password'];
			$_SESSION['dept']	= $value['dept'];
			$_SESSION['type']	= $value['type'];
			$_SESSION['sub_dept']	= $value['sub_dept'];
			$_SESSION['line_washing'] = $detail_oven['line_washing'];
			$_SESSION['kd_bakar'] = $detail_oven['kode_bakar'];
			$_SESSION['kd_oven'] = $detail_oven['kode_oven'];
			$_SESSION['jenis_oven'] = $detail_oven['jenis_oven'];
			$_SESSION['line_oven'] = $detail_oven['line_oven'];
			$_SESSION['perlakuan_texture'] = $detail_oven['perlakuan_texture'];
			$_SESSION['perlakuan_spray_kasar'] = $detail_oven['perlakuan_spray_kasar'];
			$_SESSION['po_texture'] = $detail_oven['po_texture'];
			$_SESSION['po_spray_kasar'] = $detail_oven['po_spray_kasar'];
			$_SESSION['kd_bkr'] = $detail_oven['kd_bakar'];
			$_SESSION['kd_smple'] = $detail_oven['kd_sample'];
			$_SESSION['today'] = $today;
			$_SESSION['tomorrow'] = $tomorrow;
			$_SESSION['pabrik'] = $params['pabrik'];
		}
		if ($_SESSION['type'] == 'operator') {
			header("location:main.php");
		} elseif ($_SESSION['type'] == 'admin') {
			header("location:module.php");
		}
	} else {
		header("location:index.php?err=1");
	}
}

function tomorrow($date)
{
	$d = new DateTime($date . '+1day');
	$tomorrow = $d->format('Y-m-d 02:00:00');
	return $tomorrow;
}
