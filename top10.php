<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
//	echo $header;
//	echo $bar;
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi");
							$query->execute();
							$query->store_result();
							$letszam = $query->num_rows;
							mysqli_close($mysqli);
							
	print "<p align='center'><h1>TOP ".$letszam." ügyfél</h1>";
	
	/*
	
	if (!ISSET($_GET['ok'])) {
	
?>
<form name="form1">
	<p>Mikort&oacute;l meddig <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12"></p>
    <p><input type="submit" name="ok" value="Ok"></p>
</form></div>
<?
} else {
 */
 
 							
 			$cnt = 1;
			$sorsz = 1;
			
			
						$dat =mysql_query("SELECT * FROM  hufnyi");						

	
//			$tomb = array();
			while($data = mysql_fetch_array($dat)) {
				
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$data['id']." AND frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' AND kesz='1'");
							$query->execute();
							$query->store_result();
							$ossz_interv_id = $query->num_rows;


//							$tomb = array($data['vezeteknev']=>$ossz_interv_id);
							
							$tomb = array($ossz_interv_id);
							
							arsort($tomb);
							foreach ($tomb as $x) {
							}
							
							for ($n=1 ; $n<=1; $n++) {						
					
				if ($x != '') {
					print $sorsz++.". ".$data['vezeteknev']." ".$data['keresztnev']." [".$data['tajszam']."] (<b>".$x."</b>)<br/>";
			 } 
					 }
						
/*
							
							
							foreach ($tomb as $y){
																
								print $sorsz++.". ".$data['vezeteknev']." ".$data['keresztnev']." (<b>".$y."</b>)<br/>";
// leválogatás								if($cnt % 5 == 0) echo "<br><hr><br>";
								$cnt++;
							 
							}
							}
		/*					
											
for ($n=1 ; $n<=10; $n++) {						
					
				if ($y != '') {
					print $sorsz++.". ".$data['vezeteknev']." [id-".$data['id']."] (".$y.")<br/>";
			 } 
					 }
											
	}
*/
						
	 }
	
//	mysqli_close($mysqli);
	include("footer.php");
?>