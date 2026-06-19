<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
//	echo $bar;
	
//print "<div class='kimutatas_no'>";
//print "<h1>Teajárat kimutatás megállók szerint</h1><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával készült.</i></div>";

$hol = $_GET['hol'];



//	$sqlw = 'SELECT * FROM hka WHERE frissites_datum BETWEEN "2014-11-01" AND "2015-03-31" AND adatbazis = '.$hol.' order by frissites_datum';
	$sqlw = 'SELECT * FROM hka WHERE frissites_datum BETWEEN "2014-11-01" AND "2015-03-31" AND adatbazis IN (5,6) order by frissites_datum';
	$sql = mysql_query($sqlw);

print "<table align=center id='pattern-style-a'>";
print "<thead><tr><td colspan=3><h1>Teajárat kimutatás megállók szerint</h1><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával készült.</i><p><hr></p></td></tr></thead>";
	
		while($row = mysql_fetch_array($sql)) {


$ujdatum = $row['frissites_datum'];



			
			
			$city_data = mysql_query("SELECT * FROM helyszin WHERE hid = '$row[hid]'") or die(mysql_error());
			$varosx = mysql_fetch_array( $city_data );

					
				



				$result = mysql_query("SELECT sum(teajarat) FROM hka where frissites_datum ='$row[frissites_datum]' AND adatbazis IN (5,6) AND tipus = 1");
				
				if (!$result) {  
  die(mysql_error());  
}  
				$query_data=mysql_fetch_assoc($result);
				$total_tea = (float) $query_data["sum(teajarat)"];
				
				$result = mysql_query("SELECT sum(teajarat) FROM hka where frissites_datum BETWEEN '2014-11-01' AND '2015-03-31' AND adatbazis IN (5,6) AND tipus = 1");
				if (!$result) {  
  die(mysql_error());  
}  
				$query_data=mysql_fetch_assoc($result);
				$ossz_tea = (float) $query_data["sum(teajarat)"];


	
								if ($total_tea > 0) {
								
									
										print "<tr><td>".$ujdatum."</td>";
										print "<td>Tatabánya, ".$varosx['helyszin']."</td>";
									//	print "<td>".$total_tea."</td></tr>";
										print "<td>".$row['teajarat']." fõ</td></tr>";
										

													
													}
													
		}
			
		
		print "<tr><td align=center colspan='2'><b>Összesen: ".$ossz_tea." fõ / átlag ".round($ossz_tea/151)." fõ</b></td></tr>";									
	
		print "</table>";
//	print "</div>";
//	print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
	
	
		
	include("footer.php");
?>