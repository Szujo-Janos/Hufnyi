<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	$mikortol = $_GET['mikortol'];
	$meddig = $_GET['meddig'];
	
if ($_GET[terseg] < 90 ) { $terseg = "hufnyi.terseg = '".$_GET[terseg]."' AND"; } else { $terseg = ""; }


print "<p align='center'><div class='kimutatas'>";
print "<h2>".$szolgalat." kimutatás:</h2>";
print "Idõszak (".$mikortol." - ".$meddig.")</div>";
print "<p align='center'><div class='kimutatas'>";

if (!ISSET($_GET['mikortol'])) {
?>
<form name="form1">
<p>Melyik szolgáltatásban keressük 
<select name="adatbazis" size="1" style="text-align:center;">
        <option value="3">Nappali Melegedõ</option>
        <option value="2">Ügyfélfogadás</option>
        <option value="4">Idõszakos</option>
        <option value="5">Utca 1</option>
        <option value="6">Utca 2</option>
        <option value="7">Utca 3</option>
        <option value="9">Munkavállalási tanácsadás</option>
        <option value="1">Teajárat</option>
        <option value="99">Összes szolgáltatás</option>
</select>
Melyik térségben?
<select name="terseg" size="1">
		    <option selected value="99">Mindegy</option>
                    <option value="0">Tatabánya</option>
                    <option value="4">Tata</option>
                    <option value="5">Oroszlány</option>
                    <option value="6">Komárom</option>
</select></p>
<p>Mikortól meddig <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12"></p>
<p><input type="submit" name="ok" value="Lekérdezés"></p>
</form>
<?
} else {


$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
mysql_query("SET NAMES 'latin2'");
	
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.takaro = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowst = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.alafekvo = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsa = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.tea = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowstea = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.ruhapotlas = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsr = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.tisztalkodas = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsti = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.mosas = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsm = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.etel = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsme = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.melegites = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsmel = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.csomagmegorzes = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowscs = $query->num_rows;

		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.ugyintezes = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsugy = $query->num_rows;

$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.szocialis = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."' GROUP BY hufnyi.id");
		$query->execute();
		$query->store_result();
		$rowsszoc = $query->num_rows;
		
		//////////////////////////////////////////
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.takaro = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowst1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.alafekvo = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsa1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.tea = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowstea1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.ruhapotlas = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsr1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.tisztalkodas = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsti1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.mosas = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsm1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.etel = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsme1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.melegites = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsmel1 = $query->num_rows;
		
		
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.csomagmegorzes = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowscs1 = $query->num_rows;

		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.ugyintezes = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsugy1 = $query->num_rows;

$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE reszletek.szocialis = 'igen' AND reszletek.adatbazis = '".$_GET['adatbazis']."' AND ".$terseg."  reszletek.frissites_datum between '".$mikortol."' AND '".$meddig."'");
		$query->execute();
		$query->store_result();
		$rowsszoc1 = $query->num_rows;
	
/*
	
	$takaro = "Takaró: ".$rowst." db<br>";
	$alafekvo = "Aláfekvõ: ".$rowsa." db<br>";
	$tea = "Tea: ".$rowstea." db<br>";
	$ruhapotlas = "Ruhapótlás: ".$rowsr." db<br>";
	$tisztalkodas = "Tisztálkodás: ".$rowsti." db<br>";
	$mosas = "Mosás: ".$rowsm." db<br>";
	$etelmelegites = "Ételmelegítés: ".$rowsme." db<br>";
	$csomagmegorzes = "Csomagmegorzes: ".$rowscs." db<br>";
*/

	
	$takaro = $rowst;
	$alafekvo = $rowsa;
	$tea = $rowstea;
	$ruhapotlas = $rowsr;
	$tisztalkodas = $rowsti;
	$mosas = $rowsm;
	$etelmelegites = $rowsmel;
	$etel = $rowsme;
	$csomagmegorzes = $rowscs;
	$szocialis = $rowszoc;
	$ugyintezes = $rowugy;
	
	$takaro1 = $rowst1;
	$alafekvo1 = $rowsa1;
	$tea1 = $rowstea1;
	$ruhapotlas1 = $rowsr1;
	$tisztalkodas1 = $rowsti1;
	$mosas1 = $rowsm1;
	$etel1 = $rowsme1;
	$etelmelegites1 = $rowsmel1;
	$csomagmegorzes1 = $rowscs1;
	$szocialis1 = $rowszoc1;
	$ugyintezes1 = $rowugy1;
	
	
$tomb = array("Takaró"=>$takaro, "Aláfekvõ"=>$alafekvo, "Tea"=>$tea, "Ruhapótlás"=>$ruhapotlas, "Tisztálkodás"=>$tisztalkodas, "Mosás"=>$mosas, "Ételmelegítés"=>$etelmelegites, "Élelmiszer"=>$etel, "Csomagmegõrzés"=>$csomagmegorzes, "Ügyintézés"=>$rowsugy, "Szociális"=>$rowsszoc);
$tomb1 = array("Takaró"=>$takaro1, "Aláfekvõ"=>$alafekvo1, "Tea"=>$tea1, "Ruhapótlás"=>$ruhapotlas1, "Tisztálkodás"=>$tisztalkodas1, "Mosás"=>$mosas1, "Ételmelegítés"=>$etelmelegites1, "Élelmiszer"=>$etel1, "Csomagmegõrzés"=>$csomagmegorzes1, "Ügyintézés"=>$rowsugy1, "Szociális"=>$rowsszoc1);
arsort($tomb);
foreach ($tomb as $key => $val) {
if ($val>1) {
    echo "$key = <b>$val</b> fõ<br>";
	}
}
print "<p></p>";
arsort($tomb1);
foreach ($tomb1 as $key1 => $val1) {
if ($val1>1) {
	echo "$key1 = <b>$val1</b> alkalom/db<br>";
	}
}
}	
	print "</div>";
	print "<p align='left' class='noPrint'><a href='javascript:history.back()'>Vissza</a> | ".$nyomtat."</p>";
	include("footer.php");
?>