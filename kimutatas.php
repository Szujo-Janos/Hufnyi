<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;

if (ISSET($sor)) {
$cyell = mysql_query("SELECT SUM(teajarat) AS tea FROM teruleti_munka WHERE adatbazis='5'"); 

$cardyell=mysql_fetch_assoc($cyell); 

echo $cardyell['yellsum']; 
} else {	
	
	if ((ISSET($_GET['honnan'])) || (ISSET($_GET['fuggveny'])) || (ISSET($_GET['ertek'])) || (ISSET($_GET['groupby']))) {
	
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM ".$_GET['honnan']." WHERE ".$_GET['fuggveny']." = '".$_GET['ertek']."' GROUP BY ".$_GET['groupby']."");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
	print "<div class='centered' id='my-timer'>";
	
	
	print $rows." fõ";
	
	print "</div>";
	
	} else {
?>
<p align="center"><b>Használható Függvények:</b></p>
<p align="center">$query = $mysqli-&gt;prepare("SELECT * FROM ".$_GET['honnan']." WHERE ".$_GET['fuggveny']." = '".$_GET['ertek']."'  GROUP BY ".$_GET['groupby']."");</p>
<?
}
}
	include("footer.php");
?>