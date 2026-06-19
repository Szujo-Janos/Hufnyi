<? 	
if (($_SESSION['szint']>8) OR (ISSET($_GET['jelenletiiv']))) { 
if (ISSET($_GET[datum])) {

$xx = 0;
$xx = $xx + 1;
//include("adatbazis.php");
$ma = date('Y-m-d');
$jelenletiivdatabasex = mysql_query("SELECT * FROM hufnyi INNER JOIN $csere ON hufnyi.id = $csere.id WHERE  $csere.frissites_datum = '$_GET[datum]' ORDER BY vezeteknev") or die(mysql_error());
$jexy = mysql_fetch_array(mysql_query("SELECT * FROM $csere WHERE  $csere.frissites_datum = '$_GET[datum]'")) or die(mysql_error());

print "<strong>Dátum: </strong> ".$_GET[datum]."<br/><strong>Ügyeletes: </strong>". $jexy['esetkezelo'] ."<strong><br>Jelen voltak: </strong><br>";
	
	if (!mysql_num_rows($jelenletiivdatabasex) )
		{
//	echo $header . "Nem volt senki aznap.";
	print "Nem volt senki aznap.";
		}
	else
		{
	while($jiv = mysql_fetch_array( $jelenletiivdatabasex  )) {
	
	if ($_GET['adatbazis']=='3') $nyilatkozat = " | <a title='".$jiv['vezeteknev']." ".$jiv['keresztnev']." nyilatkozata a nappali melegedõ igénybe vételérõl' href='nyilatkozat_nappali.php?id=".$jiv['id']."&adatbazis=".$_GET[adatbazis]."&datum=".$_GET[datum]."'><img align='absmiddle' src='kepek/k/exclamation.png' width='12'></a> ";
?>
<font size="2"><br>
<?= $xx;
$xx++; ?>. <a title="<?= $jiv['esetkezelo']; ?>"><?= $jiv['vezeteknev']." ".$jiv['keresztnev'].$nyilatkozat;; ?></a></font>
<? } } ?>
<? } else { print "<center><form name='kereses' target='_self' method='get' action='index.php?adatbazis=".$_GET['adatbazis']."&datum=".$_GET['datum']."'><p align='center'><input type='hidden' name='adatbazis' value='". $_GET['adatbazis']."'><input type='hidden' name='melyiknap' value='".$ma."'><input type='hidden' name='jelenletiiv' value='jelenletiiv'><label for='anotherday'></p><h1>Jelenléti lista</h1></p>Dátum</label> <input type='text' name='datum' id='anotherday' value='".date('Y-m-d')."' /></p></form></center>"; } 
}
?>