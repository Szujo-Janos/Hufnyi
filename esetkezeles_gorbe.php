<?

require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_bar.php');
//require("auth.php");
//require("inc.php");
include("kapcsolat.php");
//echo $header;
//echo $bar;

//$eredmeny = $db->sql_query("SELECT SUM(mosas) as szumma FROM `".$_GET['tabla']."` WHERE ".$b."adatbazis = $_GET[adatbazis] AND frissites_datum BETWEEN $_GET[mikortol]' AND $_GET[meddig] ");
/*
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$bzs1 = $harom_cardyell['yellsum'];
*/
/// jan
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '1' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk1 = $query->num_rows;
/// feb
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '2' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk2 = $query->num_rows;
/// márc
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '3' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk3 = $query->num_rows;
/// ápr
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz4 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '4' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk4 = $query->num_rows;
/// máj
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz5 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '5' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk5 = $query->num_rows;
/// jun
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz6 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '6' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk6 = $query->num_rows;
/// jul
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz7 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '7' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk7 = $query->num_rows;
/// aug
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz8 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '8' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk8 = $query->num_rows;
/// szept
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz9 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '9' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk9 = $query->num_rows;
/// okt
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz10 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '10' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk10 = $query->num_rows;
/// nov
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz11 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '11' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk11 = $query->num_rows;
/// dec
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Annási Ferenc'");
		$query->execute();
		$query->store_result();
		$af12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Békési Zsolt'");
		$query->execute();
		$query->store_result();
		$bzs12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Benyó Tamás'");
		$query->execute();
		$query->store_result();
		$bt12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$dk12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Domokos Mara'");
		$query->execute();
		$query->store_result();
		$dm12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Fodor József'");
		$query->execute();
		$query->store_result();
		$fj12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Nemes János'");
		$query->execute();
		$query->store_result();
		$nj12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Németh Zoltán'");
		$query->execute();
		$query->store_result();
		$nz12 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE month(frissites_datum) = '12' AND year(frissites_datum) = '".$_GET[ev]."' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$rk12 = $query->num_rows;
///

$datay1 = array($af1,$af2,$af3,$af4,$af5,$af6,$af7,$af8,$af9,$af10,$af11,$af12);
$datay2 = array($bzs1,$bzs2,$bzs3,$bzs4,$bzs5,$bzs6,$bzs7,$bzs8,$bzs9,$bzs10,$bzs11,$bzs12);
$datay3 = array($bt1,$bt2,$bt3,$bt4,$bt5,$bt6,$bt7,$bt8,$bt9,$bt10,$bt11,$bt12);
$datay4 = array($dk1,$dk2,$dk3,$dk4,$dk5,$dk6,$dk7,$dk8,$dk9,$dk10,$dk11,$dk12);
$datay5 = array($dm1,$dm2,$dm3,$dm4,$dm5,$dm6,$dm7,$dm8,$dm9,$dm10,$dm11,$dm12);
$datay6 = array($fj1,$fj2,$fj3,$fj4,$fj5,$fj6,$fj7,$fj8,$fj9,$fj10,$fj11,$fj12);
$datay7 = array($nj1,$nj2,$nj3,$nj4,$nj5,$nj6,$nj7,$nj8,$nj9,$nj10,$nj11,$nj12);
$datay8 = array($nz1,$nz2,$nz3,$nz4,$nz5,$nz6,$nz7,$nz8,$nz9,$nz10,$nz11,$nz12);
$datay9 = array($rk1,$rk2,$rk3,$rk4,$rk5,$rk6,$rk7,$rk8,$rk9,$rk10,$rk11,$rk12);


$graph = new Graph(900,600,'auto');
$graph->SetScale("textlin");

$graph->Set90AndMargin(50,40,40,40);
$graph->img->SetAngle(90); 
$graph->SetShadow();


$graph->title->Set('Esetkezelés görbe');
$graph->SetBox(false);

$graph->ygrid->Show(false);
$graph->ygrid->SetFill(false);

$graph->yaxis->HideLine(false);
$graph->yaxis->HideTicks(false,false);

$graph->SetBackgroundImage("kepek/hufnyi_logo_trans.png",BGIMG_FILLFRAME);

// Setup X-axis
$graph->xaxis->SetTickLabels($datax);
 
// Some extra margin looks nicer
$graph->xaxis->SetLabelMargin(10);
 
// Label align for X-axis
$graph->xaxis->SetLabelAlign('right','center');
 
// Add some grace to y-axis so the bars doesn't go
// all the way to the end of the plot area
$graph->yaxis->scale->SetGrace(20);
 
// We don't want to display Y-axis
$graph->yaxis->Hide();


//$graph->xgrid->SetColor('#E3E3E3');

/*
// Create the first line
$p1 = new LinePlot($datay1);
$graph->Add($p1);
$p1->value->HideZero();
$p1->value->SetFormat('%d');
$p1->value->Show();
$p1->SetColor("#FF0000");
//$p1->SetStyle('dotted');
$p1->SetLegend('Annási Ferenc');
//$p1->mark->SetType(MARK_DTRIANGLE,'black',1.0);

// Create the second line
$p2 = new LinePlot($datay2);
$graph->Add($p2);
$p2->value->HideZero();
$p2->value->SetFormat('%d');
$p2->value->Show();
$p2->SetColor("#FFA600");
//$p2->SetStyle('solid');
$p2->SetLegend('Békési Zsolt');
//$p2->mark->SetType(MARK_UTRIANGLE,'',1.0);

// Create the sixth line
$p3 = new LinePlot($datay3);
$graph->Add($p3);
$p3->value->HideZero();
$p3->value->SetFormat('%d');
$p3->value->Show();
$p3->SetColor("#FFFF00");
$p3->SetLegend('Benyó Tamás');

// Create the third line
$p4 = new LinePlot($datay4);
$graph->Add($p4);
$p4->value->HideZero();
$p4->value->SetFormat('%d');
$p4->value->Show();
$p4->SetColor("#80FF00");
//$p3->SetStyle('dotted');
$p4->SetLegend('Dodek Kornél');
//$p4->mark->SetType(MARK_DTRIANGLE,'',1.0);

// Create the fourth line
$p5 = new LinePlot($datay5);
$graph->Add($p5);
$p5->value->HideZero();
$p5->value->SetFormat('%d');
$p5->value->Show();
$p5->SetColor("#00FFE5");
$p5->SetLegend('Domokos Mara');
//$p5->mark->SetType(MARK_UTRIANGLE,'',1.0);

// Create the fifth line
$p6 = new LinePlot($datay6);
$graph->Add($p6);
$p6->value->HideZero();
$p6->value->SetFormat('%d');
$p6->value->Show();
$p6->SetColor("#006AFF");
$p6->SetLegend('Fodor József');

// Create the fifth line
$p7 = new LinePlot($datay7);
$graph->Add($p7);
$p7->value->HideZero();
$p7->value->SetFormat('%d');
$p7->value->Show();
$p7->SetColor("#F200FF");
$p7->SetLegend('Nemes János');

// Create the fifth line
$p8 = new LinePlot($datay8);
$graph->Add($p8);
$p8->value->HideZero();
$p8->value->SetFormat('%d');
$p8->value->Show();
$p8->SetColor("#66cd34");
$p8->SetLegend('Németh Zoltán');

// Create the fifth line
$p9 = new LinePlot($datay9);
$graph->Add($p9);
$p9->value->HideZero();
$p9->value->SetFormat('%d');
$p9->value->Show();
$p9->SetColor("#000000");
$p9->SetLegend('Racs Krisztián');

*/
// EREDETI VÉGE

$b1plot = new BarPlot($datay1);
$graph->Add($b1plot);
//$b1plot->SetWeight(0);
$b1plot->SetFillGradient("#808000","#90EE90",GRAD_HOR);
//$b1plot->SetWidth(17);
$b1plot->value->HideZero();
$b1plot->value->Show();
$b1plot->value->SetAlign('left','center');
$b1plot->value->SetColor('black','darkred');
$b1plot->value->SetFormat('%d');




$graph->img->SetImgFormat('jpeg');
$graph->img->SetQuality(100);
$graph->legend->SetFrameWeight(1);

// Output line
$graph->Stroke();
?>