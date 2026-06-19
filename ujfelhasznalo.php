<? ob_start();  

require("auth.php");
require("inc.php");
require("admin.php");
include("kapcsolat.php");

$esetkezelo = $_SESSION['felhasznalonev'];
$intezmeny_id = $_SESSION['intezmeny_id'];
$szint = $_POST['szint'];
$aktiv = $_POST['aktiv'];

if (ISSET($_POST['felhasznalo'])) {
	if ($_POST['felhasznalo']==='uj'){
	
		$f = $_POST['felhasznalonev_vezeteknev'];
		$v = $_POST['felhasznalonev_keresztnev'];
	if ((empty($f))OR(empty($v))) {
		echo $header . "<div class='centered' id='my-timer'>Nem lehet üres a mezõ!</div>";
		header("refresh: 3; javascript:history.back()");
		exit;
									}
$username = $_POST['felhasznalonev_vezeteknev']." ".$_POST['felhasznalonev_keresztnev'];
$pw = md5(time());
$password = substr($_POST['felhasznalonev_vezeteknev'],0,1).substr($_POST['felhasznalonev_keresztnev'],0,1).(substr($pw,0,6));


	$ujfelhasznalo = "INSERT INTO `members` (`username`, `password`, `szint`, `aktiv`, `intezmeny_id`) VALUES ('$username', '$password', '$szint', '$aktiv', '$intezmeny_id' );"; 
	mysql_query($ujfelhasznalo);

//	header("refresh: 1; ".$_SERVER['HTTP_REFERER']."");

print $header;
print "<div class='centered' id='my-timer'>";
print "<h2 align='center'>".$baseurl." </h2>";
print "Felhasználónév:<br><h2>".$username."</h2>";
print "Jelszó:<br><h2>".$password."</h2>";
print "<h2 align='center' class='noPrint'>".$vissza." ".$nyomtat." </h2>";
print "</div>";

} }

if (ISSET($_POST['szervezet'])) {
	if ($_POST['szervezet']!='uj'){
	
$sql_modosit="UPDATE szervezet SET intezmeny_neve='$_POST[intezmeny_neve]', intezmeny_felelos_szemely='$_POST[intezmeny_felelos_szemely]', intezmeny_cit_id='$_POST[intezmeny_cit_id]', intezmeny_cty_id='$_POST[intezmeny_cty_id]', intezmeny_cim='$_POST[intezmeny_cim]', szervezet_neve='$_POST[szervezet_neve]', szervezet_felelos_szemely='$_POST[szervezet_felelos_szemely]', szervezet_cit_id='$_POST[szervezet_cit_id]', szervezet_cty_id='$_POST[szervezet_cty_id]', szervezet_cim='$_POST[szervezet_cim]' WHERE intezmeny_id=".$intezmeny_id."";

if (!mysql_query($sql_modosit))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, a szervezet módosítása <b id='show-time'>4</b> másodpercen belül befejezõdik</div>";
header("refresh: 2; javascript:history.back()");


	} }
	
mysql_close();
ob_end_flush(); ?>