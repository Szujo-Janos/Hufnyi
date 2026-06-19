<?php
ob_start();
include("cron_export.php");
$filename = "napi-mentes/".$_GET[mikell]."/".$_GET[mikell]."-".date("Y-m-d_H-i",time()).".csv";
$Content = $csv_output;
$handle = fopen($filename, 'x+');
fwrite($handle, $Content);
fclose($handle);
exit;
ob_end_flush();
?>