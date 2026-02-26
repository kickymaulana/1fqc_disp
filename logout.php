<?php
//function start lagi
session_name("fqc1_session");
ini_set('session.cookie_lifetime', 0);
session_start();

//cek apakah session terdaftar
if(session_is_registered('user')){

//session terdaftar, saatnya logout
session_unset();
session_destroy();
header("Location: index.php");
}
else
{
//variabel session salah, user tidak seharusnya ada dihalaman ini. Kembalikan ke login
header("Location: index.php");
}
?>