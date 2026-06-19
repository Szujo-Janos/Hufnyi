<? ob_start();?>
<?
require("auth.php");
include("inc.php");
include("kapcsolat.php");
include("adatbazis.php");

/////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ
if ($_GET['adatbazis'] == '4') { $ma = $_GET['melyiknap']; } else { $ma = date('y-m-d'); }

//$ma = date('Y-m-d');

if (ISSET($_GET['mind'])) {

$torol = "DELETE FROM ".$csere." WHERE id = '".$_GET[id]."' AND frissites_datum = '".$ma."' AND adatbazis = '".$_GET[adatbazis]."' LIMIT 1";
$torolx = "DELETE FROM reszletek WHERE id = '".$_GET[id]."' AND frissites_datum = '".$ma."' AND adatbazis = '".$_GET[adatbazis]."' LIMIT 1";

$data = mysql_query($torol);
$datax = mysql_query($torolx);

} else {

$torol = "DELETE FROM ".$csere." WHERE id = '".$_GET[id]."' AND frissites_datum = '".$ma."' AND adatbazis = '".$_GET[adatbazis]."' LIMIT 1";

$data = mysql_query($torol);

}

echo $header . "<div class='centered' id='my-timer'><i class='icon-ok-circle'></i> Köszönöm, az adatokat véglegesen töröltem az egész adatbázisból.</div>";
header("refresh: 1; ".$_SERVER['HTTP_REFERER']."");
//header("refresh: 1; index.php?adatbazis=$_GET[adatbazis]");
?>
<? ob_end_flush();?>