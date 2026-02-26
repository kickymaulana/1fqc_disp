<?php
session_name("fqc1_session");
session_start();

$q = $_GET['q'];

$con = mysql_connect('192.168.87.66','alTernaTe','alternative');
if (!$con) {
    die('Could not connect: ' . mysql_error($con));
}

mysql_select_db("db_produksi_all_3",$con);

$sql="SELECT * FROM tb_spec_fqc1 WHERE customer = '".$q."' and st=0";

$result = mysql_query($sql,$con);
//echo $sql;
echo "<select name='model2'>";
while($row = mysql_fetch_array($result)) {

    echo  "<option value='".$row['id']."'>".$row['model']." (".$row['spesifikasi'].") - ".$row['warna_base']."</td>";

}
echo "</select>";

mysql_close($con);
?>