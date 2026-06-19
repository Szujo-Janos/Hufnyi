<?php
ob_start();
//require("auth.php");
include("kapcsolat.php");
$datum = date(Y-m-d);
$result = mysql_query("SHOW COLUMNS FROM hufnyi.teajarat");
$i = 0;
if (mysql_num_rows($result) > 0) {
while ($row = mysql_fetch_assoc($result)) {
$csv_output .= $row['Field']."; ";
$i++;
}
}
$csv_output .= "\n";

$values = mysql_query("SELECT * FROM hufnyi.teajarat WHERE DATE(frissites_datum) = DATE(NOW())");
while ($rowr = mysql_fetch_row($values)) {
for ($j=0;$j<$i;$j++) {
$csv_output .= $rowr[$j]."; ";
}
$csv_output .= "\n";
}

//$filename = $_GET[mikell]."_".date("Y-m-d_H-i",time());
//header("Content-type: application/vnd.ms-excel");
//header("Content-disposition: csv" . date("Y-m-d") . ".csv");
//header( "Content-disposition: filename=".$filename.".csv");
print $csv_output;
//exit;
ob_end_flush();
?>