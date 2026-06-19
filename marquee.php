<?
$xyz = mysql_query("select * from `uzenetek` where `aktiv` = 'igen'") or die(mysql_error());
$hufnyi = mysql_fetch_assoc( $xyz );
////
print $hufnyi['uzenet'];
////
////
$uz_modosit= "INSERT INTO `uzenet_olvasva` (`uz_id`, `esetkezelo`) VALUES ('$hufnyi[id]', '$esetkezelo');"; 
$data_uz = mysql_query($uz_modosit);
?>