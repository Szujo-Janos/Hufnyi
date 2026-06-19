<? ob_start();
include("inc.php");
require("auth.php");
include("kapcsolat.php");
$esetkezelo = $_SESSION['felhasznalonev'];
$intezmeny_id = $_SESSION['intezmeny_id'];
$e = strip_tags($_POST[eddigi_gondozas_mi_tortent]);
$d = strip_tags($_POST[eddigi_gondozas_eredmenye]);
$j = strip_tags($_POST[jelenlegi_gondozas_terv]);
$esetsql = "INSERT INTO `esetkezeles` (`id`, `frissites_datum`, `eddigi_gondozas_mi_tortent`, `eddigi_gondozas_eredmenye`, `jelenlegi_gondozas_terv`, `esetkezelo`, `adatbazis`, `intezmeny_id`) VALUES ('$_POST[id]', CURRENT_TIMESTAMP, '$e', '$d', '$j', '$_SESSION[felhasznalonev]', '$_POST[adatbazis]', '$intezmeny_id')";

if (!mysql_query($esetsql))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, <strong>".$_POST[ugyfel_neve]."</strong> feldolgozása <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 2; esetkezeles.php?adatbazis=".$_POST['adatbazis']."&id=".$_POST[id]."");
mysql_close();
?>
<? ob_end_flush(); ?>