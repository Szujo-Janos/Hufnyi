<?
session_start();
if(!session_is_registered(myusername)) { 
header("location:belepes.php");
exit;
}
if(session_is_registered(kozter)) {
header("location:kilepes.php");
exit;
}

?>
<?php
$url=$_SERVER['REQUEST_URI'];
header("Refresh: 899; URL=$url"); 
?>