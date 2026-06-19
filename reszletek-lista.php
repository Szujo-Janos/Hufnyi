<? 
	require("auth.php");
	require("inc.php");
?>
<? if (!ISSET($_GET[adatbazis])) { 
	include("intro.php");
	}
?>
<?php
	include("adatbazis.php");
	include("kapcsolat.php");
	
	// DATUM CSERE%!!!   '$_GET[datum]'
	$adatbevitel_reszletek  = mysql_query("SELECT * FROM hufnyi INNER JOIN $csere ON hufnyi.id = $csere.id WHERE  $csere.frissites_datum = '$_GET[datum]' ORDER BY vezeteknev") or die(mysql_error());
	
	
	
	$str = date("Ymd");
	echo $header;
	echo $bar;
	if ($_GET[datum]>date('Y-m-d')) {
			exit("<div class='centered' id='my-timer'>Azért a jövõbe nem látok!!<br>
				<a href='index.php?adatbazis=".$_GET[adatbazis]."'>Vissza</a></div>");
										}
?>
<table id="pattern-style-a" align="center">
	<thead>
        <tr>
            <td colspan="4">
                <p align="center">                <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="center"><b>Szolgáltatások</b></p>
            </td>
            <td scope="col">
                <p align="center"><b>Dátum</b></p>
            </td>
            <td  scope="col">
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td scope="col">
                <p align="center"><b>Születési  év </b></p>
            </td>
        </tr>
    </thead><tbody><? function birthday ($birthday)
  {
    list($year,$month,$day) = explode("-",$birthday);
    $year_diff  = date("Y") - $year;
    $month_diff = date("m") - $month;
    $day_diff   = date("d") - $day;
    if ($month_diff < 0) $year_diff--;
    elseif (($month_diff==0) && ($day_diff < 0)) $year_diff--;
    return $year_diff;
  }
  
  ?>
  
    <?  while($hufnyi = mysql_fetch_array( $adatbevitel_reszletek )) { ?>
    <tr>
        <td>
            <p align="center"><? 
			if ($hufnyi['beallitva'] == 1){
   $kesz = "<p align='center'><img src='kepek/ok.png'></p>";
   } else {
/////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ
   				if ($_GET['adatbazis'] == 4) {
   $kesz = "<p align='center'><a href='reszletek.php?id=".$hufnyi['id']."&adatbazis=".$_GET[adatbazis]."&melyiknap=".$hufnyi['frissites_datum']."&datum=".$hufnyi['frissites_datum']."' target='_self'>".$villogo."<img align='absmiddle' src='kepek/write3.png'></a></p>";
   												} else {
	$kesz = "<p align='center'><a href='reszletek.php?id=".$hufnyi['id']."&adatbazis=".$_GET[adatbazis]."&datum=".$hufnyi['frissites_datum']."' target='_self'>".$villogo."<img align='absmiddle' src='kepek/write3.png'></a></p>";
												
												}
												  }
			print $kesz;  ?>
</p>
        </td>
        <td>
            <p align="center"><? print "<strong>".$hufnyi['frissites_datum']."</strong>"; ?></p>
        </td>
        <td>
            <p align="center"><? print "<strong>".$hufnyi['vezeteknev'].' '.$hufnyi['keresztnev']."</strong>"; ?></p>
        </td>
        <td>
            <p align="center"><?echo "<i>(".$hufnyi['szul_ido'].")</i><br><strong>".birthday($hufnyi['szul_ido'])." év</strong>";
?> </p>
        </td>
        <? } ?>
    </tr>
    <tr>
        <th width="271" colspan="3">
            <p align="center">Ha végeztél, ne felejtsd el kinyomtatni!</p>
            <p align="center"><a href='index.php?adatbazis=<?= $_GET[adatbazis]; ?>'><img align="absmiddle" src="kepek/p/ok.png" title="Kész"></a></p>
        </th>
        <th width="83"><font size = "100 px" class="icon-down-bold"></font>
		<? if (($_GET[adatbazis]) == 3) { ?>
		<p><a href="pdf-nappali-melegedo.php?datum=<?= $_GET['datum']; ?>"><img align="absmiddle" src=kepek/k/printer.png title="Forgalmi napló elkészítése"></a></p>
		<? } elseif (($_GET[adatbazis]) == 4) { ?>
		<p><a href="pdf-idoszakos.php"><img align="absmiddle" src=kepek/k/printer.png title="Forgalmi napló elkészítése"></a></p>
		<? } elseif (($_GET[adatbazis]) == 5) { ?>
		<p><a href="pdf-teruleti-1-nev.php"><img align="absmiddle" src=kepek/k/printer.png title="Forgalmi napló elkészítése"></a>
		<a href="pdf-teruleti-1-hatter.php"><img align="absmiddle" src=kepek/k/printer.png title="Háttérirodai napló elkészítése"></a>
		<a href="pdf-teruleti-1.php"><img align="absmiddle" src=kepek/k/printer.png title="Területi napló elkészítése"></a></p>
		<? } elseif (($_GET[adatbazis]) == 6) { ?>
		<p><a href="pdf-teruleti-2-nev.php"><img align="absmiddle" src=kepek/k/printer.png title="Forgalmi napló elkészítése"></a>
		<a href="pdf-teruleti-2-hatter.php"><img align="absmiddle" src=kepek/k/printer.png title="Háttérirodai napló elkészítése"></a>
		<a href="pdf-teruleti-2.php"><img align="absmiddle" src=kepek/k/printer.png title="Területi napló elkészítése"></a></p>
		<? } elseif (($_GET[adatbazis]) == 7) { ?>
		<p><a href="pdf-teruleti-3-nev.php"><img align="absmiddle" src=kepek/k/printer.png title="Forgalmi napló elkészítése"></a>
		<a href="pdf-teruleti-3-hatter.php"><img align="absmiddle" src=kepek/k/printer.png title="Háttérirodai napló elkészítése"></a>
		<a href="pdf-teruleti-3.php"><img align="absmiddle" src=kepek/k/printer.png title="Területi napló elkészítése"></a></p>
		<? } elseif (($_GET[adatbazis]) == 2) { ?>
		<p><a href="pdf-ugyfelfogadas.php"><img align="absmiddle" src=kepek/k/printer.png title="Forgalmi napló elkészítése"></a></p>
				<? } else { ?>
				<p><a href=""><img align="absmiddle" src=kepek/k/printer.png title="Hamarosan..."></a></p>
			<? } ?>
        </th>
    </tr>
</table>
<? include("footer.php"); ?>