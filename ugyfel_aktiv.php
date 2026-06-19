<?

$szolg_query = mysql_query("SELECT * FROM reszletek WHERE id = '".$hufnyi['id']."' ORDER BY frissites_datum DESC LIMIT 1");
$szolg_db = mysql_fetch_array($szolg_query);


$szolgaltatas_query = mysql_query("SELECT * FROM reszletek WHERE id = '".$hufnyi['id']."' AND adatbazis IN (5,6,7) AND frissites_datum BETWEEN (NOW() - INTERVAL 1 YEAR) AND NOW() LIMIT 1");
$szolgaltatas_db = mysql_num_rows($szolgaltatas_query);

if ($szolgaltatas_db > 0) 	{ 
	print "<p align=center><img align='absmiddle' src='kepek/ugyfel_aktiv.png' border='0'></p>";
				} else { 
	print "<p align=center><img align='absmiddle' src='kepek/ugyfel_inaktiv.png' border='0'></p>"; 
					}

?>