<? 
	require("auth.php");
	require("inc.php");
	echo $header;
	echo $bar;
	
if ($_GET['hol'] == '3') { $szolgalat = "Nappali melegedõ"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	if ($_GET['hol'] == '2') { $szolgalat = "Ügyfélfogadás"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	if ($_GET['hol'] == '4') { $szolgalat = "Zsilipszoba"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	
	if ($_GET['hol'] == '5') { $szolgalat = "Utcai szolgálat 1"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	if ($_GET['hol'] == '6') { $szolgalat = "Utcai szolgálat 2"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	if ($_GET['hol'] == '7') { $szolgalat = "Utcai szolgálat 3"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	
//	if ($_GET['hol'] == '5') { $szolgalat = "Utcai szolgálat 1"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND reszletek.tea='igen' AND"; }
//	if ($_GET['hol'] == '6') { $szolgalat = "Utcai szolgálat 2"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND reszletek.tea='igen' AND"; }
//	if ($_GET['hol'] == '7') { $szolgalat = "Utcai szolgálat 3"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND reszletek.tea='igen' AND"; }

	if ($_GET['hol'] == '9') { $szolgalat = "Munkavállalási tanácsadás"; $holkeres = "reszletek.adatbazis ='".$_GET['hol']."' AND"; }
	if ($_GET['hol'] == '99') { $szolgalat = "Összes szolgáltatás"; $holkeres = ""; }
	

$ma = date('Y');
$mikor_18 = ($ma-18);
$mikor_24 = ($ma-24);
$mikor_25 = ($ma-25);
$mikor_29 = ($ma-29);
$mikor_30 = ($ma-30);
$mikor_34 = ($ma-34);
$mikor_35 = ($ma-35);
$mikor_39 = ($ma-39);
$mikor_40 = ($ma-40);
$mikor_44 = ($ma-44);
$mikor_45 = ($ma-45);
$mikor_49 = ($ma-49);
$mikor_50 = ($ma-50);
$mikor_54 = ($ma-54);
$mikor_55 = ($ma-55);
$mikor_59 = ($ma-59);
$mikor_60 = ($ma-60);
$mikor_64 = ($ma-64);
$mikor_65 = ($ma-65);
$mikor_69 = ($ma-69);
$mikor_70 = ($ma-70);
$mikor_74 = ($ma-74);
$mikor_75 = ($ma-75);
$mikor_79 = ($ma-79);
$mikor_80 = ($ma-80);
$mikor_84 = ($ma-84);
$mikor_85 = ($ma-85);
$mikor_89 = ($ma-89);
$mikor_90 = ($ma-90);
$mikor_100 = ($ma-100);

if (($_GET['terseg']) == '4') $terseg = "Tata";
if (($_GET['terseg']) == '6') $terseg = "Komárom";
if (($_GET['terseg']) == '5') $terseg = "Oroszlány";
	
print "<p align='center'><div class='kimutatas'>";
print "<h1>Szolgáltatást igénybe vevõk statisztikai bontása (".$terseg." térség):</h1>";

if (!ISSET($_GET['ok'])) {
	
?>
<form name="form1">
	<p>Mikortól meddig <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12"></p>
    <p>Melyik szolgáltatásban keressük <select name="hol" size="1">
        <option value="3">Nappali Melegedõ</option>
        <option value="2">Ügyfélfogadás</option>
        <option value="4">Idõszakos</option>
        <option value="5">Utca 1</option>
        <option value="6">Utca 2</option>
        <option value="7">Utca 3</option>
        <option value="9">Munkavállalási tanácsadás</option>
		<option value="99">Összesben</option>
</select></p>
    <p><input type="submit" name="ok" value="Ok"></p>
</form></div>
<?
						} else {
						
//						if ($_GET['hol']=='99')

///
$mysqli = new mysqli('localhost', 'hufnyi_db', 'CHANGE_ME_DB_PASSWORD', 'hufnyi_db');
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 2 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_2 = $query->num_rows;
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 3 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_3 = $query->num_rows;
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 5 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_5 = $query->num_rows;
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 6 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_6 = $query->num_rows;
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 7 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_7 = $query->num_rows;
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 4 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_4 = $query->num_rows;
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = 9 AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_9 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY frissites_datum");
			$query->execute();
			$query->store_result();
			$igenybevetel_nap_99 = $query->num_rows;
///
if ($_GET['hol'] == '3') $igenybevetel_nap = $igenybevetel_nap_3;
	if ($_GET['hol'] == '2') $igenybevetel_nap = $igenybevetel_nap_2;
	if ($_GET['hol'] == '4') $igenybevetel_nap = $igenybevetel_nap_4;
	if ($_GET['hol'] == '5') $igenybevetel_nap = $igenybevetel_nap_5;
	if ($_GET['hol'] == '6') $igenybevetel_nap = $igenybevetel_nap_6;
	if ($_GET['hol'] == '7') $igenybevetel_nap = $igenybevetel_nap_7;
	if ($_GET['hol'] == '9') $igenybevetel_nap = $igenybevetel_nap_9;
	if ($_GET['hol'] == '99') $igenybevetel_nap = $igenybevetel_nap_99;
	

	
///

print "A kor szerinti bontásnál a rendszer az évet veszi csak figyelembe, a hónapokat, napokat nem. Emiatt a lenti adatok csak tájékoztató jellegûek.</div>";

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
			$query->execute();
			$query->store_result();
			$igenybevetel_szama = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevok_szama = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi'");
			$query->execute();
			$query->store_result();
			$igenybevetel_alkalom_ferfi = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi'");
			$query->execute();
			$query->store_result();
			$igenybevetel_alkalom_no = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no = $query->num_rows;

// kor szerinti bontás nõ

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_24."' AND '".$mikor_18."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_18_24 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_29."' AND '".$mikor_25."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_25_29 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_34."' AND '".$mikor_30."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_30_34 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_39."' AND '".$mikor_35."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_35_39 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_44."' AND '".$mikor_40."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_40_44 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_49."' AND '".$mikor_45."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_45_49 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_54."' AND '".$mikor_50."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_50_54 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_59."' AND '".$mikor_55."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_55_59 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_64."' AND '".$mikor_60."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_60_64 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_69."' AND '".$mikor_65."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_65_69 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_74."' AND '".$mikor_70."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_70_74 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_79."' AND '".$mikor_75."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_75_79 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_84."' AND '".$mikor_80."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_80_84 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_89."' AND '".$mikor_85."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_85_89 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_100."' AND '".$mikor_90."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_90_100 = $query->num_rows;
			
			
//// férfi

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_24."' AND '".$mikor_18."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_18_24 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_29."' AND '".$mikor_25."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_25_29 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_34."' AND '".$mikor_30."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_30_34 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_39."' AND '".$mikor_35."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_35_39 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_44."' AND '".$mikor_40."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_40_44 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_49."' AND '".$mikor_45."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_45_49 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_54."' AND '".$mikor_50."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_50_54 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_59."' AND '".$mikor_55."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_55_59 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_64."' AND '".$mikor_60."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_60_64 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_69."' AND '".$mikor_65."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_65_69 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_74."' AND '".$mikor_70."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_70_74 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_79."' AND '".$mikor_75."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_75_79 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_84."' AND '".$mikor_80."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_80_84 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_89."' AND '".$mikor_85."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_85_89 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND terseg='".$_GET[terseg]."' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_100."' AND '".$mikor_90."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_90_100 = $query->num_rows;
			
////
/// ELHUNYTAK
///

// kor szerinti bontás nõ

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_24."' AND '".$mikor_18."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_18_24 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_29."' AND '".$mikor_25."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_25_29 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_34."' AND '".$mikor_30."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_30_34 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_39."' AND '".$mikor_35."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_35_39 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_44."' AND '".$mikor_40."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_40_44 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_49."' AND '".$mikor_45."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_45_49 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_54."' AND '".$mikor_50."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_50_54 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_59."' AND '".$mikor_55."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_55_59 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_64."' AND '".$mikor_60."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_60_64 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_69."' AND '".$mikor_65."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_65_69 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_74."' AND '".$mikor_70."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_70_74 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_79."' AND '".$mikor_75."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_75_79 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_84."' AND '".$mikor_80."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_80_84 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_89."' AND '".$mikor_85."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_85_89 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme != 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_100."' AND '".$mikor_90."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_no_elhunyt_90_100 = $query->num_rows;
			
			
//// férfi

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_24."' AND '".$mikor_18."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_18_24 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_29."' AND '".$mikor_25."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_25_29 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_34."' AND '".$mikor_30."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_30_34 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_39."' AND '".$mikor_35."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_35_39 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_44."' AND '".$mikor_40."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_40_44 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_49."' AND '".$mikor_45."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_45_49 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_54."' AND '".$mikor_50."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_50_54 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_59."' AND '".$mikor_55."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_55_59 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_64."' AND '".$mikor_60."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_60_64 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_69."' AND '".$mikor_65."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_65_69 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_74."' AND '".$mikor_70."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_70_74 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_79."' AND '".$mikor_75."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_75_79 = $query->num_rows;
			
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_84."' AND '".$mikor_80."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_80_84 = $query->num_rows;
	
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_89."' AND '".$mikor_85."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_85_89 = $query->num_rows;
		
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE elhunyt='igen' AND  terseg='".$_GET[terseg]."' AND kesz = '1' AND ".$holkeres." reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."' AND hufnyi.neme = 'férfi' AND year(hufnyi.szul_ido) BETWEEN '".$mikor_100."' AND '".$mikor_90."' GROUP BY reszletek.id");
			$query->execute();
			$query->store_result();
			$igenybevevo_ferfi_elhunyt_90_100 = $query->num_rows;
			
////
////

$atlag_nap = ($igenybevetel_szama/$igenybevetel_nap);
$atlag_nap = round($atlag_nap,1);

$atlag_fo = (($igenybevevok_szama*$igenybevetel_nap)/$igenybevetel_szama);
$atlag_fo = round($atlag_fo,1);

print "<p align='center'><div class='kimutatas'>";
print "A szolgáltatást (<b>".$szolgalat."</b>) <i>".$_GET[mikortol]." és ".$_GET[meddig]."</i> között összesen <b>".$igenybevevok_szama." fõ</b> vette igénybe <b>".$igenybevetel_szama."</b> alkalommal <b>".$igenybevetel_nap."</b> napon keresztül. Ez átlagosan <b>".$atlag_nap."</b> szolgáltatás naponta.";
print "<br />";
print "<b>".$igenybevetel_alkalom_ferfi."</b> alkalommal <b>".$igenybevevo_ferfi."</b> ".$ferfi." és <b>".$igenybevetel_alkalom_no."</b> alkalommal <b>".$igenybevevo_no."</b> ".$no." az alábbi bontásban:";

print "<p></p>";
/////
print "<table>";
 
if (($igenybevevo_no_18_24+$igenybevevo_ferfi_18_24) != '0') { print "<tr><td>".$mikor_24."-".$mikor_18." (".($ma-$mikor_18)."-".($ma-$mikor_24)." év)</td><td> ".$no." <b>".$igenybevevo_no_18_24." / &#10014; ".$igenybevevo_no_elhunyt_18_24."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_18_24." / &#10014; ".$igenybevevo_ferfi_elhunyt_18_24; 
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_25_29+$igenybevevo_ferfi_25_29) != '0') { print "<tr><td>".$mikor_29."-".$mikor_25." (".($ma-$mikor_25)."-".($ma-$mikor_29)." év)</td><td> ".$no." <b>".$igenybevevo_no_25_29." / &#10014; ".$igenybevevo_no_elhunyt_25_29."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_25_29." / &#10014; ".$igenybevevo_ferfi_elhunyt_25_29; 
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_30_34+$igenybevevo_ferfi_30_34) != '0') { print "<tr><td>".$mikor_34."-".$mikor_30." (".($ma-$mikor_30)."-".($ma-$mikor_34)." év)</td><td> ".$no." <b>".$igenybevevo_no_30_34." / &#10014; ".$igenybevevo_no_elhunyt_30_34."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_30_34." / &#10014; ".$igenybevevo_ferfi_elhunyt_30_34;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_35_39+$igenybevevo_ferfi_35_39) != '0') { print "<tr><td>".$mikor_39."-".$mikor_35." (".($ma-$mikor_35)."-".($ma-$mikor_39)." év)</td><td> ".$no." <b>".$igenybevevo_no_35_39." / &#10014; ".$igenybevevo_no_elhunyt_35_39."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_35_39." / &#10014; ".$igenybevevo_ferfi_elhunyt_35_39;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_40_44+$igenybevevo_ferfi_40_44) != '0') { print "<tr><td>".$mikor_44."-".$mikor_40." (".($ma-$mikor_40)."-".($ma-$mikor_44)." év)</td><td> ".$no." <b>".$igenybevevo_no_40_44." / &#10014; ".$igenybevevo_no_elhunyt_40_44."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_40_44." / &#10014; ".$igenybevevo_ferfi_elhunyt_40_44;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_45_49+$igenybevevo_ferfi_45_49) != '0') { print "<tr><td>".$mikor_49."-".$mikor_45." (".($ma-$mikor_45)."-".($ma-$mikor_49)." év)</td><td> ".$no." <b>".$igenybevevo_no_45_49." / &#10014; ".$igenybevevo_no_elhunyt_45_49."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_45_49." / &#10014; ".$igenybevevo_ferfi_elhunyt_45_49;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_50_54+$igenybevevo_ferfi_50_54) != '0') { print "<tr><td>".$mikor_54."-".$mikor_50." (".($ma-$mikor_50)."-".($ma-$mikor_54)." év)</td><td> ".$no." <b>".$igenybevevo_no_50_54." / &#10014; ".$igenybevevo_no_elhunyt_50_54."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_50_54." / &#10014; ".$igenybevevo_ferfi_elhunyt_50_54;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_55_59+$igenybevevo_ferfi_55_59) != '0') { print "<tr><td>".$mikor_59."-".$mikor_55." (".($ma-$mikor_55)."-".($ma-$mikor_59)." év)</td><td> ".$no." <b>".$igenybevevo_no_55_59." / &#10014; ".$igenybevevo_no_elhunyt_55_59."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_55_59." / &#10014; ".$igenybevevo_ferfi_elhunyt_55_59;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_60_64+$igenybevevo_ferfi_60_64) != '0') { print "<tr><td>".$mikor_64."-".$mikor_60." (".($ma-$mikor_60)."-".($ma-$mikor_64)." év)</td><td> ".$no." <b>".$igenybevevo_no_60_64." / &#10014; ".$igenybevevo_no_elhunyt_60_64."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_60_64." / &#10014; ".$igenybevevo_ferfi_elhunyt_60_64;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_65_69+$igenybevevo_ferfi_65_69) != '0') { print "<tr><td>".$mikor_69."-".$mikor_65." (".($ma-$mikor_65)."-".($ma-$mikor_69)." év)</td><td> ".$no." <b>".$igenybevevo_no_65_69." / &#10014; ".$igenybevevo_no_elhunyt_65_69."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_65_69." / &#10014; ".$igenybevevo_ferfi_elhunyt_65_69;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_70_74+$igenybevevo_ferfi_70_74) != '0') { print "<tr><td>".$mikor_74."-".$mikor_70." (".($ma-$mikor_70)."-".($ma-$mikor_74)." év)</td><td> ".$no." <b>".$igenybevevo_no_70_74." / &#10014; ".$igenybevevo_no_elhunyt_70_74."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_70_74." / &#10014; ".$igenybevevo_ferfi_elhunyt_70_74;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_75_79+$igenybevevo_ferfi_75_79) != '0') { print "<tr><td>".$mikor_79."-".$mikor_75." (".($ma-$mikor_75)."-".($ma-$mikor_79)." év)</td><td> ".$no." <b>".$igenybevevo_no_75_79." / &#10014; ".$igenybevevo_no_elhunyt_75_79."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_75_79." / &#10014; ".$igenybevevo_ferfi_elhunyt_75_79;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_80_84+$igenybevevo_ferfi_80_84) != '0') { print "<tr><td>".$mikor_84."-".$mikor_80." (".($ma-$mikor_80)."-".($ma-$mikor_84)." év)</td><td> ".$no." <b>".$igenybevevo_no_80_84." / &#10014; ".$igenybevevo_no_elhunyt_80_84."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_80_84." / &#10014; ".$igenybevevo_ferfi_elhunyt_80_84;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_85_89+$igenybevevo_ferfi_85_89) != '0') { print "<tr><td>".$mikor_89."-".$mikor_85." (".($ma-$mikor_85)."-".($ma-$mikor_89)." év)</td><td> ".$no." <b>".$igenybevevo_no_85_89." / &#10014; ".$igenybevevo_no_elhunyt_85_89."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_85_89." / &#10014; ".$igenybevevo_ferfi_elhunyt_85_89;
print "<br />"."</b></td></tr>"; }
if (($igenybevevo_no_90_100+$igenybevevo_ferfi_90_100) != '0') { print "<tr><td>".$mikor_100."-".$mikor_90." (".($ma-$mikor_90)."-".($ma-$mikor_100)." év)</td><td> ".$no." <b>".$igenybevevo_no_90_100." / &#10014; ".$igenybevevo_no_elhunyt_90_100."</b> </td><td> ".$ferfi." <b>".$igenybevevo_ferfi_90_100." / &#10014; ".$igenybevevo_ferfi_elhunyt_90_100;
print "</b></td></tr>"; }
print "</p></table><br>"; 

print '<i>A lekérdezés a '.date("Y.m.d").'. napján érvényes rendszeradatok alapján automatikusan készült.</i></div>';
print "<p align='left' class='noPrint'>".$vissza."  |  ".$nyomtat."</p>";
}
include("footer.php");
?>