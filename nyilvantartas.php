<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");
$ii = 1;


if (!ISSET($_GET['hol'])) {
print "<p align='center'><div class='kimutatas'>";
print "<h1>A HÜFNYI&trade; rendszer ügyfél nyilvántartása:</h1>";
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
</select>
<p><input type="radio" name="rendezes" value="nev" checked>Név szerint rendez
<br>
<input type="radio" name="rendezes" value="ido">Dátum szerint rendez</p>
<p><input type="submit" name="ok" value="Lekérdezés"></p>
</form></div> ';
exit;
}

print "<p align='center'><div class='kimutatas'>";
print "<h1>A HÜFNYI&trade; rendszer listája szolgáltatás alapján:</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";


 if ($_GET[rendezes] == 'nev') { $_GET[rendezes] = "hufnyi.vezeteknev"; } else { $_GET[rendezes] = "reszletek.frissites_datum"; }


$sql = mysql_query("select * from hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE reszletek.adatbazis = ".$_GET['hol']." GROUP BY hufnyi.id ORDER BY $_GET[rendezes] DESC") or die(mysql_error());

while($hufnyi = mysql_fetch_array( $sql )) {


$i ++;
			

print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$hufnyi['tajszam']."'>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['frissites_datum']."] <b>USZ/".$hufnyi['id']."</b></a><br>";
}						
									

print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";

include("footer.php");
?>