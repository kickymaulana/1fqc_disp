<?php
ini_set('session.cookie_lifetime', 0);
session_start();
include"function_db.php";

$params = $_POST['ganti'];

$login = query_login($params, $detail_oven);

function query_login($params, $detail_oven)
{
	$connection = connection();
	$query = sprintf("SELECT * FROM tb_opt_produksi
					  WHERE
					  id = '%s'
					  AND
					  username = '%s'
					  AND
					  password = '%s'
					  AND
					  dept = '%s' LIMIT 1",
					mysql_real_escape_string($params['id']),
					mysql_real_escape_string($params['username']),
					mysql_real_escape_string(md5($params['password_lama'])),
					mysql_real_escape_string($params['dept'])
					);					
	$result = mysql_query($query);
	$num_rows = mysql_num_rows($result);
	$result_array = result_to_array($result);
	if($num_rows > 0)
	{
		$query = sprintf("UPDATE tb_opt_produksi
				     	  SET
					      password = '%s'
						  WHERE
						  id = '%s'",						  
						mysql_real_escape_string(md5($params['password_baru'])),
						mysql_real_escape_string($params['id'])
						);				
		$result = mysql_query($query);
		if($result)
		{
		echo ("<script language='javascript'>
		window.alert('Berhasil, Password Telah Berubah Silahkan Login Dengan Password Baru Anda!')
		window.location.href='index.php#signin'
		</script>");
		} else {
		echo ("<script language='javascript'>
		window.alert('Gagal, Username dan Password Lama Salah!')
		window.location.href='index.php#signin'
		</script>");
		}
					
	}
	else
	{
		echo ("<script language='javascript'>
		window.alert('Gagal, ID User, Username dan Password Lama Salah!')
		window.location.href='index.php#signin'
		</script>");
	}
}
?>