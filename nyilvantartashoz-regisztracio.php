<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");
$ii = 1;


if (!ISSET($_GET['hol'])) {
print "<p align='center'><div class='kimutatas'>";
print "<h1>A HÜFNYI&trade; rendszer listája regisztráció alapján:</h1>";
print '
<form name="form1">
<p>Melyik szolgáltatásban keressük 
<select name="hol" size="1" style="text-align:center;">
        <option value="3">Nappali Melegedõ</option>
        <option value="2">Ügyfélfogadás</option>
        <option value="4">Idõszakos</option>
        <option value="5">Utca 1</option>
        <option value="6">Utca 2</option>
        <option value="7">Utca 3</option>
        <option value="9">Munkavállalási tanácsadás</option>
        <option value="1">Teajárat</option>
        <option value="">Összes szolgáltatás</option>
</select>
<p>Melyik év? <input type="text" name="ev" value="" maxlength="4" size="4">
<p><input type="submit" name="ok" value="Lekérdezés"></p>
</form></div> ';
exit;
}

print "<p align='center'><div class='kimutatas'>";
print "<h1>A HÜFNYI&trade; rendszer listája regisztráció alapján:</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";


$sql = mysql_query("select * from hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE year(hufnyi.regisztracio_ideje) = ".$_GET['ev']." AND reszletek.adatbazis = ".$_GET['hol']." GROUP BY hufnyi.id ORDER BY hufnyi.regisztracio_ideje ASC ") or die(mysql_error());

//$sql = mysql_query("select * from hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id GROUP BY hufnyi.id ORDER BY hufnyi.regisztracio_ideje ASC ") or die(mysql_error());

while($hufnyi = mysql_fetch_array( $sql )) {

/*
if (!ISSET($_GET['teljes'])) {
			$tajszam = substr($hufnyi['tajszam'],0,3)." ".substr($hufnyi['tajszam'],3,3)." ".substr($hufnyi['tajszam'],6,3);
			if (empty($hufnyi['tajszam'])) { $hufnyi['tajszam'] = "<font color=red>N/A</font>";
			} elseif ((strlen($hufnyi['tajszam'])<9) OR ($hufnyi['tajszam']==='123456789')) { $hufnyi['tajszam']= "<font color=red>HIBÁS TAJ</font>";
			} else { $hufnyi['tajszam'] = substr($hufnyi['tajszam'],0,3)."***".substr($hufnyi['tajszam'],6,9);
								}



$tajszam = mysql_fetch_array(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND beallitva = '1' ODER BY frissites_datum LIMIT 1"));
				$i ++;
   				if ($i<=4)
   				{
print "<td width='20%'>";
print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$tajszam."'>".substr($hufnyi['vezeteknev'],0,3)."** ".substr($hufnyi['keresztnev'],0,3)."**</b>  [".$hufnyi['tajszam']."] <b>USZ/".$hufnyi['id']."</b></a><br></td>";
				} else {
echo '</tr><tr>';
print "<td width='20%'>";
print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$tajszam."'>".substr($hufnyi['vezeteknev'],0,3)."** ".substr($hufnyi['keresztnev'],0,3)."**</b>  [".$hufnyi['tajszam']."] <b>USZ/".$hufnyi['id']."</b></a><br></td>";
$i = 1;
						} 
/////
							} else {
							
							

/////
			$tajszam = $hufnyi['tajszam'];
			if (empty($hufnyi['tajszam'])) { $hufnyi['tajszam'] = "<font color=red>N/A</font>";
			} elseif ((strlen($hufnyi['tajszam'])<9) OR ($hufnyi['tajszam']==='123456789')) { $hufnyi['tajszam']= "<font color=red>HIBÁS TAJ</font>";
			} else { $hufnyi['tajszam'];
			}
*/			
			
//$tajszam = mysql_fetch_array(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = ".$_GET['hol']." ORDER BY regisztracio_ideje LIMIT 1"));	
			
$i ++;
   				

print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$hufnyi['tajszam']."'>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['regisztracio_ideje']."] <b>USZ/".$hufnyi['id']."</b></a><br>";
						}
								
		
									

print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";

include("footer.php");
?>