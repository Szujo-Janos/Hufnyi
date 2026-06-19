<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	//echo $bar;


$i = 0;
$i = $i +1;

if ($_GET['hol'] === "nappali_melegedo") { $szolgaltatas = "Nappali Melegedõ"; }
elseif ($_GET['hol'] === "idoszakos") { $szolgaltatas = "Idõszakos Férõhely"; }
elseif ($_GET['hol'] === "ugyfelfogadas") { $szolgaltatas = "Ügyfélfogadás"; }
elseif ($_GET['hol'] === "gondozo_1") { $szolgaltatas = "Utcai szociális Munka Szolgálat 1"; }
elseif ($_GET['hol'] === "gondozo_2") { $szolgaltatas = "Utcai szociális Munka Szolgálat 2"; }
elseif ($_GET['hol'] === "gondozo_3") { $szolgaltatas = "Utcai szociális Munka Szolgálat 3"; }
elseif ($_GET['hol'] === "munkaugy") { $szolgaltatas = "Munkavállalási Tanácsadás"; }


			

/*

$data = mysql_query("SELECT * FROM idoszakos WHERE id = $id") or die(mysql_error()); 

$i = 0;
$i = $i+1;

$hufnyi = mysql_fetch_array( $data );
*/

$data_nev = mysql_query("SELECT * FROM hufnyi WHERE id = ".$_GET['id']."");
$nevx = mysql_fetch_array( $data_nev );

	
	$nev = "<strong>".trim($nevx['vezeteknev'])." ".trim($nevx['keresztnev'])."</strong>";
	print "<p><div class='kimutatas'><h1>NYILATKOZAT</h1>Intézményvezetõként igazolom, hogy ".$nev." <i>( TAJ: ".$nevx['tajszam']." )</i> az alábbi idõpontokban esetkezelést kapott.</p></div>";
	
 	print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";
	
$datumlista = mysql_query("SELECT * FROM esetkezeles WHERE id = ".$_GET['id']." AND  frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET ['meddig']."' ORDER BY frissites_datum") or die(mysql_error());
 //$datumlista = mysql_query("SELECT * FROM esetkezeles WHERE id = ".$_GET['id']." ORDER BY frissites_datum") or die(mysql_error());
				$s = 0;
while($datum = mysql_fetch_array( $datumlista )) {



				$s ++;
   				if ($s<=7)
   				{
//	print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";
	print "<td width='14%'>";
	print $i++.". <strong><i><a title='".$datum['eddigi_gondozas_mi_tortent']." ".$datum['eddigi_gondozas_eredmenye']." ".$datum['jelenlegi_gondozas_terv']." - ".$datum['esetkezelo']."'>".trim($datum['frissites_datum'])."</i></a>.</strong> napján<br />";
	print "</div></td>";
	} else {
	echo '</tr><tr>';
//	print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";
	print "<td width='14%'>";
	print $i++.". <strong><i><a title='".$datum['eddigi_gondozas_mi_tortent']." ".$datum['eddigi_gondozas_eredmenye']." ".$datum['jelenlegi_gondozas_terv']." - ".$datum['esetkezelo']."'>".trim($datum['frissites_datum'])."</i></a>.</strong> napján<br />";
	print "</div></td>";
				$s = 1;
	
													} }
	echo '</tr></table></div>';
/*
	print "</div>";
*/

print "<p><br></p><p align=left>Kelt: Tatabánya, ".date('Y.m.d.')."</p>";
//print "<p><br></p><p align=left>Kelt: Tatabánya, 2013.01.20.</p>";
print "<p align=center>P.H.</p>";
print "<p align=right>......................................</p>";
print "<p align=right>".$intezmenyvezeto."</p>";
print "<p align='left' class='noPrint'>".$vissza." | ".$nyomtat." | <a href='esetkezeles_datum_szerint_reszletes.php?id=".$_GET[id]."&mikortol=".$_GET[mikortol]."&meddig=".$_GET[meddig]."'>Részletes</a></p>";

	include("footer.php");
?>