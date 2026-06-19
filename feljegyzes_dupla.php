<? 	
	ob_start();
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	include("adatbazis.php");


	echo $header;
	echo $bar;


$x = mysql_query("SELECT adatbazis, frissites_datum, feljegyzes, telepules, esetkezelo  FROM feljegyzes GROUP BY adatbazis, frissites_datum, feljegyzes, telepules, esetkezelo HAVING count(*) > 1");
while($lista = mysql_fetch_array($x)){

print $lista['esetkezelo']." | ".$lista['feljegyzes']." | ".$lista['telepules']." | ".$lista['frissites_datum'];
print "<br>";

}

include("footer.php");  
ob_end_flush();

?>