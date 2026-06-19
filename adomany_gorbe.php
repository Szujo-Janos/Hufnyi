<?

require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_line.php');
//require("auth.php");
//require("inc.php");
include("kapcsolat.php");
//echo $header;
//echo $bar;

//$eredmeny = $db->sql_query("SELECT SUM(mosas) as szumma FROM `".$_GET['tabla']."` WHERE ".$b."adatbazis = $_GET[adatbazis] AND frissites_datum BETWEEN $_GET[mikortol]' AND $_GET[meddig] ");

$telephely = $_GET['telephely'];
$beki = $_GET['beki'];

if ($telephely=='1') {

/////// 1 telephely BE
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x1 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 2");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x2 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 3");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x3 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 4");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x4 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 5");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x5 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 6");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x6 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 7");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x7 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 8");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x8 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 9");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x9 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 10");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x10 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 11");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x11 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 12");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x12 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 13");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x13 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 14");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x14 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 15");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x15 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 16");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x16 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 17");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x17 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 18");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x18 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 19");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x19 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 20");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x20 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 21");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x21 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 22");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x22 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 23");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x23 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 107");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x24 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 108");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$x25 = $harom_cardyell['yellsum'];



///// 1 telephely KI
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk1 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 2");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk2 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 3");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk3 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 4");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk4 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 5");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk5 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 6");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk6 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 7");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk7 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 8");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk8 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 9");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk9 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 10");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk10 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 11");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk11 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 12");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk12 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 13");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk13 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 14");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk14 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 15");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk15 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 16");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk16 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 17");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk17 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 18");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk18 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 19");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk19 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 20");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk20 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 21");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk21 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 22");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk22 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 23");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk23 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 107");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk24 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 108");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$xk25 = $harom_cardyell['yellsum'];


} if ($telephely=='2') {
//// 2 telephely BE
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y1 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 2");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y2 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 3");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y3 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 4");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y4 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 5");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y5 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 6");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y6 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 7");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y7 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 8");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y8 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 9");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y9 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 10");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y10 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 11");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y11 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 12");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y12 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 13");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y13 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 14");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y14 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 15");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y15 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 16");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y16 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 17");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y17 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 18");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y18 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 19");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y19 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 20");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y20 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 21");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y21 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 22");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y22 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 23");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y23 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 107");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y24 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 108");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$y25 = $harom_cardyell['yellsum'];


///// 2 telephely KI
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk1 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 2");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk2 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 3");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk3 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 4");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk4 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 5");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk5 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 6");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk6 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 7");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk7 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 8");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk8 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 9");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk9 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 10");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk10 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 11");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk11 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 12");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk12 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 13");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk13 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 14");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk14 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 15");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk15 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 16");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk16 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 17");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk17 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 18");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk18 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 19");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk19 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 20");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk20 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 21");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk21 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 22");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk22 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 23");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk23 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 107");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk24 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 108");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$yk25 = $harom_cardyell['yellsum'];


////Raktár

} if ($telephely=='3') {
//// 3 telephely BE
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z1 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 2");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z2 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 3");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z3 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 4");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z4 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 5");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z5 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 6");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z6 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 7");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z7 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 8");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z8 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 9");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z9 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 10");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z10 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 11");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z11 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 12");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z12 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 13");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z13 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 14");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z14 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 15");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z15 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 16");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z16 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 17");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z17 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 18");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z18 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 19");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z19 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 20");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z20 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 21");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z21 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 22");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z22 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 23");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z23 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 107");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z24 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'be' AND termek_kod = 108");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$z25 = $harom_cardyell['yellsum'];



///// 3 telephely KI
$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 1");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk1 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 2");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk2 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 3");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk3 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 4");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk4 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 5");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk5 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 6");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk6 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 7");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk7 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 8");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk8 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 9");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk9 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 10");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk10 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 11");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk11 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 12");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk12 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 13");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk13 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 14");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk14 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 15");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk15 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 16");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk16 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 17");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk17 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 18");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk18 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 19");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk19 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 20");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk20 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 21");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk21 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 22");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk22 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 23");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk23 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 107");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk24 = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(mennyiseg) AS yellsum FROM raktarkeszlet WHERE telephely = '".$telephely."' AND beki = 'ki' AND termek_kod = 108");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$zk25 = $harom_cardyell['yellsum'];
}
///
if ($telephely=='1') {

$datay1 = array($x1,$x2,$x3,$x4,$x5,$x6,$x7,$x8,$x9,$x10,$x11,$x12,$x13,$x14,$x15,$x16,$x17,$x18,$x19,$x20,$x21,$x22,$x23,$x24,$x25);

$datay2 = array($xk1,$xk2,$xk3,$xk4,$xk5,$xk6,$xk7,$xk8,$xk9,$xk10,$xk11,$xk12,$xk13,$xk14,$xk15,$xk16,$xk17,$xk18,$xk19,$xk20,$xk21,$xk22,$xk23,$xk24,$xk25);

$datay6 = array(($x1-$xk1),($x2-$xk2),($x3-$xk3),($x4-$xk4),($x5-$xk5),($x6-$xk6),($x7-$xk7),($x8-$xk8),($x9-$xk9),($x10-$xk10),($x11-$xk11),($x12-$xk12),($x13-$xk13),($x14-$xk14),($x15-$xk15),($x16-$xk16),($x17-$xk17),($x18-$xk18),($x19-$xk19),($x20-$xk20),($x21-$xk21),($x22-$xk22),($x23-$xk23),($x24-$xk24),($x25-$xk25));

$telep = "Gál-i iroda";

} 

if ($telephely=='2') {

$datay3 = array($y1,$y2,$y3,$y4,$y5,$y6,$y7,$y8,$y9,$y10,$y11,$y12,$y13,$y14,$y15,$y16,$y17,$y18,$y19,$y20,$y21,$y22,$y23,$y24,$y25);

$datay4 = array($yk1,$yk2,$yk3,$yk4,$yk5,$yk6,$yk7,$yk8,$yk9,$yk10,$yk11,$yk12,$yk13,$yk14,$yk15,$yk16,$yk17,$yk18,$yk19,$yk20,$yk21,$yk22,$yk23,$yk24,$yk25);

$datay5 = array(($y1-$yk1),($y2-$yk2),($y3-$yk3),($y4-$yk4),($y5-$yk5),($y6-$yk6),($y7-$yk7),($y8-$yk8),($y9-$yk9),($y10-$yk10),($y11-$yk11),($y12-$yk12),($y13-$yk13),($y14-$yk14),($y15-$yk15),($y16-$yk16),($y17-$yk17),($y18-$yk18),($y19-$yk19),($y20-$yk20),($y21-$yk21),($y22-$yk22),($y23-$yk23),($y24-$yk24),($y25-$yk25));

$telep = "Konténer";
}

if ($telephely=='3') {

$datay7 = array($z1,$z2,$z3,$z4,$z5,$z6,$z7,$z8,$z9,$z10,$z11,$z12,$z13,$z14,$z15,$z16,$z17,$z18,$z19,$z20,$z21,$z22,$z23,$z24,$z25);

$datay8 = array($zk1,$zk2,$zk3,$zk4,$zk5,$zk6,$zk7,$zk8,$zk9,$zk10,$zk11,$zk12,$zk13,$zk14,$zk15,$zk16,$zk17,$zk18,$zk19,$zk20,$zk21,$zk22,$zk23,$zk24,$zk25);

$datay9 = array(($z1-$zk1),($z2-$zk2),($z3-$zk3),($z4-$zk4),($z5-$zk5),($z6-$zk6),($z7-$zk7),($z8-$zk8),($z9-$zk9),($z10-$zk10),($z11-$zk11),($z12-$zk12),($z13-$zk13),($z14-$zk14),($z15-$zk15),($z16-$zk16),($z17-$zk17),($z18-$zk18),($z19-$zk19),($z20-$zk20),($z21-$zk21),($z22-$zk22),($z23-$zk23),($z24-$zk24),($z25-$zk25));


$telep = "Raktár";
}

/*
$datay2 = array($ketto_esetkezeles,$ketto_segito_kapcsolat,$ketto_ruhapotlas,$ketto_alafekvo,$ketto_takaro,$ketto_gyogyszer,$ketto_vitamin,$ketto_nterv_szallitas,$ketto_terv_szallitas,$ketto_krizisintervencio,$ketto_teajarat,$ketto_segito_beszelgetes,$ketto_csoportfoglalkozas,$ketto_posta,$ketto_csomagmegorzes,$ketto_elsosegely,$ketto_onkentesek,$ketto_jogi_informacio,$ketto_lakhatashoz,$ketto_munkahoz,$ketto_szolgaltatasokhoz,$ketto_informacio,$ketto_bejelentes,$ketto_iratpotlas,$ketto_telefonos_kapcsolattartas_civil,$ketto_telefonos_kapcsolattartas_onk,$ketto_telefonos_kapcsolattartas_ugyfel,$ketto_adomanyok_kezelese,$ketto_adminisztracio);

$datay3 = array($harom_esetkezeles,$harom_segito_kapcsolat,$harom_ruhapotlas,$harom_alafekvo,$harom_takaro,$harom_gyogyszer,$harom_vitamin,$harom_nterv_szallitas,$harom_terv_szallitas,$harom_krizisintervencio,$harom_teajarat,$harom_segito_beszelgetes,$harom_csoportfoglalkozas,$harom_posta,$harom_csomagmegorzes,$harom_elsosegely,$harom_onkentesek,$harom_jogi_informacio,$harom_lakhatashoz,$harom_munkahoz,$harom_szolgaltatasokhoz,$harom_informacio,$harom_bejelentes,$harom_iratpotlas,$harom_telefonos_kapcsolattartas_civil,$harom_telefonos_kapcsolattartas_onk,$harom_telefonos_kapcsolattartas_ugyfel,$harom_adomanyok_kezelese,$harom_adminisztracio);
*/
/*
$datay2 = array(1456);
$datay3 = array(500);
$datay4 = array(2342);
$datay5 = array(633);
$datay6 = array(1543);
*/
// Setup the graph

if (!ISSET($_GET['w'])) { $wx = 500; } else { $wx = $_GET['w']; }
if (!ISSET($_GET['h'])) { $hx = 240; } else { $hx = $_GET['h']; }

$graph = new Graph($wx,$hx,'auto');
$graph->SetScale("textlin");

$theme_class= new UniversalTheme;
$graph->SetTheme($theme_class);

//$graph->img->SetAntiAliasing(false);
$graph->title->Set($telep.' készletforgalom görbe');
$graph->SetBox(false);

//$graph->yaxis->HideZeroLabel();
$graph->yaxis->HideLine(false);
$graph->yaxis->HideTicks(false,false);

$graph->xaxis->SetTickLabels(array());
//$graph->xaxis->HideZeroLabel();
$graph->ygrid->SetFill(false);

$graph->SetBackgroundImage("kepek/hufnyi_logo_trans.png",BGIMG_FILLFRAME);

//$graph->xgrid->SetColor('#E3E3E3');

if ($telephely=='1') {
// Create the first line
$p1 = new LinePlot($datay1);
$graph->Add($p1);
//$p1->value->HideZero();
$p1->value->SetFormat('%d');
$p1->value->Show();
$p1->SetColor("#0000FF");
//$p1->SetStyle('dotted');
$p1->SetLegend('Gál (bejövõ)');
$p1->mark->SetType(MARK_DTRIANGLE,'black',1.0);

// Create the second line
$p2 = new LinePlot($datay2);
$graph->Add($p2);
//$p2->value->HideZero();
$p2->value->SetFormat('%d');
$p2->value->Show();
$p2->SetColor("#FF0000");
//$p2->SetStyle('solid');
$p2->SetLegend('Gál (kimenõ)');
$p2->mark->SetType(MARK_UTRIANGLE,'',1.0);

// Create the sixth line
$p6 = new LinePlot($datay6);
$graph->Add($p6);
//$p6->value->HideZero();
$p6->value->SetFormat('%d');
$p6->value->Show();
$p6->SetColor("#00FF00");
$p6->SetLegend('Jelenlegi készlet');

////////////////////////////////////////////////

} if ($telephely=='2') { 
// Create the third line
$p3 = new LinePlot($datay3);
$graph->Add($p3);
//$p3->value->HideZero();
$p3->value->SetFormat('%d');
$p3->value->Show();
$p3->SetColor("#0000FF");
//$p3->SetStyle('dotted');
$p3->SetLegend('Konténer (bejövõ)');
$p3->mark->SetType(MARK_DTRIANGLE,'',1.0);

// Create the fourth line
$p4 = new LinePlot($datay4);
$graph->Add($p4);
//$p4->value->HideZero();
$p4->value->SetFormat('%d');
$p4->value->Show();
$p4->SetColor("#FF0000");
$p4->SetLegend('Konténer (kimenõ)');
$p4->mark->SetType(MARK_UTRIANGLE,'',1.0);

// Create the fifth line
$p5 = new LinePlot($datay5);
$graph->Add($p5);
//$p5->value->HideZero();
$p5->value->SetFormat('%d');
$p5->value->Show();
$p5->SetColor("#00FF00");
$p5->SetLegend('Jelenlegi készlet');

/////////////////////////////////////////////////

} if ($telephely=='3') { 
// Create the third line
$p7 = new LinePlot($datay7);
$graph->Add($p7);
//$p3->value->HideZero();
$p7->value->SetFormat('%d');
$p7->value->Show();
$p7->SetColor("#0000FF");
//$p3->SetStyle('dotted');
$p7->SetLegend('Konténer (bejövõ)');
$p7->mark->SetType(MARK_DTRIANGLE,'',1.0);

// Create the fourth line
$p8 = new LinePlot($datay8);
$graph->Add($p8);
//$p4->value->HideZero();
$p8->value->SetFormat('%d');
$p8->value->Show();
$p8->SetColor("#FF0000");
$p8->SetLegend('Konténer (kimenõ)');
$p8->mark->SetType(MARK_UTRIANGLE,'',1.0);

// Create the fifth line
$p9 = new LinePlot($datay9);
$graph->Add($p9);
//$p5->value->HideZero();
$p9->value->SetFormat('%d');
$p9->value->Show();
$p9->SetColor("#00FF00");
$p9->SetLegend('Jelenlegi készlet');
}
// EREDETI VÉGE

$graph->img->SetImgFormat('jpeg');
$graph->img->SetQuality(100);
$graph->legend->SetFrameWeight(1);

// Output line
$graph->Stroke();
?>