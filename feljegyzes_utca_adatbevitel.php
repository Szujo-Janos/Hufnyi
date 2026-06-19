<? ob_start();
include("inc.php");
require("auth.php");
include("kapcsolat.php");
$esetkezelo = $_SESSION['felhasznalonev'];
$intezmeny_id = $_SESSION['intezmeny_id'];
$f = strip_tags($_POST['feljegyzes']);
$esetsql = "INSERT INTO `feljegyzes_utca` (`esetkezelo`, `adatbazis`, `utvonal`, `frissites_datum`, `feljegyzes`, `intezmeny_id`) VALUES ('$_SESSION[felhasznalonev]', '$_POST[adatbazis]', '$_POST[utvonal]', CURRENT_TIMESTAMP, '$f', '$intezmeny_id')";

if (!mysql_query($esetsql))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 0; feljegyzes_utca.php?adatbazis=".$_POST['adatbazis']."");
mysql_close();
?>
<? ob_end_flush(); ?>