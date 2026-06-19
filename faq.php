<? ob_start();
include("inc.php"); ?><? require("auth.php"); ?>
<? 
	include("kapcsolat.php");
	$sqlfaq="INSERT INTO faq (`esetkezelo`, `kerdes`, `frissites_datum`) VALUES ('$_POST[felhasznalo] ' , '$_POST[kerdes]', CURRENT_TIMESTAMP)";

if (!mysql_query($sqlfaq))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm.</div>";
header("refresh: 2; segitseg.php");

mysql_close();
?>
<? ob_end_flush(); ?>