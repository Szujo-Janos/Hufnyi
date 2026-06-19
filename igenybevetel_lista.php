<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
		 
	if($_GET[tartozkodasi_helye] > 0) { $tartozkodas = "hufnyi.tartozkodasi_helye = '".$_GET[tartozkodasi_helye]."' AND "; } else { $tartozkodas = ""; }
	if($_GET[tartozkodasi_helye] == "elhunyt") { $tartozkodas = "hufnyi.elhunyt = 'igen' AND "; } else { $tartozkodas = ""; }
	if ($_GET[terseg] < 90 ) { $terseg = "hufnyi.terseg = '".$_GET[terseg]."' AND "; $tartozkodas = $tartozkodas.$terseg; } else { $terseg = ""; }

	if ($_GET[terseg] < 99) 	{
		if 	($_GET[terseg] == 4) 	{	$tersegnev = " a tatai térségben";		}
		elseif 	($_GET[terseg] == 5) 	{	$tersegnev = " az oroszlányi térségben";		}
		elseif 	($_GET[terseg] == 6) 	{	$tersegnev = " a komáromi térségben";		}
		else				{	$tersegnev = " a tatabányai térségben";		}
					}
	else				{	}

	
	if($_GET[tartozkodasi_helye] == 1) 	{  $tartozkodik = ", akik átmeneti szállón tartózkodnak";	}
	elseif($_GET[tartozkodasi_helye] == 2) 	{  $tartozkodik = ", akik éjjeli menedékhelyen tartózkodnak";	}
	elseif($_GET[tartozkodasi_helye] == 3) 	{  $tartozkodik = ", akik kiskertben tartózkodnak";		}
	elseif($_GET[tartozkodasi_helye] == 4) 	{  $tartozkodik = ", akik utcán tartózkodnak";			}
	elseif($_GET[tartozkodasi_helye] == 5) 	{  $tartozkodik = ", akik lakásban tartózkodnak";		}
	elseif($_GET[tartozkodasi_helye] == 99) {  $tartozkodik = ", akik börtönben tartózkodnak";		}
	else {	}
	
	
	if($_GET['szolgalat'] == 0) 	{ $szolgsql = "hufnyi.szolgalat < 1 AND ".$tartozkodas." "; 	$szolgszoveg = "szolgálat nélküli ügyfelek";			}
	if($_GET['szolgalat'] == 1) 	{ $szolgsql = "hufnyi.szolgalat = 1 AND ".$tartozkodas." "; 	$szolgszoveg = "az 1 szolgálathoz tartozó ügyfelek";		}
	if($_GET['szolgalat'] == 2) 	{ $szolgsql = "hufnyi.szolgalat = 2 AND ".$tartozkodas." "; 	$szolgszoveg = "a 2 szolgálathoz tartozó ügyfelek";		}
	if($_GET['szolgalat'] == 3) 	{ $szolgsql = "hufnyi.szolgalat = 3 AND ".$tartozkodas." "; 	$szolgszoveg = "a 3 szolgálathoz tartozó ügyfelek";		}
	if($_GET['szolgalat'] == 99) 	{ $szolgsql = $tartozkodas; 					$szolgszoveg = "az összes szolgálathoz tartozó ügyfelek"; 	}

	if ($_GET['hol'] == 'nappali_melegedo') 	{ $szolgalat = "Nappali melegedõ"; 		$db = "reszletek.adatbazis = '3' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'ugyfelfogadas') 		{ $szolgalat = "Ügyfélfogadás"; 		$db = "reszletek.adatbazis = '2' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'idoszakos') 		{ $szolgalat = "Zsilipszoba"; 			$db = "reszletek.adatbazis = '4' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'gondozo_1') 		{ $szolgalat = "Utcai szolgálat 1"; 		$db = "reszletek.adatbazis = '5' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'gondozo_2') 		{ $szolgalat = "Utcai szolgálat 2"; 		$db = "reszletek.adatbazis = '6' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'gondozo_3') 		{ $szolgalat = "Utcai szolgálat 3"; 		$db = "reszletek.adatbazis = '7' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'munkaugy') 		{ $szolgalat = "Munkavállalási tanácsadás"; 	$db = "reszletek.adatbazis = '9' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'tea') 			{ $szolgalat = "Teajárat"; 			$db = "reszletek.tea = 'igen' AND ".$szolgsql.""; 	}
	if ($_GET['hol'] == 'osszes') 			{ $szolgalat = "Összes szolgáltatás"; 		$db = $szolgsql; 					}
	
	print "<p align='center'><div class='kimutatas'><h1>Igénybevétel kimutatás</h1>";
	
	if (!ISSET($_GET['ok'])) {
	
?>
<form name="form1">
    <table width="100%">
        <tr>
            <td width="40%">
                <p><select name="valtozo" size="1">
                    <option value="1" selected>Minimum ennyiszer vette igénybe az intervallumon belül [ x &gt;= y ]</option>
                    <option value="2">Maximum ennyiszer vette igénybe az intervallumon belül  [ x &lt;= y ]</option>
                    <option value="3">Pontosan ennyiszer vette igénybe az intervallumon belül [ x = y ]</option>
                    <option value="1"></option>
                    <option value="4">Összesen minimum ennyiszer vette igénybe [ x &gt;= z ]</option>
                    <option value="5">Összesen maximum ennyiszer vette igénybe [ x &lt;= z ]</option>
                    <option value="6">Pontosan ennyiszer vette igénybe [ x = z ]</option>
</select> X=<input type="text" name="minimum_alkalom" value="1" maxlength="3" size="3" style="text-align:center;"></p>
                <p>Vizsgálandó intervallum <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="10" size="10" style="text-align:center;">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="10" size="10" style="text-align:center;"></p>
                
		<p>Melyik szolgálathoz tartozó ügyfelek között <select name="szolgalat" size="1" style="text-align:center;">
                   	<option selected value="99">Összes</option>
			<option value="0">Szolgálat nélkül</option> 
			<option value="1">1-es szolgálat</option>
                    	<option value="2">2-es szolgálat</option>
                    	<option value="3">3-as szolgálat</option>

</select></p>
                <p>Melyik szolgáltatásban keressük <select name="hol" size="1" style="text-align:center;">
		    <option value="osszes">Összes szolgáltatás</option>
                    <option value="nappali_melegedo">Nappali Melegedõ</option>
                    <option value="ugyfelfogadas">Ügyfélfogadás</option>
                    <option value="idoszakos">Idõszakos</option>
                    <option value="gondozo_1">Utca 1</option>
                    <option value="gondozo_2">Utca 2</option>
                    <option value="gondozo_3">Utca 3</option>
                    <option value="munkaugy">Munkavállalási tanácsadás</option>
                    <option value="tea">Teajárat</option>

</select></p>Hol tartózkodik?
<select name="tartozkodasi_helye" size="1">
                    <option selected value="0">Mindegy</option>
                    <option value="5">Lakás</option>
                    <option value="3">Kiskert</option>
                    <option value="1">Átmeneti szálló</option>
                    <option value="2">Éjjeli menedékhely</option>
                    <option value="4">Utca</option>
                    <option value="99">Börtön</option>
		    <option value="elhunyt">Elhunyt</option>
</select></p>
Melyik térségben?
<select name="terseg" size="1">
		    <option selected value="99">Mindegy</option>
                    <option value="0">Tatabánya</option>
                    <option value="4">Tata</option>
                    <option value="5">Oroszlány</option>
                    <option value="6">Komárom</option>
</select></p>
 
	<p>Esetfelelõs <select name="esetkezelo" size="1" style="text-align:center;">
	
	<? 

	
$eset_data = mysql_query("SELECT * FROM members WHERE szint < 3 AND aktiv > 0 AND kozter < 1 ORDER BY username ASC ");
	
print "<option value='mind'>Mindegy</option>";
print "<option value='nincs'>Nincs esetfelelõs</option>";
		
while($eset = mysql_fetch_array( $eset_data )) { 
   	
print "<option value='".$eset[username]."'>".$eset[username]."</option>";
								} 

	?>

</select></p>

                   
                <p><u>Példa:</u></p>
                <p>1. <b>Bakonyiné Balassi Gyöngyi</b> [USZ/171] [<font color="red"><b>Y/Z</b></font>]</p>
                <p><i><font color="red"><b>Y</b></font>= az adott intervallumban lévõ össz szolgáltatások száma<br>
<font color="red"><b>Z</b></font>= a kezdetekõl összeadott szolgáltatások száma</i></p>
                <p><input type="submit" name="ok" value="Keresést indít"></p>
                </form>
                </div></td>
            <td width="60%">
                <p><i>#1 Példa:</i></p>
                <p><b>Ki az az ügyfél, aki <font color="red">2013-01-01 - 2013-04-01</font> között pontosan <font color="red">17</font> alkalommal vette igénybe a nappali melegedõ szolgáltatásat?</b></p>
                <p><u>Metodika:</u> Mivel adott intervallumban keressük, ezért mindenképpen az <font color="red"><b>Y</b></font> változót kell használni. Ebben az esetben az <font color="red"><b>17=Y</b></font>, tehát az ügyfél adott intervallumba esõ szolgáltatások összege pontosan a feltételnek megadott érték legyen.</p>
                <p><i>#2 Példa:</i></p>
                <p><b>Ki az az ügyfél, aki pontosan <font color="red">154</font> alkalommal vette igénybe a nappali melegedõ szolgáltatásat?</b></p>
                <p><u>Metodika:</u> Mivel <font color="red"><b>NEM</b></font> adott intervallumban keressük, ezért mindenképpen a <font color="red"><b>Z</b></font> változót kell használni. Ebben az esetben az <font color="red"><b>154=Z</b></font>, tehát az ügyfél adott szolgáltatásainak összege pontosan a feltételnek megadott érték legyen.</p>
                <p><font color="red"><b><u>Erre a 2 keresésre kidobhatja ugyanazt az ügyfelet is!</u></b></font></p>
            </td>
        </tr>
</form>
    </table>
</div>
<?
} else {


print "A keresett szolgáltatást <i>(".$szolgalat." és ".$szolgszoveg.$tartozkodik.$tersegnev.")</i> <strong>".$_GET[mikortol]." és ".$_GET[meddig]."</strong> között igénybe vevõk listája.<br>A vastagon jelölt szám az aktuális intervallumra vonatkozik, a másik az össz igénybevételt jelöli.</div>";
print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";

if ($_GET['esetkezelo'] === "mind") { $esetk="";  }
elseif ($_GET['esetkezelo'] === "nincs") { $esetk="hufnyi.esetkezelo = 'USZSE' AND";  } else { $esetk ="hufnyi.esetkezelo = '".$_GET[esetkezelo]."' AND"; }

$data = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE ".$db.$esetk." reszletek.frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' AND kesz = '1' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());

if(mysql_num_rows($data)< 1) { die("Nincs adat!"); }
$i = 0;
$i = $i+1;
					
/*
	print "<div class='centered' id='my-timer'>";
*/
					$s = 0;
while($hufnyi = mysql_fetch_array( $data )) {	
///////////////

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
//		$query = $mysqli->prepare("SELECT * FROM ".$_GET['hol']." WHERE id =".$hufnyi['id']." AND beallitva= '1'");
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE ".$db." reszletek.id =".$hufnyi['id']." AND reszletek.kesz= '1'");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		
		////											
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
//		$query = $mysqli->prepare("SELECT * FROM ".$_GET['hol']." WHERE id =".$hufnyi['id']." AND frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' AND beallitva= '1'");
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE ".$db." reszletek.id =".$hufnyi['id']." AND reszletek.frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' AND reszletek.kesz= '1'");
		$query->execute();
		$query->store_result();
		$rowsxy = $query->num_rows;
		
		////			
	
/////////////	
$data_nev = mysql_query("SELECT * FROM hufnyi WHERE id = ".$hufnyi['id']."");
$nev = mysql_fetch_array( $data_nev );
/////////////

// *******************************************************************************************	
// *******************************************************************************************	
// *******************************************************************************************
		
$ax = $rowsxy>=$_GET[minimum_alkalom];
$bx = $rowsxy<=$_GET[minimum_alkalom];
$cx = $rowsxy==$_GET[minimum_alkalom];
$dy = $rows>=$_GET[minimum_alkalom];
$ey = $rows<=$_GET[minimum_alkalom];
$fy = $rows==$_GET[minimum_alkalom];

		if ( $_GET['valtozo'] == '1') { $jel = $ax; }
		if ( $_GET['valtozo'] == '2') { $jel = $bx; }
		if ( $_GET['valtozo'] == '3') { $jel = $cx; }
		if ( $_GET['valtozo'] == '4') { $jel = $dy; }
		if ( $_GET['valtozo'] == '5') { $jel = $ey; }
		if ( $_GET['valtozo'] == '6') { $jel = $fy; }
		
if ($jel) {

//	if ((($rows <= $_GET['minimum_alkalomx']) AND ($rows >= $_GET['minimum_alkalom'])) AND (($rowsxy <= $_GET['minimum_alkalomx']) AND ($rowsxy >= $_GET['minimum_alkalom']))) {	
//	if (($rowsxy <= $_GET['minimum_alkalomx']) AND ($rowsxy >= $_GET['minimum_alkalom'])) {			 
//	if ($rowsxy == $_GET['minimum_alkalom']) {
//	if ($rowsxy >= $_GET['minimum_alkalom']) {

// *******************************************************************************************	
// *******************************************************************************************	
// *******************************************************************************************	


if ($nev['esetkezelo']!= 'USZSE') { $esetgazda = " | ".$nev['esetkezelo']; } else { $esetgazda = " | <a href='esetkezelo_valtas.php?id=".$hufnyi['id']."' title='Te vagy az esetkezelõ?' >Nincs esetkezelõ!</a>"; }
$szuk = mysql_query("SELECT*FROM szuksegletfelmeres WHERE hid = ".$hufnyi['id']."");
if (!mysql_num_rows($szuk)) { $szuk = '<font color="#cbd7fe" class="icon-cancel"></font>'; } else {$szuk = '<font color="#cbd7fe" class="icon-ok"></font>'; }

$szolgalat = $nev['szolgalat'];
if ($szolgalat < 1) $szolgalat = "N/A";
					
					$s ++;
   					if ($s<=3)
   					{
					
	print "<td width='25%'>";
	print $i++.". <a href='igenybevetel_datum_szerint.php?id=".$hufnyi['id']."&hol=".$_GET['hol']."&mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig']."' title='Azonosító: [USZ/".$hufnyi['id']."]'><b>".trim($nev['vezeteknev'])." ".trim($nev['keresztnev'])."</b> [USZ/".$hufnyi['id']."] [<strong>".$rowsxy."</strong>/".$rows."]</a> ".$szuk." [".$szolgalat."]".$esetgazda."<br />";
	print "</td>";
											} else {
	echo '</tr><tr>';
	print "<td width='25%'>";
	print $i++.". <a href='igenybevetel_datum_szerint.php?id=".$hufnyi['id']."&hol=".$_GET['hol']."&mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig']."' title='Azonosító: [USZ/".$hufnyi['id']."]'><b>".trim($nev['vezeteknev'])." ".trim($nev['keresztnev'])."</b> [USZ/".$hufnyi['id']."] [<strong>".$rowsxy."</strong>/".$rows."]</a> ".$szuk." [".$szolgalat."]".$esetgazda."<br />";
	print "</td>";
	$s = 1;
												}	}  }
												
	////											
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE ".$db." reszletek.frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' AND reszletek.kesz= '1'");
		$query->execute();
		$query->store_result();
		$rowsxx = $query->num_rows;
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE ".$db." reszletek.kesz= '1'");
		$query->execute();
		$query->store_result();
		$rowsxxl = $query->num_rows;
		
	////											
	echo '</tr></table>';
	print '</p>A fenti idõszakban <strong>'.$rowsxx.'</strong>, összesen '.$rowsxxl.' alkalommal vettek igénybe szolgáltatást.</p><i>A lekérdezés a '.date("Y.m.d").'. napján érvényes rendszeradatok alapján automatikusan készült.</i></div>';				

	print "<p align='left' class='noPrint'><a href='javascript:history.back()'>Vissza</a> | ".$nyomtat."</p>";
							}
	include("footer.php");
?>