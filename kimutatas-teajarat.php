<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
//	echo $bar;
	
//print "<div class='kimutatas_no'>";
//print "<h1>Ügyfél statisztika elérés helye szerint</h1><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával készült.</i></div>";
//print "<div class='kimutatas_no'>";

$hol = $_GET['hol'];


$sqlw = 'SELECT * FROM hka INNER JOIN helyszin ON hka.hid = helyszin.hid WHERE hka.frissites_datum BETWEEN "2013-11-01" AND "2014-04-31" AND hka.adatbazis = '.$hol.' AND hka.tipus = 1 ORDER BY frissites_datum';


$sql = mysql_query($sqlw);
print "<b>Teajárat részletezés (Utca 3)</b><div class='kimutatas_no'>";
//print "<table id='pattern-style-a'><tr>";
print '<table width="100%">';
	while($row = mysql_fetch_array($sql)) {


		$helyszin = $row['hid'];

		$dataxxx = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$row['cit_id']."'");
		$varosx = mysql_fetch_array( $dataxxx );

				$result = mysql_query("SELECT sum(teajarat) FROM hka where frissites_datum ='".$row['frissites_datum']."' AND adatbazis = ".$hol." AND tipus = 1 AND hid = ".$helyszin."");
				
				if (!$result) {  
  die(mysql_error());  
}  
				$query_data=mysql_fetch_assoc($result);
				$total_tea = (float) $query_data["sum(teajarat)"];
				
				$result = mysql_query("SELECT sum(teajarat) FROM hka where frissites_datum BETWEEN '2013-11-01' AND '2014-04-31' AND adatbazis = ".$hol." AND tipus = 1");
				if (!$result) {  
  die(mysql_error());  
}  
				$query_data=mysql_fetch_assoc($result);
				$ossz_tea = (float) $query_data["sum(teajarat)"];




		
								if ($total_tea > 0) {
								
				
				$width = 0;
				$i ++;
   				if ($i<=5)
   				{
		print "<td width=".$width."%></td>";
		print "<td>".$row['frissites_datum']."</td>";
		print "<td>".$varosx['cit_name'].", ".$row['helyszin']."</td>";
		print "<td>".$total_tea."</td>";
		print "</div>";

						} else {
					
		echo '</tr><tr>';
		print "<td width=".$width."%></td>";
		print "<td>".$row['frissites_datum']."</td>";
		print "<td>".$varosx['cit_name'].", ".$row['helyszin']."</td>";
		print "<td>".$total_tea."</td>";
		print "</div>";

		
		$i = 1;
													
								}
													
					} 								
													}
			
		print "</tr>";
		print "<tr><td align=center colspan='20'><b>Összesen: ".$ossz_tea." fõ / átlag ".round($ossz_tea/104)." fõ</b></td></tr>";									
	
		print "</table>";
		
//	print "</div>";
//	print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
	
	
		
	include("footer.php");
?>