<?



$elso_datumx = mysql_fetch_assoc(mysql_query("SELECT*FROM reszletek WHERE id = ".$hufnyi[id]." ORDER BY frissites_datum ASC LIMIT 1"));
$elso_datum = $elso_datumx['frissites_datum'];

/*
$startTimeStamp = strtotime($elso_datum);
$endTimeStamp = strtotime(date("Y-m-d"));
*/

//$startTimeStamp = strtotime("2012-02-15");

$startTimeStamp = strtotime($elso_datum);
$endTimeStamp = strtotime(date("Y-m-d"));

$timeDiff = abs($endTimeStamp - $startTimeStamp);

$numberDays = $timeDiff/86400;  // 86400 másodperc egy nap

// egész számmá alakítás
$numberDays = intval($numberDays);

//print $numberDays;

$ossz_szamitas = $numberDays;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
//$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' GROUP by frissites_datum");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1'");
$query->execute();
$query->store_result();
$ossz_plus = $query->num_rows;
$osszes = $ossz_plus;

//$ossz_plus = $nappali+$idoszakos+$tea+$ugyfel+$utca+$munka;

if ($ossz_plus>$numberDays) $ossz_plus = $numberDays;

$plus = $ossz_plus;
$minus = $ossz_szamitas-$ossz_plus;
 
$totalnumber = $plus + $minus;

if ($plus>0 || $minus>0) {  
 
$pluspercent = round(($plus / $totalnumber) * 100);
$minuspercent = round(($minus / $totalnumber) * 100);
}
$total = round($plus + $minus);
$totalVotes += $total;
 
echo '<div class="graphcont"><div class="graph" ><strong class="bar"  title="'.$elso_datum.' és '.date("Y-m-d").' között '.$osszes.' nap vett igénybe szolgáltatást." style="width:'.$pluspercent.'%;">'.$pluspercent.'%</strong></div></div><div class="clear"></div>';

//include("igazolvany_lejarat.php");
?>