<?

require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_line.php');
//require("auth.php");
//require("inc.php");
include("kapcsolat.php");
//echo $header;
//echo $bar;

if (ISSET($_GET['tipus'])) $b = "tipus = '".$_GET['tipus']."' AND ";
else
$b = "";


//$eredmeny = $db->sql_query("SELECT SUM(mosas) as szumma FROM `".$_GET['tabla']."` WHERE ".$b."adatbazis = $_GET[adatbazis] AND frissites_datum BETWEEN $_GET[mikortol]' AND $_GET[meddig] ");
///// 
$cyell = mysql_query("SELECT SUM(tisztalkodas) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$tisztalkodas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(mosas) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$mosas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(melegites) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$melegites = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(ugyintezes) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$ugyintezes = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(szocialis) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$szocialis = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(ruhapotlas) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$ruhapotlas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(postacim) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$postacim = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(csomagmegorzes) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$csomagmegorzes = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(egyeb) AS yellsum FROM reszletek WHERE ".$b."adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$egyeb = $cardyell['yellsum'];

///
///
$datay1 = array($tisztalkodas,$mosas,$melegites,$ugyintezes,$szocialis,$ruhapotlas,$postacim,$csomagmegorzes,$egyeb);

// Setup the graph
$graph = new Graph(600,400,'auto');
$graph->SetScale("textlin");

$theme_class= new UniversalTheme;
$graph->SetTheme($theme_class);

//$graph->img->SetAntiAliasing(false);
$graph->title->Set('Napali melegedõ szolgáltatási görbe ('.$_GET["mikortol"].' - '.$_GET["meddig"].')');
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
$p1->value->SetFormat('%d');
$p1->value->Show();
$p1->SetColor("#3700FF");
//$p1->SetStyle('dotted');
$p1->SetLegend('Nappali Melegedõ');
$p1->mark->SetType(MARK_FILLEDCIRCLE,'',1.0);

/*
// Create the second line
$p2 = new LinePlot($datay2);
$graph->Add($p2);
$p2->value->HideZero();
$p2->value->SetFormat('%d');
$p2->value->Show();
$p2->SetColor("#FF0000");
//$p2->SetStyle('solid');
$p2->SetLegend('Utcai Szolgálat 2');
$p2->mark->SetType(MARK_UTRIANGLE,'',1.0);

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