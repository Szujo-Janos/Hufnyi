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
	
	print "<div class='kimutatas_no'><table border='0' width='100%' cellpadding='5' cellspacing='5'><tr>";
	
$datumlista = mysql_query("SELECT * FROM esetkezeles WHERE id = ".$_GET['id']." AND  frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET ['meddig']."' ORDER BY gondozas_datuma DESC") or die(mysql_error());
//$datumlista = mysql_query("SELECT * FROM esetkezeles WHERE id = ".$_GET['id']." ORDER BY gondozas_datuma") or die(mysql_error());
				$s = 0;
				
while($datum = mysql_fetch_array( $datumlista )) {


					

				$s ++;
   				if ($s<=3)
   				{

	print "<td width='33%' bgcolor='#FFFFFF'>";
	print "<b>".trim($datum['frissites_datum'])."</b>";
	print "<br>";
					$str = $datum['eddigi_gondozas_mi_tortent']." ".$datum['eddigi_gondozas_eredmenye']." ".$datum['jelenlegi_gondozas_terv'];
					$keywords = $_GET['kereseset'];
					
//	print "<p align=justify>".$datum['eddigi_gondozas_mi_tortent']." ".$datum['eddigi_gondozas_eredmenye']." ".$datum['jelenlegi_gondozas_terv']."</p>";
	print "<p align=justify>";
 	echo str_ireplace($keywords, '<span style="background-color:yellow;"><b>'.$keywords.'</b></span>', $str);

	
	print "<p align=right>- <i>".$datum['esetkezelo']."</i></p>";
	
	print "</div></td>";

	} else {
	echo '</tr><tr>';
					
					
	print "<td width='33%' bgcolor='#FFFFFF'>";
	print "<b>".trim($datum['frissites_datum'])."</b>";
	print "<br>";
					$str = $datum['eddigi_gondozas_mi_tortent']." ".$datum['eddigi_gondozas_eredmenye']." ".$datum['jelenlegi_gondozas_terv'];
					$keywords = $_GET['kereseset'];
					
	print "<p align=justify>";

	echo str_ireplace($keywords, '<span style="background-color:yellow;"><b>'.$keywords.'</b></span>', $str);
//	print "<p align=justify>".$datum['eddigi_gondozas_mi_tortent']." ".$datum['eddigi_gondozas_eredmenye']." ".$datum['jelenlegi_gondozas_terv']."</p>";
	print "<p align=right>- <i>".$datum['esetkezelo']."</i></p>";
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
//print "<p align=right>Intézményvezetõ</p>";
print "<p align='left' class='noPrint'>".$vissza." | ".$nyomtat."</p>";

	include("footer.php");
?>