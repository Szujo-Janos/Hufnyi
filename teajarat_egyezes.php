<? 	
	require("auth.php");
	require("inc.php");
	require("admin.php");
	include("kapcsolat.php");
	echo $header;
//	echo $bar;
$a = 1;
//print "<h1>3-es szolgálat teajárat</h1>";

// $lista = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE reszletek.tea = 'igen' AND reszletek.adatbazis = '5' AND reszletek.adatbazis = '6' AND reszletek.frissites_datum BETWEEN '2012-11-01' AND '2013-04-30' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev ") or die(mysql_error());

$lista = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE hufnyi.szolgalat = '3' AND reszletek.tea = 'igen' AND reszletek.frissites_datum BETWEEN '2012-11-01' AND '2013-04-30' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev ") or die(mysql_error());

// $lista = mysql_query("select distinct id from reszletek where tea = 'igen' and adatbazis = '5' union select distinct id from reszletek where tea = 'igen' and adatbazis = '6'") or die(mysql_error());


while( $x = mysql_fetch_array($lista)) {

print $a++.". ".$x['vezeteknev']." ".$x['keresztnev']."[".$x['id']."]<br>";

//print $x['id']." ".$x['vezeteknev']." ".$x['keresztnev']."<br>";

}

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE hufnyi.szolgalat = '3' AND reszletek.tea = 'igen' AND reszletek.frissites_datum BETWEEN '2012-11-01' AND '2013-04-30'");
$query->execute();
$query->store_result();
$eset = $query->num_rows;
echo $eset;

include("footer.php"); ?>