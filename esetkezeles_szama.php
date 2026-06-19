<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	print "<p align='center'><div class='kimutatas'>";
	print "<h1>Esetkezelés kimutatás</h1>";

function bejegyzes30($esetnev) {
   
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE() AND esetkezelo = '".$esetnev."'");
		$query->execute();
		$query->store_result();
		$af = $query->num_rows;
		print "<b>".$af." </b>";

}


function bejegyzes60($esetnev) {
   
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 60 DAY AND CURDATE() AND esetkezelo = '".$esetnev."'");
		$query->execute();
		$query->store_result();
		$af = $query->num_rows;
		print "<b>".$af." </b>";

}

function bejegyzes90($esetnev) {
   
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 90 DAY AND CURDATE() AND esetkezelo = '".$esetnev."'");
		$query->execute();
		$query->store_result();
		$af = $query->num_rows;
		print "<b>".$af." </b>";

}

		


	if (!ISSET($_GET[mikortol])) {
	
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '2'");
		$query->execute();
		$query->store_result();
		$ugyfelfogadas = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '3'");
		$query->execute();
		$query->store_result();
		$nappali = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '4'");
		$query->execute();
		$query->store_result();
		$idoszakos = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '5'");
		$query->execute();
		$query->store_result();
		$utca1 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '6'");
		$query->execute();
		$query->store_result();
		$utca2 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '7'");
		$query->execute();
		$query->store_result();
		$utca3 = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '9'");
		$query->execute();
		$query->store_result();
		$munka = $query->num_rows;
		
		$ugyfelfogadas = $query->num_rows;
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '10'");
		$query->execute();
		$query->store_result();
		$krizis = $query->num_rows;
		
		//////
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '2' GROUP BY id");
		$query->execute();
		$query->store_result();
		$ugyfelfogadasx = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '3' GROUP BY id");
		$query->execute();
		$query->store_result();
		$nappalix = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '4' GROUP BY id");
		$query->execute();
		$query->store_result();
		$idoszakosx = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '5' GROUP BY id");
		$query->execute();
		$query->store_result();
		$utca1x = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '6' GROUP BY id");
		$query->execute();
		$query->store_result();
		$utca2x = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '7' GROUP BY id");
		$query->execute();
		$query->store_result();
		$utca3x = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '9' GROUP BY id");
		$query->execute();
		$query->store_result();
		$munkax = $query->num_rows;
		
		$ugyfelfogadas = $query->num_rows;
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '10' GROUP BY id");
		$query->execute();
		$query->store_result();
		$krizisx = $query->num_rows;
		
		////
		
		
	
	print  "<form name='form1'><p><input type='text' name='mikortol' size='10' value='".date('Y-m-d')."'>-<input type='text' name='meddig' size='10' value='".date('Y-m-d')."'> melyik idõszak érdekel?</p>
<p><input type='text' name='minimum_alkalom' size='2' value='1'>Minimum bejegyzések száma</p>
<p>Szolgáltatásban keres<select name='adatbazis' size='1'>
<option value='2'>Ügyfélfogadás</option>
<option value='3'>Nappali melegedõ</option>
<option value='4'>Idõszakos férõhely</option>
<option value='5'>Utca 1</option>
<option value='6'>Utca 2</option>
<option value='7'>Utca 3</option>
<option value='9'>Munkavállalási tanácsadás</option>
<option selected value='99'>Összes</option>
</select>
<p>Melyik szolgálathoz tartozó ügyfelek között <select name='utca' size='1' style='text-align:center;'>
                    <option value='1'>1</option>
                    <option value='2'>2</option>
                    <option value='3'>3</option>
                    <option selected value='99'>Összes</option>
</select></p><br><input type='submit' name='ok' value='Ok'></form></div>";

	print "<p align='center'><div class='kimutatas_no'><h1>Esetkezelések aránya:</h1>
	Ügyfélfogadás: <b>".round(($ugyfelfogadas/$ugyfelfogadasx)*100)."%</b> | (".$ugyfelfogadas." bejegyzés ".$ugyfelfogadasx." fõre vetítve)
	<br>Nappali melegedõ: <b>".round(($nappali/$nappalix)*100)."%</b> | (".$nappali." bejegyzés ".$nappalix." fõre vetítve)
	<br>Idõszakos férõhely: <b>".round(($idoszakos/$idoszakosx)*100)."%</b> | (".$idoszakos." bejegyzés ".$idoszakosx." fõre vetítve)
	<br>Utcai szolgálat 1: <b>".round(($utca1/$utca1x)*100)."%</b> | (".$utca1." bejegyzés ".$utca1x." fõre vetítve)
	<br>Utca szolgálat 2: <b>".round(($utca2/$utca2x)*100)."%</b> | (".$utca2." bejegyzés ".$utca2x." fõre vetítve)
	<br>Utca szolgálat 3: <b>".round(($utca3/$utca3x)*100)."%</b> | (".$utca3." bejegyzés ".$utca3x." fõre vetítve)
	<br>Munkavállalási tanácsadás: <b>".round(($munka/$munkax)*100)."%</b> | (".$munka." bejegyzés ".$munkax." fõre vetítve)</div>";

print "<p align='center'><div class='kimutatas_no'><table border='0' width='100%'><tr>

	<td width='33%'><h2>Esetkezelések száma az elmúlt 30 napban:</h2>";

	$esetkezelok_query = mysql_query("SELECT * FROM members WHERE aktiv!= 0 AND kozter!= 1 AND szint < 9 ORDER BY username") or die(mysql_error());
			while($esetkezelok = mysql_fetch_array( $esetkezelok_query )) {
				$esetnevx = $esetkezelok['username'];
		print $esetnevx." : ";
		print bejegyzes30($esetnevx);
		print "db<br />";
											}
	
print "</td><td width='33%'><h2>Esetkezelések száma az elmúlt 60 napban:</h2>";

	$esetkezelok_query = mysql_query("SELECT * FROM members WHERE aktiv!= 0 AND kozter!= 1 AND szint < 9 ORDER BY username") or die(mysql_error());
			while($esetkezelok = mysql_fetch_array( $esetkezelok_query )) {
				$esetnevx = $esetkezelok['username'];
		print $esetnevx." : ";
		print bejegyzes60($esetnevx);
		print "db<br />";
											}
	
print "</td><td width='33%'><h2>Esetkezelések száma az elmúlt 90 napban:</h2>";

	$esetkezelok_query = mysql_query("SELECT * FROM members WHERE aktiv!= 0 AND kozter!= 1 AND szint < 9 ORDER BY username") or die(mysql_error());
			while($esetkezelok = mysql_fetch_array( $esetkezelok_query )) {
				$esetnevx = $esetkezelok['username'];
		print $esetnevx." : ";
		print bejegyzes90($esetnevx);
		print "db<br />";
											}
print "</td></tr></table></div>";

	} else {
	
	print "<p>A <b>".$_GET['mikortol']." - ".$_GET['meddig']."</b> közötti idõszakban legalább <b>".$_GET['minimum_alkalom']."db</b> esetbejegyzést kapot ügyfelek listája:</p>";
	print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";

		$i=1;

print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";

if ($_GET['adatbazis']<98)	{ $db="esetkezeles.adatbazis = '$_GET[adatbazis]' AND"; }	else { $db=""; }
if (ISSET($_GET['utca'])) { $utca = "AND hufnyi.szolgalat = $_GET[utca]"; }
if ($_GET['utca']>98) { $utca = ""; }
	
$data = mysql_query("SELECT * FROM esetkezeles INNER JOIN hufnyi ON esetkezeles.id = hufnyi.id WHERE $db esetkezeles.frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' $utca GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());

while($hufnyi = mysql_fetch_array( $data )) {	

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE id =".$hufnyi['id']."");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE id =".$hufnyi['id']." AND frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]'");
		$query->execute();
		$query->store_result();
		$rowsxy = $query->num_rows;
		
			
if ($rowsxy >= $_GET['minimum_alkalom']) {
					
					
					$s ++;
   					if ($s<=4)
   					{
					
	print "<td width='25%'>";
	print $i++.". <a href='esetkezeles_datum_szerint.php?id=".$hufnyi['id']."&mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig']."' title='Azonosító: [USZ/".$hufnyi['id']."]'><b>".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."</b> [<strong>".$rowsxy."</strong>/".$rows."]</a><br />";
	print "</td>";
											} else {
	echo '</tr><tr>';
	print "<td width='25%'>";
	print $i++.". <a href='esetkezeles_datum_szerint.php?id=".$hufnyi['id']."&mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig']."' title='Azonosító: [USZ/".$hufnyi['id']."]'><b>".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."</b> [<strong>".$rowsxy."</strong>/".$rows."]</a><br />";
	print "</td>";
	$s = 1;
	
												}	} }
										echo '</tr></table></div>';	
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
	}

	
	include("footer.php");
?>