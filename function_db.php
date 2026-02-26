<?php

date_default_timezone_set('Asia/Jakarta');
define('HOST', 'mysql51');
define('USER', 'root');
define('PASS', 'kicky123');
define('DB', 'db_produksi_all_3');
define('DB2', 'db_produksi_timbangan');


	
function connection()
{
	$connection = mysql_connect(HOST, USER, PASS);
	
	if(!$connection)
	{
		die('Tidak Terhubung ke Server: ' .mysql_error());
	}
	
	$database = mysql_select_db(DB, $connection);
	if(!$database)
	{
		die('Tidak Terhubung ke Database Server: ' .mysql_error());
	}

	return $connection;

}

function result_to_array($result)
{
  $result_array = array();
	for ($i=0; $row = mysql_fetch_array($result) ; $i++)
	{
	   $result_array[$i] = $row; 
	}
	return $result_array;
}

function connection_odbc()
{
	$connection = odbc_connect("produksi_qrcode", "administrator", "dynamics");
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

function connection_filling()
{
	$connection = mysql_connect(HOST, USER, PASS);
	
	if(!$connection)
	{
		die('Tidak Terhubung ke Server: ' .mysql_error());
	}
	
	$database = mysql_select_db(DB2, $connection);
	if(!$database)
	{
		die('Tidak Terhubung ke Database Server: ' .mysql_error());
	}
}

function result_odbc_array($result)
{
  $result_array = array();
	for ($i=0; $row = odbc_fetch_array($result) ; $i++)
	{
	   $result_array[$i] = $row; 
	}
	return $result_array;
}
?>
