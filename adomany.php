<?

require("auth.php");
require("inc.php");
echo $header;
echo $bar;

$telephely = $_GET['telephely'];
$beki = $_GET['beki'];

if (($szint<4) AND (!ISSET ($_GET['id']))) { print "<div class='centered' id='my-timer'><i class='icon-warning'></i> <b>Hozzáférés korlátozva!</b></div>";
header("refresh: 3; index.php");
exit;
}

/*
if (!ISSET($telephely)) {
print '<form><select name="telephely" size="1"><option value="1">Gál ltp. iroda</option><option value="2">Konténer</option></select><select name="beki" size="1"><option value="ki">Áru kiadása</option><option value="be">Áru bevételezése</option></select><input type="submit" name="mehet" value="OK"></form>';
exit;
}
*/
$szam = 1;

if (ISSET($_POST['bevet'])) {

		if (($_POST['telephely']=='0') OR ($_POST['mennyiseg']=='Mennyiség')) {
		print "<div class='centered' id='my-timer'><b>Nincs telephely / mennyiség megadva!</b></div>";
		header("refresh: 2; adomany.php");
		exit; }
$sql="INSERT INTO raktarkeszlet (`termek_kod`, `esetkezelo`, `frissites_datum`, `mennyiseg`, `telephely`, `beki`) VALUES ('$_POST[termek]' , '$_POST[esetkezelo]' , CURRENT_DATE(), '$_POST[mennyiseg]', '$_POST[telephely]', 'be')";
if (!mysql_query($sql))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, a <strong>raktárkészlet</strong> feldolgozása <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 0; adomany.php");
exit;
} elseif (ISSET($_POST['kivet'])) {

		if (($_POST['telephely']=='0') OR ($_POST['mennyiseg']=='Mennyiség')) {
		print "<div class='centered' id='my-timer'><b>Nincs telephely / mennyiség megadva!</b></div>";
		header("refresh: 3; adomany.php");
		exit; }
		
if (ISSET($_GET['id'])) { 
$sql="INSERT INTO raktarkeszlet (`celszemely`, `termek_kod`, `esetkezelo`, `frissites_datum`, `mennyiseg`, `telephely`, `beki`, `adatbazis`) VALUES ('$_POST[id]', '$_POST[termek]' , '$_POST[esetkezelo]' , CURRENT_DATE(), '$_POST[mennyiseg]', '$_POST[telephely]', 'ki', '$_POST[adatbazis]')";
if (!mysql_query($sql))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, a <strong>raktárkészlet</strong> feldolgozása <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 0; esetkezeles.php?id=".$_POST['id']."&adatbazis=".$_POST['adatbazis']."");
exit;
} else {
$sql="INSERT INTO raktarkeszlet (`termek_kod`, `esetkezelo`, `frissites_datum`, `mennyiseg`, `telephely`, `beki`) VALUES ('$_POST[termek]' , '$_POST[esetkezelo]' , CURRENT_DATE(), '$_POST[mennyiseg]', '$_POST[telephely]', 'ki')";
}
if (!mysql_query($sql))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, a <strong>raktárkészlet</strong> feldolgozása <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 0; adomany.php");
exit;
} else {

///// görbe

/////
print '<form name="bevet" method="post">';
print "<p align='center' class='noPrint'><div class='kimutatas'>";
print "<h1 align='center'>Raktárkészlet nyilvántartás</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i></div>";
// 	print '<img src="adomany_gorbe.php?telephely=1" border="1"></p>';
//	print '<img src="adomany_gorbe.php?telephely=2" border="1"></p>';
print "<p class='noPrint' align='center'><div class='kimutatas_no'>";
				if (ISSET($_GET['id'])) { 
				$szemely = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id=".$_GET['id'].""));
				print "Áru kiadása <b>".$szemely['vezeteknev']." ".$szemely['keresztnev']."</b> részére.</p>"; 
				}

$sql = "SELECT * FROM raktar_termek ORDER BY kategoria, termek ASC";
	
	
	$city_data = mysql_query($sql) or die(mysql_error());
	print "<select name='termek' size='1'>";
	while($termek = mysql_fetch_array( $city_data )) { 
		$result = mysql_query("SELECT SUM(mennyiseg) AS bevet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termek[id]." AND beki = 'be'"); 
		$row = mysql_fetch_assoc($result); 
		$bevet = $row['bevet'];
		////
		$result = mysql_query("SELECT SUM(mennyiseg) AS kivet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termek[id]." AND beki = 'ki'"); 
		$row = mysql_fetch_assoc($result); 
		$kivet = $row['kivet'];
		///
		$total = ($bevet-$kivet)."db";
		if ($total < 1) $total = "nincs készleten";
		
//echo $rows

	
    print "<option ".$selected." value='".$termek['id']."'>".$termek['termek']." - (".$total.")</option>";
						}
	print "</select>";
	?>
	<input type="text" name="mennyiseg" onclick="this.value='';" onfocus="this.select()" onblur="this.value=!this.value?'Mennyiség':this.value;" value="Mennyiség" / size="7">
	<? print '<select name="telephely" size="1">
    <option value="0">-- Honnan/Hova --</option>
    <option value="1">Gál ltp. iroda</option>
    <option value="2">Konténer</option>
	<option value="3">Raktár</option>
	</select>';
	print '<input type="hidden" name="esetkezelo" value="'.$_SESSION[felhasznalonev].'">';

	
	
	if (ISSET($_GET['id'])) { 
	print '<input type="hidden" name="id" value="'.$_GET[id].'">';
	print '<input type="hidden" name="adatbazis" value="'.$_GET[adatbazis].'">';
	print '<input type="submit" name="kivet" value="Áru átadása '.$szemely["vezeteknev"].' '.$szemely["keresztnev"].' részére"></form></p>';
	} else {
	print '<input type="submit" name="bevet" value="Áru felvitele a raktárba"><input type="submit" name="kivet" value="Áru kivétele a raktárból"></form></p>';
	}
	print "</div></p>";
	print "<p align='center'><div class='kimutatas'>";
	print '<img src="adomany_gorbe.php?telephely=1"  border="1"> ';
	print '<img src="adomany_gorbe.php?telephely=2"  border="1"> ';
	print '<img src="adomany_gorbe.php?telephely=3"  border="1"></p>';
	
/// }
//print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p>";
print "<p></p>";
//print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
print "<p align='center'><div class='kimutatas_no'>";
print "<h1>Készlet lista</h1>";
print "<h2>Élelmiszer</h2>";
print "<table border='0' width='100%'><tr>";
$sql_termek = mysql_query("SELECT * FROM raktar_termek WHERE kategoria = '1' ORDER BY id");
while($termeklista = mysql_fetch_array($sql_termek)) {
		$result = mysql_query("SELECT SUM(mennyiseg) AS bevet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'be'"); 
		$row = mysql_fetch_assoc($result); 
		$bevet = $row['bevet'];
		////
		$result = mysql_query("SELECT SUM(mennyiseg) AS kivet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'ki'"); 
		$row = mysql_fetch_assoc($result); 
		$kivet = $row['kivet'];
		///
		$total = ($bevet-$kivet);
		if ($total < 1) $total = "<font color='red'>Nincs</font>";
		else $total = "<u>".$total."</u>";
$iz ++;
   				if ($iz<=3)
   				{
print "<td width='30%'>".$szam++.". <b>".$termeklista['termek']."</b> | ".$total."</td>";
				} else {
echo '</tr><tr>';
print "<td width='30%'>".$szam++.". <b>".$termeklista['termek']."</b> | ".$total."</td>";
$iz = 1;
						} 
}
print "</table>";
print "<p></p>";
print "<h2>Non food</h2>";
print "<table border='0' width='100%'><tr>";
$sql_termek = mysql_query("SELECT * FROM raktar_termek WHERE kategoria = 2 ORDER BY id");
while($termeklista = mysql_fetch_array($sql_termek)) {
		$result = mysql_query("SELECT SUM(mennyiseg) AS bevet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'be'"); 
		$row = mysql_fetch_assoc($result); 
		$bevet = $row['bevet'];
		////
		$result = mysql_query("SELECT SUM(mennyiseg) AS kivet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'ki'"); 
		$row = mysql_fetch_assoc($result); 
		$kivet = $row['kivet'];
		///
		$total = ($bevet-$kivet);
		if ($total < 1) $total = "<font color='red'>Nincs</font>";
		else $total = "<u>".$total."</u>";
$izx ++;
   				if ($izx<=3)
   				{
print "<td width='30%'>".$szam++.". <b>".$termeklista['termek']."</b> | ".$total."</td>";
				} else {
echo '</tr><tr>';
print "<td width='30%'>".$szam++.". <b>".$termeklista['termek']."</b> | ".$total."</td>";
$izx = 1;
						} 
}
print "</table>";
print "<p></p>";
//print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
print "</div><p></p>";
//print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
}
?>
<p class='noPrint'><a href="#" rel="toggle[rabbit]" data-openimage="kepek/k/plus.png" data-closedimage="kepek/k/minus.png"><img src="kepek/k/minus.png" border="0" / align="absmiddle"></a><a href="javascript:animatedcollapse.show('rabbit')"></a></p><div id="rabbit">
<?
$szamm = 1;
//// szint

if($_SESSION['szint']==9) {
print "<p class='pagebreak' align='center'><div class='kimutatas_no'>";
print "<h1>Készlet mozgás</h1>";
print "<table border='0' width='100%'><tr>";
$sql_termekk = mysql_query("SELECT * FROM raktar_termek INNER JOIN raktarkeszlet ON raktar_termek.id=raktarkeszlet.termek_kod ORDER BY raktarkeszlet.frissites_datum");
while($termeklistak = mysql_fetch_array($sql_termekk)) {
if ($termeklistak['beki']=='be') { $beki='<img src="kepek/be.png" border="0" width="10" align="absmiddle" title="Bejövõ termék">';
} else { $beki='<img src="kepek/ki.png" border="0" width="10" align="absmiddle" title="Kimenõ termék">'; }
if ($termeklistak['telephely']=='1') { $telephely = "Gál ltp. iroda"; }
if ($termeklistak['telephely']=='2') { $telephely = "Konténer"; }
if ($termeklistak['telephely']=='3') { $telephely = "Raktár"; }
/*
		$result = mysql_query("SELECT SUM(mennyiseg) AS bevet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'be'"); 
		$row = mysql_fetch_assoc($result); 
		$bevet = $row['bevet'];
		////
		$result = mysql_query("SELECT SUM(mennyiseg) AS kivet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'ki'"); 
		$row = mysql_fetch_assoc($result); 
		$kivet = $row['kivet'];
		///
		$total = ($bevet-$kivet)." db";
		if ($total < 1) $total = "<font color='red'>Nincs</font>";
		else $total = "<u>".$total."</u>";
*/
$iy ++;
$cel = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = ".$termeklistak[celszemely]." LIMIT 1"));
if ($termeklistak['celszemely'] != 0) { $celszemely = ' <img src="kepek/ki.png" border="0" width="10" align="absmiddle" title="Kimenõ termék"> '.$cel['vezeteknev']." ".$cel['keresztnev']; } else { $celszemely = ""; }
   				if ($iy<=2)
   				{
print "<td width='50%'>".$szamm++.". <b>".$termeklistak['frissites_datum']."</b> | ".$termeklistak['termek']." | <b>".$termeklistak['mennyiseg']." db</b> | ".$telephely." ".$beki." <i>(".$termeklistak['esetkezelo'].")</i>".$celszemely."</td>";
				} else {
echo '</tr><tr>';
print "<td width='50%'>".$szamm++.". <b>".$termeklistak['frissites_datum']."</b> | ".$termeklistak['termek']." | <b>".$termeklistak['mennyiseg']." db</b> | ".$telephely." ".$beki." <i>(".$termeklistak['esetkezelo'].")</i>".$celszemely."</td>";
$iy = 1;
						} 
}
print "</table>";
print "<p></p>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p>";
print "</div></div><p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
}

else {

if($_SESSION['szint']!=9) {
print "<p class='pagebreak' align='center'><div class='kimutatas_no'>";
print "<h1>Készlet mozgás</h1>";
print "<table border='0' width='100%'><tr>";
$sql_termekk = mysql_query("SELECT * FROM raktar_termek INNER JOIN raktarkeszlet ON raktar_termek.id=raktarkeszlet.termek_kod WHERE celszemely = ".$_GET[id]." ORDER BY raktarkeszlet.frissites_datum");
while($termeklistak = mysql_fetch_array($sql_termekk)) {
if ($termeklistak['beki']=='be') { $beki='<img src="kepek/be.png" border="0" width="10" align="absmiddle" title="Bejövõ termék">';
} else { $beki='<img src="kepek/ki.png" border="0" width="10" align="absmiddle" title="Kimenõ termék">'; }
if ($termeklistak['telephely']=='1') { $telephely = "Gál ltp. iroda"; }
if ($termeklistak['telephely']=='2') { $telephely = "Konténer"; }
if ($termeklistak['telephely']=='3') { $telephely = "Raktár"; }
/*
		$result = mysql_query("SELECT SUM(mennyiseg) AS bevet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'be'"); 
		$row = mysql_fetch_assoc($result); 
		$bevet = $row['bevet'];
		////
		$result = mysql_query("SELECT SUM(mennyiseg) AS kivet FROM raktarkeszlet INNER JOIN raktar_termek ON raktarkeszlet.termek_kod = raktar_termek.id  WHERE raktar_termek.id = ".$termeklista[id]." AND beki = 'ki'"); 
		$row = mysql_fetch_assoc($result); 
		$kivet = $row['kivet'];
		///
		$total = ($bevet-$kivet)." db";
		if ($total < 1) $total = "<font color='red'>Nincs</font>";
		else $total = "<u>".$total."</u>";
*/
$iy ++;
$cel = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = ".$termeklistak[celszemely]." LIMIT 1"));
if ($termeklistak['celszemely'] != 0) { $celszemely = ' <img src="kepek/ki.png" border="0" width="10" align="absmiddle" title="Kimenõ termék"> '.$cel['vezeteknev']." ".$cel['keresztnev']; } else { $celszemely = ""; }
   				if ($iy<=2)
   				{
print "<td width='50%'>".$szamm++.". <b>".$termeklistak['frissites_datum']."</b> | ".$termeklistak['termek']." | <b>".$termeklistak['mennyiseg']." db</b> | ".$telephely." ".$beki." <i>(".$termeklistak['esetkezelo'].")</i>".$celszemely."</td>";
				} else {
echo '</tr><tr>';
print "<td width='50%'>".$szamm++.". <b>".$termeklistak['frissites_datum']."</b> | ".$termeklistak['termek']." | <b>".$termeklistak['mennyiseg']." db</b> | ".$telephely." ".$beki." <i>(".$termeklistak['esetkezelo'].")</i>".$celszemely."</td>";
$iy = 1;
						} 						} 
}
print "</table>";
print "<p></p>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p>";
print "</div></div><p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
}
include("footer.php");
?>