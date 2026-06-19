<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	$ev = $_GET['ev'];

	if ($ev<2013) { die("Késõbbi évet kell megadni!"); }

							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi");
							$query->execute();
							$query->store_result();
							$letszam = $query->num_rows;
							mysqli_close($mysqli);
							
	print "<p align='center'><h1><i class=icon-trophy></i> ".$ev." év alkalmazottja díjat kapták</h1><small>A következõ kategóriákban:</small>";
	print "<p style='color:gold' align='left'><i class=icon-trophy></i> Elsõ helyezett </h1><small>alkalmazott neve</small>";
	print "<p style='color:silver' align='left'><i class=icon-trophy></i> Második helyezett </h1><small>alkalmazott neve</small>";
	print "<p style='color:brown' align='left'><i class=icon-trophy></i> Harmadik helyezett </h1><small>alkalmazott neve</small>";
	
	
	include("footer.php");
?>