<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	//echo $bar;

$i = 0;
$i = $i +1;

if ($_GET['hol'] == 'nappali_melegedo') { $szolgaltatas = "Nappali melegedõ"; $db = "adatbazis = '3' AND"; }
	if ($_GET['hol'] == 'ugyfelfogadas') { $szolgaltatas = "Ügyfélfogadás"; $db = "adatbazis = '2' AND"; }
	if ($_GET['hol'] == 'idoszakos') { $szolgaltatas = "Zsilipszoba"; $db = "adatbazis = '4' AND"; }
	if ($_GET['hol'] == 'gondozo_1') { $szolgaltatas = "Utcai szolgálat 1"; $db = "adatbazis = '5' AND"; }
	if ($_GET['hol'] == 'gondozo_2') { $szolgaltatas = "Utcai szolgálat 2"; $db = "adatbazis = '6' AND"; }
	if ($_GET['hol'] == 'gondozo_3') { $szolgaltatas = "Utcai szolgálat 3"; $db = "adatbazis = '7' AND"; }
	if ($_GET['hol'] == 'munkaugy') { $szolgaltatas = "Munkavállalási tanácsadás"; $db = "adatbazis = '9' AND"; }
	if ($_GET['hol'] == 'tea') { $szolgaltatas = "Teajárat"; $db = "tea = 'igen' AND"; }
	if ($_GET['hol'] == 'osszes') { $szolgaltatas = "alábbi"; $db = ""; }

/*
$data = mysql_query("SELECT * FROM idoszakos WHERE id = $id") or die(mysql_error()); 

$i = 0;
$i = $i+1;

$hufnyi = mysql_fetch_array( $data );
*/

$data_nev = mysql_query("SELECT * FROM hufnyi WHERE id = ".$_GET['id']."");
$nevx = mysql_fetch_array( $data_nev );
	
	$nev = "<strong>".trim($nevx['vezeteknev'])." ".trim($nevx['keresztnev'])."</strong>";
	print "<p><div class='kimutatas'><h1 align=center>NYILATKOZAT</h1>Intézményvezetõként igazolom, hogy ".$nev." <i>( TAJ: ".$nevx['tajszam']." )</i> a <strong>lenti</strong> idõpontokban intézményünk <strong>".$szolgaltatas."</strong> szolgáltatásait igénybe vette!</p></div>";
	
	print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";
	
//$datumlista = mysql_query("SELECT * FROM ".$_GET['hol']." WHERE id = ".$_GET['id']." AND  frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET ['meddig']."' ORDER BY frissites_datum") or die(mysql_error());
$datumlista = mysql_query("SELECT * FROM reszletek WHERE ".$db." id = ".$_GET['id']." AND  frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET ['meddig']."' AND kesz = '1' ORDER BY frissites_datum") or die(mysql_error());
				$s = 0;
if(mysql_num_rows($datumlista)< 1) { die("Nincs adat!"); }
while($datum = mysql_fetch_array( $datumlista )) {

if ($datum['adatbazis']=='1') $szolg = "Tj";
if ($datum['adatbazis']=='2') $szolg = "Üf";
if ($datum['adatbazis']=='3') $szolg = "Nm";
if ($datum['adatbazis']=='4') $szolg = "If";
if ($datum['adatbazis']=='5') $szolg = "Ug 1";
if ($datum['adatbazis']=='6') $szolg = "Ug 2";
if ($datum['adatbazis']=='7') $szolg = "Ug 3";
if ($datum['adatbazis']=='8') $szolg = "Tj 2";
if ($datum['adatbazis']=='9') $szolg = "Mt";
if ($datum['adatbazis']=='10') $szolg = "Kr";

				$s ++;
   				if ($s<=5)
   				{
	print "<td width='20%'>";
	print $i++.". <strong><i>".trim($datum['frissites_datum'])."</i>.</strong> napján [".$szolg."]<br />";
	print "</div></td>";
	} else {
	echo '</tr><tr>';
	print "<td width='20%'>";
	print $i++.". <strong><i>".trim($datum['frissites_datum'])."</i>.</strong> napján [".$szolg."]<br />";
	print "</div></td>";
				$s = 1;
													} }
	echo '</tr></table></div>';
/*
	print "</div>";
*/

//print "<p><br></p><p align=left>Kelt: Tatabánya, ".date('Y.m.d.')."</p>";
//print "<p><br></p><p align=left>Kelt: Tatabánya, 2013.01.20.</p>";
print "<div class='kimutatas_no'><u>Magyarázat</u>:</p><b>Tj</b> - Teajárat (1-2)<sup><b>*</b></sup><br><b>Üf</b> - Ügyfélfogadás<br><b>Nm</b> - Nappali Melegedõ<br><b>If</b> - Idõszakos Férõhely<br><b>Ug</b> - Utcai Szociális Munka Szolgálat (1-2-3)<br><b>Mt</b> - Munkaügyi tanácsadás<br><b>Kr</b> - Krízisügyelet</div>";
print "<p><br></p><p align=left>Kelt: Tatabánya, ".date('Y.m.d.')."</p>";
print "<p align=center>P.H.</p>";
print "<p align=right>......................................</p>";
print "<p align=right>".$intezmenyvezeto;
print "<p align='left' class='noPrint'>".$vissza." | ".$nyomtat."</p>";

	include("footer.php");
?>