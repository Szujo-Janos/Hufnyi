<? 
	require("auth.php");
	require("inc.php");

 echo $header;
 echo $bar;

if ($_GET['adatbazis'] == '3') { $szolgalat = "Nappali melegedõ"; $db = "adatbazis = '3' AND"; }
	if ($_GET['adatbazis'] == '2') { $szolgalat = "Ügyfélfogadás"; $db = "adatbazis = '2' AND"; }
	if ($_GET['adatbazis'] == '4') { $szolgalat = "Zsilipszoba"; $db = "adatbazis = '4' AND"; }
	if ($_GET['adatbazis'] == '5') { $szolgalat = "Utcai szolgálat 1"; $db = "adatbazis = '5' AND"; }
	if ($_GET['adatbazis'] == '6') { $szolgalat = "Utcai szolgálat 2"; $db = "adatbazis = '6' AND"; }
	if ($_GET['adatbazis'] == '7') { $szolgalat = "Utcai szolgálat 3"; $db = "adatbazis = '7' AND"; }
	if ($_GET['adatbazis'] == '9') { $szolgalat = "Munkavállalási tanácsadás"; $db = "adatbazis = '9' AND"; }
	if ($_GET['adatbazis'] == '1') { $szolgalat = "Teajárat"; $db = "tea = 'igen' AND"; }
	if ($_GET['adatbazis'] == '99') { $szolgalat = "Összes szolgáltatás"; $db = ""; }

print "<p align='center'><div class='kimutatas'>";
print "<h2>Éves ".$szolgalat." forgalom kimutatása:</h2>";

if (!ISSET($_GET['adatbazis'])) {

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
<p>Melyik évben keressük <input type="text" name="ev" value="<?= date('Y')-1; ?>".date('Y')."" maxlength="4" size="4" style="text-align:center;">

    <p><input type="submit" name="ok" value="Lekérdezés"></p>
</form>
<?

} else {
print "</div>";
print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";

$strossz = '';

																
								for ($h=1 ; $h<13; $h++) {   

if ($h == '01') {
$honev = 'január';
} elseif ($h == '02') {
$honev = 'február';
} elseif ($h == '03') {
$honev = 'március';
} elseif ($h == '04') {
$honev = 'április'; $apr = 'Április';
} elseif ($h == '05') {
$honev = 'május';
} elseif ($h == '06') {
$honev = 'június';
} elseif ($h == '07') {
$honev = 'július';
} elseif ($h == '08') {
$honev = 'augusztus';
} elseif ($h == '09') {
$honev = 'szeptember';
} elseif ($h == '10') {
$honev = 'október';
} elseif ($h == '11') {
$honev = 'november';
} elseif ($h == '12') {
$honev = 'december';
}							$str = '';
																										$s ++;
																								   			if ($s<=6)
																								   					{
							print "<td width='15%'>";
							if ($h != '04') { print "<p><b>".ucfirst($honev)."</b></p>"; } else { print "<p><b>".$apr."</b></p>"; }
							
							
															
								for ($n=1 ; $n<32; $n++) {

	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
	$query = $mysqli->prepare("SELECT * FROM reszletek WHERE ".$db." year(frissites_datum)= '".$_GET['ev']."' AND month(frissites_datum)= '".$h."'AND day(frissites_datum)= '".$n."'");
	$query->execute();
	$query->store_result();
	$ossz = $query->num_rows;
	
	


		if ($ossz<1) $ossz = "--";
																										
							print $_GET['ev'].". ".$honev." ".$n.". -> <b>".$ossz."</b><br/>";
							$str += $ossz;
							
					
							
							
					
										 
	   
    } 						$strossz += $str;						
							print "</p>";									
							print "Össz: <b>".$str." fõ</b><br/>";
							print "</td>";
														} else {
											
							echo '</tr><tr>';
							print "<td width='15%'>";
							print "<p><b>".$honev."</b></p>";
		
								for ($n=1 ; $n<32; $n++) {

	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
	$query = $mysqli->prepare("SELECT * FROM reszletek WHERE ".$db." year(frissites_datum)= '".$_GET['ev']."' AND month(frissites_datum)= '".$h."'AND day(frissites_datum)= '".$n."'");
	$query->execute();
	$query->store_result();
	$ossz = $query->num_rows;
	


		if ($ossz<1)  $ossz = "--"; 
																										
							print $_GET['ev'].". ".$honev." ".$n.". -> <b>".$ossz."</b><br/>";
							$str += $ossz;
							
							
											 
	   
    } 						$strossz += $str;
							print "</p>";									
							print "Össz: <b>".$str." fõ</b><br/>";
							print "</td>";
							$s = 1;
										}	}  
						
	echo '</tr></table>';
	print "<h3><b>Éves összesítés: ".$strossz." fõ</b></h3>";
	} 

	print "</div>";
	print "<p align='left' class='noPrint'><a href='javascript:history.back()'>Vissza</a> | ".$nyomtat."</p>";
	include("footer.php");
?>