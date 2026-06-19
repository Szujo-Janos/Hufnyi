<?php
ob_start();
include("cron_export_all.php");
$filename = "napi-mentes/hufnyi/hufnyi-".date("Y-m-d_H-i",time()).".csv";
$Content = $csv_output;
$handle = fopen($filename, 'x+');
fwrite($handle, $Content);
fclose($handle);
exit;
ob_end_flush();
?>