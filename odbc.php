<?php

function result_odbc_array($result)
{
  $result_array = array();
	for ($i=0; $row = odbc_fetch_array($result) ; $i++)
	{
	   $result_array[$i] = $row; 
	}
	return $result_array;
}

function odbc(){
	$connection = odbc_connect("produksi_qrcode", "administrator", "dynamics") or die (odbc_errormsg());
	if(!$connection)
	{
		die("Gagal");
		odbc_close($connection);
	}
	else
	{
		echo ("Koneksi Berhasil");
	}
}

$odbc = odbc();
$query = "SELECT * FROM TblHasilTimbang";
$result = odbc_exec($odbc, $query);
$result_array = result_odbc_array($result);
print_r($result_array);
?>