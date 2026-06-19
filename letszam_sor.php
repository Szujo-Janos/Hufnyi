<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;

//if ((ISSET($_GET['honnan'])) || (ISSET($_GET['fuggveny'])) || (ISSET($_GET['ertek'])) || (ISSET($_GET['mit']))) {

//$cyell = mysql_query("SELECT SUM(".$_GET['mit'].") AS tea FROM ".$_GET['honnan']." WHERE ".$_GET['fuggveny']."='".$_GET['ertek']."'"); 

$cyell = mysql_query("SELECT SUM(gondozo_1) AS tea FROM hufnyi WHERE beallitva ='1' AND frissites_datum BETWEEN '2012-01-01' AND '2012-09-30'");

$cardyell=mysql_fetch_assoc($cyell); 

echo $cardyell['tea']; 

//	} else {
?>
<p align="center"><b>Használható Függvények:</b></p>
<p align="center">$cyell = mysql_query("SELECT SUM($_GET['mit']) AS tea FROM $_GET['honnan'] WHERE $_GET['fuggveny']='$_GET['ertek']'");</p>
<?
// }
	include("footer.php");
?>