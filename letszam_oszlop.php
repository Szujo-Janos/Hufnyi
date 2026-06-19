<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;

	print "<p align='center'><div class='kimutatas'>";
	print "<h1>NRSZH negyedéves jelentéshez összesítõ</h1>";

	if (!ISSET($_GET['mikortol'])) {
	
	print  "<form name='form1'><p><input type='text' name='mikortol' size='10' value='".date('Y-m-d')."'>-<input type='text' name='meddig' size='10' value='".date('Y-m-d')."'> melyik idõszak érdekel? <br><input type='submit' name='ok' value='Ok'></p></form></div>";
	} else {
	
	print "<strong>Vizsgált idõszak: </strong>(".$_GET['mikortol']." és ".$_GET['meddig']." között)<br>";
	print "</p><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
	print "<p align='center'><div class='kimutatas'>";
/*	
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM ".$_GET['honnan']." WHERE ".$_GET['fuggveny']." = '".$_GET['ertek']."' AND frissites_datum > '".$_GET['datum']."' GROUP BY ".$_GET['groupby']."");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
	print "<div class='centered' id='my-timer'>";
	
	print $_GET['honnan']." > ".$_GET['datum'];
	print "<br><b>".$rows." fõ</b>";
	
	print "</div>";
	
	
}
*/
// gondozó 1
		

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '5' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_uj = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '5' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt = $query->num_rows;
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$ossz = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '5' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_reg = $query->num_rows;
			
			
	print "Szolgálat: <b>Utcai Szociális Munka Szolgálat 1.</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$rows." fõ</b> vett igénybe szolgáltatást összesen ".$ossz." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_reg."</b> fõ, régi <b>".($rows-$uj_reg)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_uj."</b> fõ, a régiek közül <b>".($elhunyt-$elhunyt_uj)."</b> fõ.";
	print "<br>---------------------------------</p>";

	
	//// gondozó 2
	
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '6' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_uj = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '6' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt = $query->num_rows;
		////
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$ossz = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '6' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_reg = $query->num_rows;
			
			
	print "Szolgálat: <b>Utcai Szociális Munka Szolgálat 2.</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$rows." fõ</b> vett szolgáltatást összesen ".$ossz." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_reg."</b> fõ, régi <b>".($rows-$uj_reg)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_uj."</b> fõ, a régiek közül <b>".($elhunyt-$elhunyt_uj)."</b> fõ.";
	print "<br>---------------------------------</p>";
	
	//// gondozó 3
	
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '7' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_uj = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '7' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt = $query->num_rows;
		////
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$ossz = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '7' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_reg = $query->num_rows;
			
			
	print "Szolgálat: <b>Utcai Szociális Munka Szolgálat 3.</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$rows." fõ</b> vett igénybe szolgáltatást összesen ".$ossz." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_reg."</b> fõ, régi <b>".($rows-$uj_reg)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_uj."</b> fõ, a régiek közül <b>".($elhunyt-$elhunyt_uj)."</b> fõ.";
	print "<br>---------------------------------</p>";
	
	//// nappali melegedõ
	
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '3' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_uj = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '3' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt = $query->num_rows;
		////
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '3' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$ossz = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '3' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_reg = $query->num_rows;
			
			
	print "Szolgálat: <b>Nappali Melegedõ</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$rows." fõ</b> vett igénybe szolgáltatást összesen ".$ossz." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_reg."</b> fõ, régi <b>".($rows-$uj_reg)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_uj."</b> fõ, a régiek közül <b>".($elhunyt-$elhunyt_uj)."</b> fõ.";
	print "<br>---------------------------------</p>";
	
	/// Idõszakos

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '4' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '4' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_uj = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '4' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt = $query->num_rows;
		////
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '4' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$ossz = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '4' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_reg = $query->num_rows;
			
			
	print "Szolgálat: <b>Idõszakos Férõhely</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$rows." fõ</b> vett igénybe szolgáltatást összesen ".$ossz." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_reg."</b> fõ, régi <b>".($rows-$uj_reg)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_uj."</b> fõ, a régiek közül <b>".($elhunyt-$elhunyt_uj)."</b> fõ.";
	print "<br>---------------------------------</p>";
	
	/// Ügyfélfogadás

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '2' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '2' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_uj = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '2' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt = $query->num_rows;
		////
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '2' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$ossz = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '2' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_reg = $query->num_rows;
			
			
	print "Szolgálat: <b>Ügyfélfogadás</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$rows." fõ</b> vett igénybe szolgáltatást összesen ".$ossz." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_reg."</b> fõ, régi <b>".($rows-$uj_reg)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_uj."</b> fõ, a régiek közül <b>".($elhunyt-$elhunyt_uj)."</b> fõ.";
	print "<br>---------------------------------</p>";
	
	//// Munkaügy
	
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '9' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY id");
		$query->execute();
		$query->store_result();
		$row9s = $query->num_rows;
		///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '9' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhunyt_u9j = $query->num_rows;
			///
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt = 'igen' AND kesz = '1' AND reszletek.adatbazis = '9' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$elhuny9t = $query->num_rows;
		////
		////
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE kesz = '1' AND adatbazis = '9' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
		$query->execute();
		$query->store_result();
		$oss9z = $query->num_rows;
		////
	
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis = '9' AND hufnyi.regisztracio_ideje BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY hufnyi.id");
			$query->execute();
			$query->store_result();
			$uj_re9g = $query->num_rows;
			
			
	print "Szolgálat: <b>Munkavállalási Tanácsadás</b>";
	print "<br>Intervallum: (<b>".$_GET['mikortol']." - ".$_GET['meddig']."</b>)";
	print "<br><b>".$row9s." fõ</b> vett igénybe szolgáltatást összesen ".$oss9z." alkalommal.";
	print "<br>Ebbõl új regisztrált <b>".$uj_re9g."</b> fõ, régi <b>".($row9s-$uj_re9g)."</b> fõ, elhunyt az újak közül <b>".$elhunyt_u9j."</b> fõ, a régiek közül <b>".($elhuny9t-$elhunyt_u9j)."</b> fõ.";
	print "<br>---------------------------------</p>";
	print "</div></div>";
	print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
	
	}


	include("footer.php");
?>