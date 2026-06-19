<? ob_start();
require("auth.php");
include("inc.php");

if (ISSET($_GET['melyiknap'])) { $ma = $_GET['melyiknap']; } else { $ma = date('Y-m-d'); }
	
	$esetkezelo = $_SESSION['felhasznalonev'];
	$intezmeny_id = $_SESSION['intezmeny_id'];
include("kapcsolat.php");

$queryxxx = "SELECT * FROM `$_GET[csere]` WHERE id = '$_GET[id]' AND frissites_datum='$ma'";
$resultxxx = mysql_query($queryxxx) or die(mysql_error());
$data = mysql_query("SELECT * FROM hufnyi WHERE id = ".$_GET[id]."");
$hufnyi = mysql_fetch_array($data);

if (($_GET['adatbazis'] == '3') OR ($_GET['adatbazis'] == '4')) {
if (empty($hufnyi['tajszam']) OR ($hufnyi['tajszam']==='123456789') OR (empty($hufnyi['anyja_vezeteknev']))) {
echo $header . "<div class='centered' id='my-timer'>Nincs meg minden szükséges adat!</div>";
header("refresh: 2; index.php?adatbazis=$_GET[adatbazis]");
exit;
} }
//header("refresh: 0; ".$_SERVER['HTTP_REFERER']."");
//} else {


if (mysql_num_rows($resultxxx) )
{
    echo $header . "<div class='centered' id='my-timer'><i class='icon-warning'></i> A tag már szerepel a listán!</div>";
	//header("refresh: 2; $url");
	if ($_GET['adatbazis'] == '4') header("refresh: 2; index.php?adatbazis=$_GET[adatbazis]&melyiknap=$_GET[melyiknap]&adatbazis=$_GET[adatbazis]");
	else header("refresh: 2; index.php?adatbazis=$_GET[adatbazis]");
	
}
else
{
/// DÁTUM CSERE!!!

	$adatlekeres = "INSERT INTO `$_GET[csere]` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `adatbazis`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$esetkezelo', '$_GET[adatbazis]', '$intezmeny_id' );"; 
	$data = mysql_query($adatlekeres);
	echo $header . "<div class='centered' id='my-timer'><i class='icon-ok-circle'></i> Köszönöm, az adatok feldolgozása <b id='show-time'>2</b> másodpercen belül megtörténik</div>";
	header("refresh: 1; index.php?adatbazis=$_GET[adatbazis]&melyiknap=$ma");	
	//header("refresh: 1; ".$_SERVER['HTTP_REFERER'].""); 

} 

?>
<? ob_end_flush(); ?>