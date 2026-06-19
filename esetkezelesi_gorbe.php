<?

require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_line.php');
//require("auth.php");
//require("inc.php");
include("kapcsolat.php");
//echo $header;
//echo $bar;

		


//$eredmeny = $db->sql_query("SELECT SUM(mosas) as szumma FROM `".$_GET['tabla']."` WHERE ".$b."adatbazis = $_GET[adatbazis] AND frissites_datum BETWEEN $_GET[mikortol]' AND $_GET[meddig] ");

//$cyell = mysql_query("SELECT SUM(esetkezeles) AS yellsum FROM esetkezeles WHERE frissites_datum BETWEEN '2013-01-01' AND '2013-02-01' AND intezmeny_id = '".$intezmeny_id."' AND esetkezelo = 'Racs Krisztián'"); 

////

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '01' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a1 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '02' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a2 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '03' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a3 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '04' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a4 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '05' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a5 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '06' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a6 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '07' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a7 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '08' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a8 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '09' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a9 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '10' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a10 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '11' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a11 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '12' AND esetkezelo = 'Racs Krisztián'");
		$query->execute();
		$query->store_result();
		$a12 = $query->num_rows;



$datay1 = array($a1,$a2,$a3,$a4,$a5,$a6,$a7,$a8,$a9,$a10,$a11,$a12);

//////

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '01' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b1 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '02'  AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b2 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '03' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b3 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '04' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b4 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '05' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b5 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '06' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b6 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '07' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b7 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '08'  AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b8 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '09' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b9 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '10' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b10 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '11' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b11 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE year(frissites_datum) = '".$_GET[ev]."' AND month(frissites_datum) = '12' AND esetkezelo = 'Dodek Kornél'");
		$query->execute();
		$query->store_result();
		$b12 = $query->num_rows;


$datay2 = array($b1,$b2,$b3,$b4,$b5,$b6,$b7,$b8,$b9,$b10,$b11,$b12);

////

//$datay3 = array($adat);
/*
$datay2 = array(1456);
$datay3 = array(500);
$datay4 = array(2342);
$datay5 = array(633);
$datay6 = array(1543);
*/
// Setup the graph
$graph = new Graph(1200,800,'auto');
$graph->SetScale("textlin");

$theme_class= new UniversalTheme;
$graph->SetTheme($theme_class);

//$graph->img->SetAntiAliasing(false);
$graph->title->Set('Havi esetkezelési kimutatás ('.$_GET[ev].')');
$graph->SetBox(false);

$graph->yaxis->HideZeroLabel();
$graph->yaxis->HideLine(false);
$graph->yaxis->HideTicks(false,false);

$graph->xaxis->SetTickLabels(array());
$graph->xaxis->HideZeroLabel();
$graph->ygrid->SetFill(false);

$graph->SetBackgroundImage("kepek/hufnyi_logo_trans.png",BGIMG_FILLFRAME);

//$graph->xgrid->SetColor('#E3E3E3');

// Create the first line
$p1 = new LinePlot($datay1);
$graph->Add($p1);
$p1->value->HideZero();
$p1->value->SetFormat('%d db');
$p1->value->Show();
$p1->SetColor("#3700FF");
//$p1->SetStyle('dotted');
$p1->SetLegend('Racs Krisztián');
$p1->mark->SetType(MARK_FILLEDCIRCLE,'',1.0);


// Create the second line
$p2 = new LinePlot($datay2);
$graph->Add($p2);
$p2->value->HideZero();
$p2->value->SetFormat('%d db');
$p2->value->Show();
$p2->SetColor("#FF0000");
//$p2->SetStyle('solid');
$p2->SetLegend('Dodek Kornél');
$p2->mark->SetType(MARK_UTRIANGLE,'',1.0);
/*
// Create the third line
$p3 = new LinePlot($datay3);
$graph->Add($p3);
$p3->value->HideZero();
$p3->value->SetFormat('%d');
$p3->value->Show();
$p3->SetColor("#118203");
//$p3->SetStyle('dotted');
$p3->SetLegend('Utcai Szolgálat 3');

*/
/*
// Create the fourth line
$p4 = new LinePlot($datay4);
$graph->Add($p4);
$p4->value->HideZero();
$p4->value->SetFormat('%d');
$p4->value->Show();
$p4->SetColor("#00FF15");
$p4->SetLegend('Teajárat');

// Create the fifth line
$p5 = new LinePlot($datay5);
$graph->Add($p5);
$p5->value->HideZero();
$p5->value->SetFormat('%d');
$p5->value->Show();
$p5->SetColor("#FF9100");
$p5->SetLegend('Utcai gondozás');

// Create the sixth line
$p6 = new LinePlot($datay6);
$graph->Add($p6);
$p6->value->HideZero();
$p6->value->SetFormat('%d');
$p6->value->Show();
$p6->SetColor("#EA00FF");
$p6->SetLegend('Munkaügyi tanácsadás');

// EREDETI VÉGE
*/
$graph->img->SetImgFormat('jpeg');
$graph->img->SetQuality(100);
$graph->legend->SetFrameWeight(1);

// Output line
$graph->Stroke();



?>