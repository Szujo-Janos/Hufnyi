<?
require("auth.php");
include("inc.php");
print $header;
//print $bar;

if (!ISSET($_GET['id'])) {
die("Nana!");
}


$toroltfajl = mysql_fetch_array(mysql_query("SELECT * FROM upload_files WHERE hid = ".$_GET[id]." AND intezmeny_id = ".$intezmeny_id." AND esetkezelo = '".$esetkezelo."'"));


if ($toroltfajl['esetkezelo'] != $esetkezelo) { 

echo $header . "<div class='centered' id='my-timer'> Nem törölheted, mert ".$toroltfajl['esetkezelo']." töltötte fel. Csak a saját feltöltéseket lehet kezelni. </div>"; 
header("refresh: 5; kep_fajl.php?id=".$_GET['id']."&adatbazis=".$_GET['adatbazis']."");
exit;

} else {

unlink($toroltfajl['file']);

$faljtorol = mysql_query("DELETE FROM upload_files WHERE id = $_GET[fajl] AND intezmeny_id = ".$intezmeny_id." AND esetkezelo = '".$esetkezelo."' ");
mysql_fetch_array($fajltorol);

echo $header . "<div class='centered' id='my-timer'>Törlés folyamatban... <i class='icon-spin3 animate-spin'></i></div>"; 
header("refresh: 1; kep_fajl.php?id=".$_GET['id']."&adatbazis=".$_GET['adatbazis']."");
}

mysql_close();

?>