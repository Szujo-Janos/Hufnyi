<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");


print "<p><b>Azonos tajszámú ügyfelek:</b></p>";
$sql = mysql_query("select * from hufnyi group by (tajszam) having count(tajszam)>1") or die(mysql_error());



while($hufnyi = mysql_fetch_array( $sql )) {

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tajszam = '".$hufnyi['tajszam']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

print "<b>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['tajszam']."] | <b>".$rows."db</b><br>";
}


include("footer.php");
?>