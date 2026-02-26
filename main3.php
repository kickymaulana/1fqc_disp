<?php 

include"_function.php";

$act = $_GET['act'];

if($act == 'list_cek')
{
	if(!empty($_POST['qrcode']))
	{
		//$filling = query_cek_hist($_POST['qrcode']);
		$filling = query_cek_hist_filling($_POST['qrcode']);
		$washing = query_cek_dept($_POST['qrcode'],'tb_hist_washing');
		$asah = query_cek_dept($_POST['qrcode'],'tb_hist_asah');
		$texture = query_cek_dept($_POST['qrcode'],'tb_hist_texture');
		$spray_halus = query_cek_dept($_POST['qrcode'],'tb_hist_spray_halus');
		$spray_kasar = query_cek_dept($_POST['qrcode'],'tb_hist_spray_kasar');
		$cuci_celup = query_cek_dept($_POST['qrcode'],'tb_hist_cuci_celup');
		$qs = query_cek_dept($_POST['qrcode'],'tb_hist_qs');
		$oven = query_cek_dept($_POST['qrcode'],'tb_hist_oven');
		$grating = query_cek_dept($_POST['qrcode'],'tb_hist_grating');
		$fqc = query_cek_dept($_POST['qrcode'],'tb_hist_fqc');
		$fqc_inp = query_cek_dept($_POST['qrcode'],'tb_rej_fqc_inproses');
		$fqc_buang = query_cek_dept($_POST['qrcode'],'tb_rej_fqc_buang');
		//print_r($fqc_buang);
	}
	include "act/list_hist.php";
}
//FILLING
elseif($act == 'fr_filling')
{
	include"act/fr_filling.php";
}
elseif($act == 'list_filling')
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_filling = query_hist_filling($today,$tomorrow);
	include"act/list_filling.php";
}
//WASHING
	elseif($act == "fr_washing")
	{
		include"act/fr_washing.php";
	}
	elseif($act == "list_washing")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_washing = query_hist_washing($today,$tomorrow);
		include"act/list_washing.php";
	}
	elseif($act == "fr_inproses_washing")
	{
		include"act/fr_inproses_washing.php";
	}
	elseif($act == "list_inproses_washing")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_inproses_washing = query_inproses_washing($today,$tomorrow);
		include"act/list_inproses_washing.php";
	}
	elseif($act == "fr_buang_washing")
	{
		include"act/fr_buang_washing.php";
	}
	elseif($act == "list_buang_washing")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_buang_washing = query_buang_washing($today,$tomorrow);
		include"act/list_buang_washing.php";
	}
//VALIDASI WASHING
	elseif($act == "fr_validasi_washing")
	{
		include"act/fr_validasi_washing.php";
	}
	elseif($act == "list_validasi_washing")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_washing = query_hist_validasi_washing($today,$tomorrow);
		echo "TEs";
		include"act/list_validasi_washing.php";
	}
	elseif($act == "fr_validasi_buang_washing")
	{
		include"act/fr_validasi_buang_washing.php";
	}
	elseif($act == "list_validasi_buang_washing")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_buang_washing = query_validasi_buang_washing($today,$tomorrow);
		include"act/list_validasi_buang_washing.php";
	}
	
//CUCI CELUP	
elseif($act == "fr_cuci_celup")
{
	include"act/fr_cuci_celup.php";
}
elseif($act == "list_cuci_celup")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_cuci_celup = query_hist_cuci_celup($today,$tomorrow);
	include"act/list_cuci_celup.php";
}	
elseif($act == "fr_inproses_cuci_celup")
{
	include"act/fr_inproses_cuci_celup.php";
}
elseif($act == "list_inproses_cuci_celup")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_inproses_cuci_celup = query_inproses_cuci_celup($today,$tomorrow);
	include"act/list_inproses_cuci_celup.php";
}
elseif($act == "fr_buang_cuci_celup")
{
	include"act/fr_buang_cuci_celup.php";
}
elseif($act == "list_buang_cuci_celup")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_buang_cuci_celup = query_buang_cuci_celup($today,$tomorrow);
	include"act/list_buang_cuci_celup.php";
}
	//TEXTURE	
	elseif($act == "fr_texture")
	{
		include"act/fr_texture.php";
	}
	elseif($act == "list_texture")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_texture = query_hist_texture($today,$tomorrow);
		include"act/list_texture.php";
	}
	elseif($act == "fr_inproses_texture")
	{
		include"act/fr_inproses_texture.php";
	}
	elseif($act == "list_inproses_texture")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_inproses_texture = query_inproses_texture($today,$tomorrow);
		include"act/list_inproses_texture.php";
	}	
//SPRAY HALUS	
elseif($act == "fr_spray_halus")
{
	include"act/fr_spray_halus.php";
}
elseif($act == "list_spray_halus")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_spray_halus = query_hist_spray_halus($today,$tomorrow);
	include"act/list_spray_halus.php";
}
	//SPRAY KASAR	
	elseif($act == "fr_spray_kasar")
	{
		include"act/fr_spray_kasar.php";
	}
	elseif($act == "list_spray_kasar")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_spray_kasar = query_hist_spray_kasar($today,$tomorrow);
		include"act/list_spray_kasar.php";
	}		
//QS	
elseif($act == "fr_qs")
{
	include"act/fr_qs.php";
}
elseif($act == "list_qs")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_qs = query_hist_qs($today,$tomorrow);
	include"act/list_qs.php";
}
elseif($act == "fr_inproses_qs")
{
	include"act/fr_inproses_qs.php";
}
elseif($act == "list_inproses_qs")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_inproses_qs = query_inproses_qs($today,$tomorrow);
	include"act/list_inproses_qs.php";
}
elseif($act == "fr_buang_qs")
{
	include"act/fr_buang_qs.php";
}
elseif($act == "list_buang_qs")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_buang_qs = query_buang_qs($today,$tomorrow);
	include"act/list_buang_qs.php";
}
	//OVEN	
	elseif($act == "fr_oven")
	{
		include"act/fr_oven.php";
	}
	elseif($act == "list_oven")
	{
		$tgl1 = $_POST['tgl'];
		$date = date_create($tgl1);
		$date_s = date_format($date, "Y-m-d");
		$today = date_format($date, "Y-m-d 07:00:00");
		$tomorrow = tomorrow($date_s);
		$list_oven = query_hist_oven($today,$tomorrow);
		include"act/list_oven.php";
	}
	elseif($act == "fr_inproses_oven")
	{
		include"act/fr_inproses_oven.php";
	}
	elseif($act == "list_inproses_oven")
	{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_inproses_oven = query_inproses_oven($today,$tomorrow);
	include"act/list_inproses_oven.php";
	}
	elseif($act == "fr_buang_oven")
	{
		include"act/fr_buang_oven.php";
	}
	elseif($act == "list_buang_oven")
	{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_buang_oven = query_buang_oven($today,$tomorrow);
	include"act/list_buang_oven.php";
	}
//FQC
elseif($act == "fr_fqc")
{
	include"act/fr_fqc.php";
}	
elseif($act == "list_fqc")
{
	$tgl1 = $_POST['tgl'];
	$date = date_create($tgl1);
	$date_s = date_format($date, "Y-m-d");
	$today = date_format($date, "Y-m-d 07:00:00");
	$tomorrow = tomorrow($date_s);
	$list_fqc = query_hist_fqc($today,$tomorrow);
	include"act/list_fqc.php";
}
elseif($act == "fr_inproses_fqc")
{
	include"act/fr_inproses_fqc.php";
}
elseif($act == "list_inproses_fqc")
{
$tgl1 = $_POST['tgl'];
$date = date_create($tgl1);
$date_s = date_format($date, "Y-m-d");
$today = date_format($date, "Y-m-d 07:00:00");
$tomorrow = tomorrow($date_s);
$list_inproses_fqc = query_inproses_fqc($today,$tomorrow);
include"act/list_inproses_fqc.php";
}	
elseif($act == "fr_buang_fqc")
{
	include"act/fr_buang_fqc.php";
}
elseif($act == "list_buang_fqc")
{
$tgl1 = $_POST['tgl'];
$date = date_create($tgl1);
$date_s = date_format($date, "Y-m-d");
$today = date_format($date, "Y-m-d 07:00:00");
$tomorrow = tomorrow($date_s);
$list_buang_fqc = query_buang_fqc($today,$tomorrow);
include"act/list_buang_fqc.php";
}
elseif($act == "fr_hold_fqc")
{
	include"act/fr_hold_fqc.php";
}
elseif($act == "list_hold_fqc")
{
$tgl1 = $_POST['tgl'];
$date = date_create($tgl1);
$date_s = date_format($date, "Y-m-d");
$today = date_format($date, "Y-m-d 07:00:00");
$tomorrow = tomorrow($date_s);
$list_hold_fqc = query_hold_fqc($today,$tomorrow);
include"act/list_hold_fqc.php";
}
//PPIC
elseif($act == "fr_po")
{
	$q_model = query_model_former();
	$q_customer = query_customer();
	include"act/fr_po.php";
}
elseif($act == "insert_po")
{
	$posts = $_POST['po'];
	$params = insert_ppic_po($posts);
	if($params)
	{
	echo ("<script language='JavaScript'>
		window.alert('Data PO Berhasil Di Tambahkan');
		window.location.href='module.php?act=fr_po';
		</script>");
	}
}
elseif($act == 'list_po')
{
	$q_po = query_ppic_po();
	include"act/list_ppic_po.php";
}
elseif($act == "fr_po_edit")
{
	$id = $_GET['id'];
	$q_detail_po = q_detail_po($id);
	$q_model = query_model_former();
	$q_customer = query_customer();
	include("act/fr_po_edit.php");
}
elseif($act == "edit_po")
{
	$posts = $_POST['po'];
	$u_po = update_po($posts);
	if($u_po)
	{
		echo ("<script language='JavaScript'>
		window.alert('Data PO Berhasil Di Ubah');
		window.location.href='module.php?act=list_po';
		</script>");
	}
}
elseif($act == "delete_po")
{
	$id = $_GET['id'];
	$del_po = delete_po($id);
	if($del_po)
	{
		echo ("<script language='JavaScript'>
		window.alert('Data PO Berhasil Di Hapus');
		window.location.href='module.php?act=list_po';
		</script>");
	}
}


?>