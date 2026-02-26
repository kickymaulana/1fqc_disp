<?php
	 session_name("fqc1_session");
	 session_start();

		unset($_SESSION['model_fqc']);
		//$_SESSION['model_fqc'] = $_POST['model2'];
		header("location:main.php");

	//echo $_SESSION['model_fqc'];
?>