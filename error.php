<?
ob_start();
include("inc.php");
echo $header . "<div class='centered' id='my-timer'>HIBA AZ OLDALON!</div>";
header("refresh: 3; https://hufnyi.hu/index.php");
ob_end_flush();
?>