<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	include("adatbazis.php");
	echo $header;
	echo $bar;
	
	if ((!ISSET($_GET[id]))||(!ISSET($_GET[adatbazis]))) die("Nem érheted el érték nélkül ezt az oldalt!");
	
	$x = mysql_query("select * from `hufnyi` where `id` = '$_GET[id]'") or die(mysql_error());
	$hufnyi = mysql_fetch_assoc( $x );
	$esetkezeles_lista = mysql_query("select * from `esetkezeles` where `id` = '$_GET[id]' ORDER BY frissites_datum DESC") or die(mysql_error());
	
?>
<form name="esetkezeles" method="post" action="esetkezeles_adatbevitel.php">
    <table id="pattern-style-a" align="center">
        <thead><tr>
            <th colspan="2">
                <h2 align="center">Egyéni esetkezelés dokumentációja</h2>
            </th>
</thead>
        </tr><tbody>
        <tr>
            <td>Ügyfél neve:</td>
            <td>
            
                <p><input type="text" name="ugyfel_neve" size="30" value="<?= trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev])?>" readonly></p>
            </td>
        </tr>
        <tr>
            <td style="background-color:rgb(255,255,153);">Szolgáltatás, amihez kapcsolódik:</td>
            <td style="background-color:rgb(255,255,153);">
                <h3 align="center"><?= $szolg; ?></h3>
            </td>
        </tr>
        <tr>
            <td>Eddigi gondozás alatt mi történt?</td>
            <td><textarea name="eddigi_gondozas_mi_tortent" rows="5" cols="30"></textarea></td>
        </tr>
        <tr>
            <td>Eddig mit sikerült elérni, részeredmények, kudarcok?</td>
            <td><textarea name="eddigi_gondozas_eredmenye" rows="5" cols="30"></textarea></td>
        </tr>
        <tr>
            <td>Következõ idõszakra vonatkozó megállapodások, gondozási terv.</td>
            <td><textarea name="jelenlegi_gondozas_terv" rows="5" cols="30"></textarea></td>
        </tr>
        <tr>
            <td>Felelõs szociális munkás:</td>
            <td>
                <p><input type="text" name="esetkezelo" size="30" readonly value="<?= $esetkezelo; ?>"></p>
            </td>
        </tr>
        <tr>
            <td>Dátum:</td>
            <td>
                <p><input type="text" name="gondozas_datuma" size="30" readonly value="<?= date('Y-m-d')?>"></p>
            </td>
        </tr>
        <tr>
            <th colspan="2"><input type="submit" name="esetkezeles_gomb" value="Esetkezelés felvitele">  <a href="index.php?adatbazis=<?=$_GET['adatbazis']; ?>">Mégse</a></th>
        </tr></tbody>
    </table><input type="hidden" name="id" value="<?= $_GET[id]; ?>"><input type="hidden" name="adatbazis" value="<?= $_GET[adatbazis]; ?>"><input type="hidden" name="esetkezelo" value="<?= $esetkezelo; ?>">
</form><p></p>
    <center>Korábbi esetkezelések megtekintése: 
        <?  while($hufnyi_esetkezeles_lista = mysql_fetch_array( $esetkezeles_lista )) { 
		if (($hufnyi_esetkezeles_lista['adatbazis']) == 1) {
    $csere = "teajarat";
	$szolg = "Teajárat";
	$reszletek = "teajarat-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 2) {
    $csere = "ugyfelfogadas";
	$szolg = "Ügyfélfogadás";
	$reszletek = "teajarat-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 3) {
    $csere = "nappali_melegedo";
	$szolg = "Nappali melegedõ";
	$reszletek = "nappali-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 4) {
    $csere = "idoszakos";
	$szolg = "Idõszakos";
	$reszletek = "idoszakos-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 5) {
    $csere = "gondozo_1";
	$szolg = "Utcai szociális munka szolgálat 1";
	$reszletek = "gondozo-1-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 6) {
    $csere = "gondozo_2";
	$szolg = "Utcai szociális munka szolgálat 2";
	$reszletek = "gondozo-2-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 7) {
    $csere = "gondozo_3";
	$harmas = 'AND nap ='.$code;
	$szolg = "Utcai szociális munka szolgálat 3";
	$reszletek = "gondozo-3-tablazat.php";
} elseif (($hufnyi_esetkezeles_lista['adatbazis']) == 8) {
    $csere = "teajarat_2";
	$szolg = "Teajárat 2";
	$reszletek = "gondozo-4-tablazat.php";
}
?><div class='esetkezeles'>

<p><b>Esetkezelõ szociális munkás:</b> <?= $hufnyi_esetkezeles_lista['esetkezelo']; ?>
<p><b>Gondozás helye:</b> <?= $szolg; ?> 
	<? if ($hufnyi_esetkezeles_lista[eddigi_gondozas_mi_tortent] != "") { ?>
<p><b>Eddigi gondozás alatt mi történt?</b><br><?= $hufnyi_esetkezeles_lista[eddigi_gondozas_mi_tortent];  } ?>
	<? if ($hufnyi_esetkezeles_lista['eddigi_gondozas_eredmenye'] != "") { ?>
<p><b>Eddig mit sikerült elérni, részeredmények, kudarcok?</b><br><?= $hufnyi_esetkezeles_lista['eddigi_gondozas_eredmenye'];  } ?>
	<? if ($hufnyi_esetkezeles_lista['jelenlegi_gondozas_terv'] != "") { ?>
<p><b>Következõ idõszakra vonatkozó megállapodások, gondozási terv.</b><br><?= $hufnyi_esetkezeles_lista['jelenlegi_gondozas_terv'];  } ?>
<p><b>Gondozás dátuma:</b> <?= $hufnyi_esetkezeles_lista['frissites_datum']; ?>

		<? if ($hufnyi_esetkezeles_lista['esetkezelo']===$_SESSION['felhasznalonev']) { ?>
                <p><a href='esettorol.php?eid=<?= md5($hufnyi_esetkezeles_lista['eid']); ?>' onClick="return confirm('Biztosan törlöd?')" title='Töröl'><img align='absmiddle' src='kepek/p/cancel.png' width='24'></a></p>
			<? } else { print "</p>"; } ?>	
</div>
        <? } ?>
    </div></center>
<? include("footer.php"); ?>