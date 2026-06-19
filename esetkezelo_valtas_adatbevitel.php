<? ob_start();
include("inc.php");
require("auth.php");
include("kapcsolat.php");
$esetkezelo = $_SESSION['felhasznalonev'];
$intezmeny_id = $_SESSION['intezmeny_id'];

$esetsql = "INSERT INTO `esetkezelok` (`id`, `esetkezelo`, `esetkezelo_regi`, `intezmeny_id`) VALUES ('$_POST[id]', '$_SESSION[felhasznalonev]', '$_POST[esetkezelo_regi]', '$intezmeny_id')";

if (!mysql_query($esetsql))
  {
  die('HIBA: ' . mysql_error());
  }

$esethufnyi = "UPDATE hufnyi SET esetkezelo ='$_SESSION[felhasznalonev]' WHERE id = '$_POST[id]'";


if (!mysql_query($esethufnyi))
  {
  die('HIBA: ' . mysql_error());
  }

echo $header . "<div class='centered' id='my-timer'>Köszönöm, a feldolgozás <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 1; szerkeszt.php?id=".$_POST[id]."");
mysql_close();
?>
<? ob_end_flush(); ?>