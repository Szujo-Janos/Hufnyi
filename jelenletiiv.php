<?
 
if (ISSET($_GET['melyiknap'])) { $ma = $_GET['melyiknap']; } else { $ma = date('Y-m-d'); }

	$i =0;
	$i = $i + 1;
//	$ma = date('Y-m-d');
	// DÁTUM CSERE!!!
	$jelenletiivdatabase = mysql_query("SELECT * FROM hufnyi INNER JOIN $csere ON hufnyi.id = $csere.id WHERE  $csere.frissites_datum = '".$ma."' ORDER BY vezeteknev") or die(mysql_error());
	//$hufnyi = mysql_fetch_array( $data );
//include("adatbazis.php");

print "<h1>".$szolg."</h1><p></p><strong>Mai dátum:</strong> ".$ma."<br/><strong>Jelen voltak:</strong><br>";
	if (!mysql_num_rows($jelenletiivdatabase) )
		{
	echo "<p>Még nincs egy fõ sem a listán!</p>";
		}
	else
		{
		print "<br><a href='reszletek-lista.php?adatbazis=".$_GET[adatbazis]."&datum=".$ma."' target='_self'>Tovább a szolgáltatásokhoz &gt;&gt;</a><br><br>";
	while($hufnyiiv = mysql_fetch_array( $jelenletiivdatabase )) {
	
	if ($hufnyiiv['beallitva'] != 0) $tlink = "&mind";
	
	if ($_GET['adatbazis']=='3') $nyilatkozat = "<a title='".$hufnyiiv['vezeteknev']." ".$hufnyiiv['keresztnev']." nyilatkozata a nappali melegedõ igénybe vételérõl' href='nyilatkozat_nappali.php?id=".$hufnyiiv['id']."&adatbazis=".$_GET[adatbazis]."'><img align='absmiddle' src='kepek/k/exclamation.png' width='12'></a> ";
	
	$eset = mysql_query("SELECT * FROM esetkezeles WHERE id = '".$hufnyiiv[id]."' AND frissites_datum = '".$ma."' AND adatbazis = '".$_GET[adatbazis]."'") or die(mysql_error());
	if (!mysql_num_rows($eset)) { 
	
	print $i.". <a title='".$hufnyiiv['esetkezelo']."'>".$hufnyiiv['vezeteknev']." ".$hufnyiiv['keresztnev']."</a> | <span class=blink><a title='".$hufnyiiv['vezeteknev']." ".$hufnyiiv['keresztnev']." esetnapló bejegyzése (USZ/".$hufnyiiv[id].")
	Még nincs a mai napon!' href='esetkezeles.php?id=".$hufnyiiv['id']."&adatbazis=".$_GET[adatbazis]."'><img align='absmiddle' src='kepek/user-red.png' width='12'></a></span> "; 
	
									} else {
	print $i.". <a title='".$hufnyiiv['esetkezelo']."'>".$hufnyiiv['vezeteknev']." ".$hufnyiiv['keresztnev']."</a> | <a title='".$hufnyiiv['vezeteknev']." ".$hufnyiiv['keresztnev']." esetnapló bejegyzése (USZ/".$hufnyiiv[id].")' href='esetkezeles.php?id=".$hufnyiiv['id']."&adatbazis=".$_GET[adatbazis]."'><img align='absmiddle' src='kepek/k/user.png' width='12'></a> ";
									}
	print $nyilatkozat;
	
	print "<a href='torol.php?id=".$hufnyiiv['id']."&adatbazis=".$_GET[adatbazis]."&melyiknap=".$ma.$tlink."' onClick=\"return confirm('Biztosan törlöd? (".$hufnyiiv['vezeteknev']." ".$hufnyiiv['keresztnev'].")')\" title='Felhasználó aktuális napi szolgáltatásainak törlése!'><img align='absmiddle' src='kepek/p/cancel.png' width='12'></a><br>";
	$i++;
	} 
	print "<br><br><a href='reszletek-lista.php?adatbazis=".$_GET[adatbazis]."&datum=".$ma."' target='_self'>Tovább a szolgáltatásokhoz &gt;&gt;</a>";
	}
	?>