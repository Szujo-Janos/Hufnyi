<? ob_start();?>
<?
include("inc.php");
include("kapcsolat.php");
if (($_GET[adatbazis]) == 1) {
    $csere = "teajarat";
} elseif (($_GET[adatbazis]) == 2) {
    $csere = "ugyfelfogadas";
} elseif (($_GET[adatbazis]) == 3) {
    $csere = "nappali_melegedo";
} elseif (($_GET[adatbazis]) == 4) {
    $csere = "idoszakos";
} elseif (($_GET[adatbazis]) == 5) {
    $csere = "gondozo_1";
} elseif (($_GET[adatbazis]) == 6) {
    $csere = "gondozo_2";
} elseif (($_GET[adatbazis]) == 7) {
    $csere = "gondozo_3";
} elseif (($_GET[adatbazis]) == 8) {
    $csere = "teajarat_2";
}

		if (ISSET($_GET[eid])) {

$ma = date('Y-m-d');
$torol = "DELETE FROM esetkezeles WHERE MD5(`eid`) = '".$_GET['eid']."'";
$data = mysql_query($torol);
echo $header . "<div class='centered' id='my-timer'>Köszönöm, az esetkezelést véglegesen töröltem.</div>";
header("refresh: 1; ".$_SERVER['HTTP_REFERER']."");

		} elseif (ISSET($_GET[fid])) {
$ma = date('Y-m-d');
$torol = "DELETE FROM feljegyzes WHERE MD5(`fid`) = '".$_GET[fid]."'";
$data = mysql_query($torol);
echo $header . "<div class='centered' id='my-timer'>Köszönöm, a feljegyzést véglegesen töröltem.</div>";
header("refresh: 1; ".$_SERVER['HTTP_REFERER']."");

		} elseif (ISSET($_GET[ufid])) {
$ma = date('Y-m-d');
$torol = "DELETE FROM feljegyzes_utca WHERE MD5(`ufid`) = '".$_GET[ufid]."'";
$data = mysql_query($torol);
echo $header . "<div class='centered' id='my-timer'>Köszönöm, a feljegyzést véglegesen töröltem.</div>";
header("refresh: 1; ".$_SERVER['HTTP_REFERER']."");
		} else {
		header("refresh: 1; ".$_SERVER['HTTP_REFERER'].""); }
?>
<? ob_end_flush();?>