<? ob_start(); 
require("auth.php");
include("inc.php");
include("kapcsolat.php");
$ss = 0;
$ss = ($ss+1);
?><?= $header; ?><?= $bar;?>
<? $faq_bevitel = mysql_query("SELECT * FROM faq WHERE ok = 1 ORDER BY frissites_datum") or die(mysql_error()); ?>
<p align="center"><img src="kepek/hufnyi_logo.png" border="0" width="400"></p><p align="center"><b>Válaszok</b>:</p>
<a href="javascript:animatedcollapse.show('rabbit')"></a> <a href="javascript:animatedcollapse.show('rabbit')"></a>
<div id="rabbit">
    <p><?php /*  if ($_SESSION['felhasznalonev'] === 'USZSE') { print "<p><a href=torol.php?csere=".$csere."&adatbazis=".$_GET[adatbazis].">Adatok törlése</a></p>";  
}
*/ ?>
    <?  while($faq = mysql_fetch_array( $faq_bevitel )) {
?><b><?= $ss.". "; 
$ss++; ?>
Kérdés: <?= $faq['kerdes'];?>
</b></p>
    <p align="left"><font color="red"><b>Válasz: </b></font><font color="red"><b><?= $faq['valasz'];?>
</b></font></p>
    <p align="left"><b><font size="1">Dátum: </font></b><font size="1"><?= $faq['frissites_datum'];?>
<b>  |  Kérdezõ: </b><?= $faq['esetkezelo']; ?></font></p>
<p>-----</p>
<? } ?>
<form target='_self' method='post' action="faq.php">
    <p align='center'><b>Tegyél fel kérdést!</b></p>
    <p align='center'><textarea name='kerdes' rows='5' cols='50'></textarea>
	<input type='hidden' name='felhasznalo' value='<?= $_SESSION['felhasznalonev']; ?>'><input type='hidden' name='frissites_datum' value='<?= date('Y-m-d'); ?>'>
<br>
<input type='submit' name='ok' value='Kérdés beküldése'> </p>
</form>
<p><? include("footer.php"); ?></p>
<? ob_end_flush();?>