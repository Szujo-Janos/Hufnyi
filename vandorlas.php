<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
echo $header;
echo $bar;

$nev = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = $_GET[id]")) or die(mysql_error());

if ($_GET['teljes'] != 'igen') { $megnev = "csoportosítva megálló szerint"; $sql = "GROUP BY helyszin.hid"; } else { $megnev = "teljes lista"; }
	
print "<h1>Ügyfél vándorlás</h1>";
print "<h3>".$nev['vezeteknev']." ".$nev['keresztnev']." <small><i>[ ".$nev['szolgalat']." szolgálathoz tartozik ]</i></small> útvonala ( ".$megnev." )</h3>";
$id = $_GET['id'];

if ($_GET['teljes'] != 'igen') { print "<p align='left' class='noPrint'><input type=checkbox  onclick='window.location.assign(\"?id=".$id."&teljes=igen\")'/>Teljes lista</p></p>"; } else { print "<p align='left' class='noPrint'><input type=checkbox  onclick='window.location.assign(\"?id=".$id."&teljes=nem\")'/>Csoportosítva megálló szerint</p></p>"; }
print "<div class='kimutatas_no'>";
$lista = mysql_query("SELECT * FROM reszletek INNER JOIN helyszin ON reszletek.helyszin = helyszin.hid WHERE reszletek.id = '$_GET[id]' $sql ORDER BY reszletek.frissites_datum") or die(mysql_error());

while ($hely = mysql_fetch_array($lista)) {

$h = mysql_fetch_array(mysql_query("SELECT * FROM wsh_co_city WHERE wsh_co_city.cit_id = '$hely[cit_id]'")) or die(mysql_error());

if ($hely['adatbazis'] == 5) { $szolgalat = "1. szolgálat által ellátva"; }
if ($hely['adatbazis'] == 6) { $szolgalat = "2. szolgálat által ellátva"; }
if (($hely['adatbazis'] < 10) AND ($hely['adatbazis'] > 6)) { $szolgalat = "3. szolgálat által ellátva"; }


	$address = "Tatabánya";
	$coordinates = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($address) .'');
	$coordinates = json_decode($coordinates);
	$lat = $coordinates->results[0]->geometry->location->lat;
	$lng = $coordinates->results[0]->geometry->location->lng;
	//echo $lat."<br>";

 print $hely['frissites_datum']." | ".$szolgalat." - ".$h['cit_name'].", ".$hely['helyszin']."<br />";

}


print "</div><p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
include("footer.php");

?>