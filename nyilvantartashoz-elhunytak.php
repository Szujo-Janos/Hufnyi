<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");
$ii = 1;

if (ISSET($_GET['elhunyt'])) { $elhunyt = "AND hufnyi.elhunyt != 'nem'"; $elhunytx =" ( elhunytak )";  } else {  $elhunyt = "AND hufnyi.elhunyt = 'nem'"; }
if(!ISSET($_GET['elhunyt'])) { $elhunyt_link = "<p class='noPrint'><a href='".$_SERVER['REQUEST_URI']."&elhunyt'><i class='icon-religious-christian' title='Elhunyt'></i> Az elhunytak között keressen</a></p>"; }

if (ISSET($_GET['hol'])) {
	

	if ($hol = 2) { $hol = "az ügyfélfogadás".$elhunytx; }
	elseif ($hol = 3) { $hol = "a nappali melegedõ".$elhunytx; }
	elseif ($hol = 4) { $hol = "az idõszakos férõhely".$elhunytx; }
	elseif ($hol = 5) { $hol = "az utcai szociális munka szolgálat 1".$elhunytx; }
	elseif ($hol = 6) { $hol = "az utcai szociális munka szolgálat 2".$elhunytx; }
	elseif ($hol = 7) { $hol = "az utcai szociális munka szolgálat 3".$elhunytx; }
	elseif ($hol = 9) { $hol = "a munkavállalási tanácsadás".$elhunytx; }
	elseif ($hol = 10) { $hol = "a krízisügyelet".$elhunytx; }
	else { $hol = "XxX"; }
	
			$h1 = "<h1>A HÜFNYI&trade; rendszer listája ".$hol." nyilvántartásához<small> (elsõ igénybevétel szerint)</small>:</h1>".$elhunyt_link."";
} else { 	$h1 = "<h1>A HÜFNYI&trade; rendszer listája nyilvántartáshoz:</h1>"; }

print "<p align='center'><div class='kimutatas'>";
print $h1;
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";

	if (!ISSET($_GET['hol'])) {
	print "<h3><div class='kimutatas'>";
	print '<a href="?hol=2">Ügyfélfogadás</a><br>
	<a href="?hol=3">Nappali melegedõ</a><br>
	<a href="?hol=4">Idõszakos férõhely</a><br>
	<a href="?hol=5">Utcai szociális munka szolgálat 1</a><br>
	<a href="?hol=6">Utcai szociális munka szolgálat 2</a><br>
	<a href="?hol=7">Utcai szociális munka szolgálat 3</a><br>
	<a href="?hol=9">Munkavállalási tanácsadás</a><br>
	<a href="?hol=10">Krízisügyelet</a>';
	print "</h3></div>";
	include ("footer.php");
	exit;
				}

print "<div class='kimutatas_no'>";

$sql = mysql_query("select * from hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE reszletek.adatbazis = ".$_GET['hol']." $elhunyt GROUP BY hufnyi.id ORDER BY reszletek.frissites_datum ASC ") or die(mysql_error());

while($hufnyi = mysql_fetch_array( $sql )) {
			
$tajszam = mysql_fetch_array(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = ".$_GET['hol']." ORDER BY frissites_datum LIMIT 1"));	
			
$elhunyt_mikor = " | <i class='icon-religious-christian' title='Elhunyt'></i>".$hufnyi['elhunyt_mikor'];

if (ISSET($_GET['elhunyt'])) { $elhunyt_mikor_mehet = $elhunyt_mikor; }			

print $ii++.". <b>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$tajszam['frissites_datum']."] <b>USZ/".$hufnyi['id']."</b>".$elhunyt_mikor_mehet."<br>";
						}
								
		
									

print "</div><p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
print "<p></p>";
include("footer.php");
?>