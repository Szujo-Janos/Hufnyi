<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");
include("admin.php");

$ii = 1;
$iii = 1;
$iiii = 1;
$iiiii= 1;
$iiiiii = 1;
print "<p align='center'><div class='kimutatas'>";
print "<h1>Ügyfél anomáliák</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
/////////////////////////////////////////////////////////////
print "<p align='center'><div class='kimutatas_no'>";
print "<font color=red><p><u><b>Azonos tajszámú ügyfelek:</b></u></font></p>";
$sql = mysql_query("select * from hufnyi group by (tajszam) having count(tajszam)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tajszam = '".$hufnyi['tajszam']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

if (empty($hufnyi['tajszam'])) { $hufnyi['tajszam'] = "<font color=red>N/A</font>";
} elseif ((strlen($hufnyi['tajszam'])<9) OR ($hufnyi['tajszam']==='123456789')) { $hufnyi['tajszam']= "<font color=red>HIBÁS TAJ</font>"; }

				$i ++;
   				if ($i<=6)
   				{
print "<td width='15%'>";
print $ii++.".  [".$hufnyi['tajszam']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print $ii++.".  [".$hufnyi['tajszam']."] | <b>".$rows."db</b><br>";
print "</td>";
				$i = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
print "<p align='center'><div class='kimutatas_no'>";
print "<font color=red><p><u><b>Azonos igazolványszámú ügyfelek:</b></u></font></p>";
$sql = mysql_query("select * from hufnyi group by (hajlektalan_ig) having count(hajlektalan_ig)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE hajlektalan_ig = '".$hufnyi['hajlektalan_ig']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

if (empty($hufnyi['hajlektalan_ig'])) $hufnyi['hajlektalan_ig'] = "<font color=red>N/A</font>";

				$ic ++;
   				if ($ic<=6)
   				{
print "<td width='15%'>";
print $iiiiii++.".  [".$hufnyi['hajlektalan_ig']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print $iiiiii++.".  [".$hufnyi['hajlektalan_ig']."] | <b>".$rows."db</b><br>";
print "</td>";
				$ic = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
print "<p align='center'><div class='kimutatas_no'>";
print "<p><u><b>Azonos regisztrációs dátumú ügyfelek:</b></u></p>";
$sql = mysql_query("select * from hufnyi group by (regisztracio_ideje) having count(regisztracio_ideje)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE regisztracio_ideje = '".$hufnyi['regisztracio_ideje']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

				$iy ++;
   				if ($iy<=6)
   				{
print "<td width='15%'>";
//print $iii.". <b>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['regisztracio_ideje']."] | <b>".$rows."db</b><br>";
//$iii++;
print $iii++.". [".$hufnyi['regisztracio_ideje']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print $iii++.". [".$hufnyi['regisztracio_ideje']."] | <b>".$rows."db</b><br>";
print "</td>";
				$iy = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
print "<p align='center'><div class='kimutatas_no'>";
print "<p><u><b>Azonos anyja nevû ügyfelek:</b></u></p>";
$sql = mysql_query("select * from hufnyi group by (anyja_vezeteknev) having count(anyja_vezeteknev)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE anyja_vezeteknev = '".$hufnyi['anyja_vezeteknev']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

				$iss ++;
   				if ($iss<=6)
   				{
print "<td width='15%'>";
//print $iii.". <b>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['regisztracio_ideje']."] | <b>".$rows."db</b><br>";
//$iii++;
print $iiiii++.". [".$hufnyi['anyja_vezeteknev']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print $iiiii++.". [".$hufnyi['anyja_vezeteknev']."] | <b>".$rows."db</b><br>";
print "</td>";
				$iss = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
print "<p align='center'><div class='kimutatas_no'>";
print "<p><u><b>Azonos idõben született ügyfelek:</b></u></p>";
$sql = mysql_query("select * from hufnyi group by (szul_ido) having count(szul_ido)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szul_ido = '".$hufnyi['szul_ido']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
				$ixx ++;
   				if ($ixx<=6)
   				{
print "<td width='15%'>";
print $iiii++.".  [".$hufnyi['szul_ido']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print $iiii++.".  [".$hufnyi['szul_ido']."] | <b>".$rows."db</b><br>";
print "</td>";
				$ixx = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
print "<p></p>";
include("footer.php");
?>