<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	include("adatbazis.php");
	echo $header;
	echo $bar;
	
if ($_GET['hol'] == '3') $szolgalat = "Nappali melegedõ";
	if ($_GET['hol'] == '2') $szolgalat = "Ügyfélfogadás";
	if ($_GET['hol'] == '4') $szolgalat = "Zsilipszoba";
	if ($_GET['hol'] == '5') $szolgalat = "Utcai szolgálat 1";
	if ($_GET['hol'] == '6') $szolgalat = "Utcai szolgálat 2";
	if ($_GET['hol'] == '7') $szolgalat = "Utcai szolgálat 3";
	if ($_GET['hol'] == '9') $szolgalat = "Munkavállalási tanácsadás";
	if ($_GET['hol'] == '99') $szolgalat = "Összes szolgáltatás";

$ma = date('Y');
	
print "<p align='center'><div class='kimutatas_nagyobb'>";
print "<h1>Szolgáltatást igénybe vevõk:</h1>";

						
						
//						if ($_GET['hol']=='99')

//print "A kor szerinti bontásnál a rendszer az évet veszi csak figyelembe, a hónapokat, napokat nem. Emiatt a lenti adatok csak tájékoztató jellegûek.";


//$mak_sql = "SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE kesz = '1' AND reszletek.adatbazis ='".$_GET['hol']."' AND reszletek.frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'";

$mak_sql =  mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id GROUP BY reszletek.id ORDER BY hufnyi.vezeteknev");
$sorszam = 0;
$sorszam = $sorszam+1;
?>
<center>
<table width="100%" align="center" cellpadding="0" cellspacing="0" style="margin:2px; padding:2px; border-width:1px; border-color:rgb(102,102,102);">
        <tr>
            <td rowspan="2">
                <p align="center"><b>Ssz.</b>
</p>
            </td>
            <td colspan="5">
                <p align="center"><b>Az
ellátott</b>
</p>
            </td>
        </tr>
    <tr>
            <td>
                <p align="center"><b>Nysz.</b>
</p>
            </td>
            <td>
                <p align="center"><b>Neve</b>
</p>
            </td>
            <td>
                <p align="center"><b>Születési ideje</b>
</p>
            </td>
            <td>
                <p align="center"><b>Lakó/tartózkodási helye (település)</b>
</p>
            </td>
            <td>
                <p align="center"><b>Állampolgársága</b>
</p>
            </td>
    </tr>
	
<? while($mak = mysql_fetch_array($mak_sql)) { ?>	
    <tr>
        <td>
            <?= $sorszam ++; ?>.
        </td>
        <td>
            USZ/<?= $mak['id']; ?>
        </td>
        <td>
            <b><?= $mak['vezeteknev']." ".$mak['keresztnev']; ?></b>
        </td>
        <td>
            <?= $mak['szul_ido']; ?>
        </td>
		<? if ($mak['tartozkodasi_helye'] == '1')  $tart_hely = 'ÁSZ';
		if ($mak['tartozkodasi_helye'] == '2')  $tart_hely = 'ÉMH';
		if ($mak['tartozkodasi_helye'] == '3')  $tart_hely = 'Kiskert';
		if ($mak['tartozkodasi_helye'] == '4')  $tart_hely = 'Utca';
		if ($mak['tartozkodasi_helye'] == '99')  $tart_hely = 'Börtön';
		if ($mak['szolgalat'] == '1')  $tart_telep = 'Tatabánya és kts.';
		if ($mak['szolgalat'] == '2')  $tart_telep = 'Tatabánya és kts.';
		if ($mak['telepules'] == '2')  $tart_telep = 'Tata és kts.';
		if ($mak['telepules'] == '3')  $tart_telep = 'Komárom és kts.';
		if ($mak['telepules'] == '4')  $tart_telep = 'Oroszlány és kts.';
		?>
        <td>
            <?= $tart_telep." - ".$tart_hely; ?>
        </td>
        <td>
            magyar
        </td>
    </tr>
<? } ?>
</center>
</table>
<?
 
print "</div>"; 

print '<i>A lekérdezés a '.date("Y.m.d").'. napján érvényes rendszeradatok alapján automatikusan készült.</i></div>';
print "<p align='left' class='noPrint'><a href='ksh.php'>Vissza</a> | ".$nyomtat."";
include("footer.php");
?>