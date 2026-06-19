<?
session_start();
if(!session_is_registered(myusername)) { 
header("location:belepes.php");
exit;
}

?>