<? 	
	require("auth.php");
	require("inc.php");
	require("admin.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	if ($_GET['hol'] == 5) $szolgalat = "Utcai szolgálat 1";
	if ($_GET['hol'] == 6) $szolgalat = "Utcai szolgálat 2";
	if ($_GET['hol'] == 7) $szolgalat = "Utcai szolgálat 3";
	if ($_GET['hol'] == 3) $szolgalat = "Nappali melegedõ";
	if ($_GET['hol'] == 2) $szolgalat = "Idõszakos férõhely";
	if ($_GET['hol'] == 99) $szolgalat = "Mindenben";
	print "<p align='center'><div class='kimutatas'>";
	print "<h1>Étkezés kimutatás</h1>";
	
	if (!ISSET($_GET[mikortol])) {

	print  "<form name='form1'><p><input type='text' name='mikortol' size='10' value='".date('Y-m-d')."'>-<input type='text' name='meddig' size='10' value='".date('Y-m-d')."'> melyik idõszak érdekel? <br>
Melyik szolgáltatásban keressük <select name='hol' size='1'>
        <option value='5'>Utca 1</option>
        <option value='6'>Utca 2</option>
        <option value='7'>Utca 3</option>
    <option value='99'>Összesen</option>
</select><input type='submit' name='ok' value='Ok'></p></form></div>";


	} else {

	$xx = 0;
	$xx = $xx + 1;
	include("adatbazis.php");
	$mikortol = $_GET[mikortol];
	$meddig = $_GET[meddig];
	$hol = $_GET[hol];
	if ($hol == '99') { $hol = ""; } else { $hol = "AND adatbazis = ".$_GET[hol].""; }

/*
$lista = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' AND adatbazis = '7' GROUP BY hufnyi.id") or die(mysql_error());
*/

$lista = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' $hol ORDER BY reszletek.frissites_datum") or die(mysql_error());

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND hufnyi.elhunyt = 'igen' AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' $hol GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$igenybevevok_elhunyt = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' $hol GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$igenybevevok = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND hufnyi.elhunyt = 'igen' AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' $hol");
			$query->execute();
			$query->store_result();
			$igenybevevok_elhunyt_ossz = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' $hol");
			$query->execute();
			$query->store_result();
			$igenybevevok_ossz = $query->num_rows;
/*
$lista = mysql_query(mysql_query("SELECT * FROM hufnyi INNER JOIN ".$_GET[csere]." ON hufnyi.id = ".$_GET[csere].".id WHERE  ".$_GET[csere].".frissites_datum BETWEEN '".$_GET[mikortol]."' AND '".$_GET[meddig]."' AND '".$_GET[mi]."='".$_GET[ertek]."' ORDER BY vezeteknev")) or die(mysql_error());
*/

print "<strong>Vizsgált idõszak: </strong>(".$mikortol." és ".$meddig." közötti) (".$szolgalat.")<br>";
print "</p><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p>";

if ($igenybevevok_elhunyt < 1) { $igenybevevok_elhunyt_ha = ". Nincs elhunyt ügyfél ezek közül."; } else { $igenybevevok_elhunyt_ha = ", közülük elhunyt <b>".$igenybevevok_elhunyt."</b> fõ igénybevétele összesen <b>".$igenybevevok_elhunyt_ossz."</b> alkalom volt."; }

print "Igénybevevõk összesen <b>".$igenybevevok."</b> fõ <b>".$igenybevevok_ossz."</b> alkalommal".$igenybevevok_elhunyt_ha."</div>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
?>
<div class='kimutatas_no'><b>Kimutatás részletezése: </b><a href="#" rel="toggle[rabbit]" class="noPrint" data-openimage="kepek/k/minus.png" data-closedimage="kepek/k/plus.png"><img src="kepek/k/plus.png" border="0" / align="absmiddle"></a><a href="javascript:animatedcollapse.hide('rabbit')"></a> <p></p>
<div id="rabbit"><table border="0" width="100%"><tr>
<?
	
	
if (!mysql_num_rows($lista) )
		{
//	echo $header . "Nem volt senki aznap.";
	print "Nem volt senki azon idõszakban.";
		}
	else
		{
	while($l = mysql_fetch_array( $lista  )) {

	
?>
<?
			if ($l['adatbazis'] == 1) $szolg = "Teajárat 1";
			if ($l['adatbazis'] == 2) $szolg = "Ügyfélfogadás";
			if ($l['adatbazis'] == 3) $szolg = "Nappali melegedõ";
			if ($l['adatbazis'] == 4) $szolg = "Idõszakos férõhely";
			if ($l['adatbazis'] == 5) $szolg = "Utcai szolgálat 1";
			if ($l['adatbazis'] == 6) $szolg = "Utcai szolgálat 2";
			if ($l['adatbazis'] == 7) $szolg = "Utcai szolgálat 3";
			if ($l['adatbazis'] == 8) $szolg = "Teajárat 2";
			if ($l['adatbazis'] == 9) $szolg = "Munkaügyi tanácsadás";
			if ($l['adatbazis'] == 10) $szolg = "Krízisügyelet";
			$tajszam = substr($l['tajszam'],0,3)." ".substr($l['tajszam'],3,3)." ".substr($l['tajszam'],6,3);
			if (empty($l['tajszam'])) { $l['tajszam'] = "<font color=red>N/A</font>";
			} elseif ((strlen($l['tajszam'])<9) OR ($l['tajszam']==='123456789')) { $l['tajszam']= "<font color=red>HIBÁS TAJ</font>";
			} else { $l['tajszam'] = substr($l['tajszam'],0,3)."***".substr($l['tajszam'],6,9);
			}

$datum = substr($l['frissites_datum'],0, 10);

				$i ++;
   				if ($i<=6)
   				{
		print "<td width='15%'><a title='".$l['vezeteknev']." ".$l['keresztnev']."\nTAJ: ".$tajszam."'><div>Ügyfél azonosító: <b>USZ/".$l['id']."</b><br>";
//		print "Megjelent: <b>".$datum."</b><br>";
		print "TAJ száma: <b>".$l['tajszam']."</b><br>";
//		print "Szolg.: <i>".$szolg."</i><br>";
		print "Ügyfél neve: <b>".substr($l['vezeteknev'],0, 3)."** ".substr($l['keresztnev'],0, 3)."**</b><br>";
//		print "Sorszám: <b>#".$xx++." </b><br>";
		print "----------------------------</div></td></a>";
						} else {
		echo '</tr><tr>';
		print "<td width='15%'><a title='".$l['vezeteknev']." ".$l['keresztnev']."\nTAJ: ".$tajszam."'><div>Ügyfél azonosító: <b>USZ/".$l['id']."</b><br>";
//		print "Megjelent: <b>".$datum."</b><br>";
		print "TAJ száma: <b>".$l['tajszam']."</b><br>";
//		print "Szolg.: <i>".$szolg."</i><br>";
		print "Ügyfél neve: <b>".substr($l['vezeteknev'],0, 3)."** ".substr($l['keresztnev'],0, 3)."**</b><br>";
//		print "Sorszám: <b>#".$xx++." </b><br>";
		print "----------------------------</div></td></a>";
		$i = 1;
		
																														}}	}	
echo '</tr></table>';
print "</div></div></font>";
print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";

$lista_fo = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE (reszletek.melegites = 'igen' OR reszletek.ugyintezes = 'igen') AND reszletek.frissites_datum BETWEEN '$mikortol' AND '$meddig' $hol GROUP BY hufnyi.id") or die(mysql_error());

$ua = 1;

while($lf = mysql_fetch_array( $lista_fo  )) {
				
				$is ++;
   				if ($is<=3)
   				{
		print "<td width='33%'>".$ua++.". <b>USZ/".$lf['id']."</b> | ".$lf['vezeteknev']." ".$lf['keresztnev']."</div></td>";
				} else {
		echo '</tr><tr>';
		print "<td width='33%'>".$ua++.". <b>USZ/".$lf['id']."</b> | ".$lf['vezeteknev']." ".$lf['keresztnev']."</div></td>";
		$is=1;
					}	}
		echo '</tr></table>';
print "</div></div></font>";
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
print "</div><p></p>";
}
include("footer.php"); ?>