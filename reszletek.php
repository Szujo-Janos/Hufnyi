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
/////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ
	if ($_GET['adatbazis'] == 4) { $melyiknap = "&melyiknap=".$_GET[melyiknap];
	} else { $melyiknap = ""; }
	$adatbevitel_reszletek  = mysql_query("SELECT * FROM hufnyi INNER JOIN $csere ON hufnyi.id = $csere.id WHERE  $csere.frissites_datum = '$_GET[datum]' AND hufnyi.id = '$_GET[id]'") or die(mysql_error());
	// $adatbevitel_reszletek  = mysql_query("SELECT * FROM hufnyi INNER JOIN $csere ON hufnyi.id = $csere.id WHERE  $csere.frissites_datum = '$ma' ORDER BY vezeteknev") or die(mysql_error());
	// $hufnyi = mysql_fetch_array( $data );
	$str = date("Ymd");
	echo $header;
	echo $bar;
	if ($_GET[datum]>date('Y-m-d')) {
			exit("<div class='centered' id='my-timer'>Azért a jövõbe nem látok!!<br>
				<a href='index.php?adatbazis=".$_GET[adatbazis]."'>Vissza</a></div>");
										}
?><form name="reszletes" action="adatfelvitelreszletes.php?id=<?= $_GET[id]; ?>&datum=<?= $_GET[frissites_datum]; ?>&adatbazis=<?= $_GET[adatbazis]; ?><?= $melyiknap; ?>" method="post">
<?php
 if ($_GET['adatbazis'] == 3 ) { 
 ?>
<table id="pattern-style-a" align="center" width="100%">
	<thead>
        <tr>
            <td colspan="15">
                <p align="center">
                <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
            </td>
        </tr>
    <tr>
            <td>
                <p align="center"><b>Az.</b></p>
            </td>
            <td>
                <p align="center"><b>Dátum</b></p>
            </td>
            <td>
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td>
                <p align="center"><b>Születési  év </b></p>
            </td>
            <td>
                <p align="center"><b>Tisztálkodás</b></p>
            </td>
            <td>
                <p align="center"><b>Mosás</b></p>
            </td>
            <td>
                <p align="center"><b>Étel</b></p>
            </td>
            <td>
                <p align="center"><b>Szociális ügyintézés</b></p>
            </td>
            <td>
                <p align="center"><b>Szociális, mentális</b></p>
            </td>
            <td>
                <p align="center"><b>Ruhapótlás</b></p>
            </td>
            <td>
                <p align="center"><b>Postacím</b></p>
            </td>
            <td>
                <p align="center"><b>Csomagmegõrzés</b></p>
            </td>
            <td>
                <p align="center"><b>Egyéb</b></p>
            </td>
            <td>
                <p align="center"><b>N/A</b></p>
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
    <?  $hufnyi = mysql_fetch_array( $adatbevitel_reszletek ); ?>
        <tr>
        <td>
            <p align="center"><? print $hufnyi['id']; ?></p>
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
        <td>
            <p align="center"><select name="tisztalkodas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select>        </p>
        </td>
        <td>
            <p align="center"><select name="mosas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="melegites" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="ugyintezes" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="szocialis" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="ruhapotlas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="postacim" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="csomagmegorzes" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="egyeb" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        
            <td>
                <p align="center"><select name="kamu" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
        </tr></tbody>
        <tr>
            <th colspan="15">
                <p><input type="submit" name="reszletek" value="Adatok rögzítése"></p>
            </th>
        </tr>
</table>
<?php
} elseif (($_GET['adatbazis'] == 5 ) or ($_GET['adatbazis'] == 6 ) or ($_GET['adatbazis'] == 7 )) { 
 ?>
 <table id="pattern-style-a" align="center" width="100%">
	<thead>
        <tr>
<? 
		if (($_GET[adatbazis]) == 5) {
		$telepules_egy = 'selected';
		} elseif (($_GET[adatbazis]) == 6) {
		$telepules_ketto = 'selected';
		}
		
		?>
            <td width="1178" colspan="10">
                <p align="center">
                
                <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
            </td>
        </tr>
    <tr>
            <td>
                <p align="center"><b>Az.</b></p>
            </td>
            <td>
                <p align="center"><b>Dátum</b></p>
            </td>
            <td>
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td>
                <p align="center"><b>Megálló</b></p>
            </td>
            <td>
                <p align="center"><b>Esetkezelés</b></p>
            </td>
            <td>
                <p align="center"><b>Étel</b></p>
            </td>
            <td>
                <p align="center"><b>Vitamin</b></p>
            </td>
            <td>
                <p align="center"><b>Gyertya</b></p>
            </td>
            <td>
                <p align="center"><b>Takaró</b></p>
            </td>
            <td>
                <p align="center"><b>Aláfekvõ</b></p>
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
    <?  $hufnyi = mysql_fetch_array( $adatbevitel_reszletek ); ?>
        <tr>
            <td>            
                <p align="center"><? print $hufnyi['id']; ?></p>
            </td>
            <td>            
                <p align="center"><? print "<strong>".$hufnyi['frissites_datum']."</strong>"; ?></p>
            </td>
            <td>                <p align="center"><? print "<strong>".$hufnyi['vezeteknev'].' '.$hufnyi['keresztnev']."</strong>"; ?><br>
                <?echo "<i>(".$hufnyi['szul_ido'].")</i><br><strong>".birthday($hufnyi['szul_ido'])." éves</strong>";
?> <br>
<? 
if ($hufnyi['szolgalat'] == '0') { print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Add meg a szolgálat számát!">Add meg a szolgálatot!</a>'; } else {
print "<b>".$hufnyi['szolgalat'].".</b> szolgálathoz tartozik. | "; }
?></p>
</td>
            <td>            <p align="center"><? $city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());
	print "<select name='hid' size='1'>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<option ".$selected." value='".$varos['hid']."'>".$varos['helyszin']." ( ".$varosx['cit_name']." ) </option>";
						}
	print "</select>"; ?></p>
</td>
            <td>            <p align="center"><select name="esetkezeles" size="1">
                <option value="igen">Igen</option>
                <option value="nem" selected>Nem</option>
</select>        </p>
</td>
            <td>            <p align="center"><select name="etel" size="1">
                <option value="igen" selected>Igen</option>
                <option value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="vitamin" size="1">
                <option value="igen" selected>Igen</option>
                <option value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="gyertya" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="takaro" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="alafekvo" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
        </tr>
</tbody><thead>
        <tr>
            <td height="42"> </td>
            <td height="35">
                <p align="center"><b>Tea</b></p>
            </td>
            <td>
                <p align="center"><b>Település</b></p>
            </td>
            <td>
                <p align="center"><b>Krízisintervenció</b></p>
            </td>
            <td>
                <p align="center"><b>Segítõ kapcsolat</b></p>
            </td>
            <td>
                <p align="center"><b>Elsõsegély</b></p>
            </td>
            <td>
                <p align="center"><b>Információ</b></p>
            </td>
            <td>
                <p align="center"><b>Ruhapótlás</b></p>
            </td>
            <td>
                <p align="center"><b>Gyógyszer</b></p>
            </td>
            <td>
                <p align="center"><b>Egyéb</b></p>
            </td>
        </tr>
</thead><tbody>
        <tr>
            <td height="42"> </td>
            <td height="35">
                <p align="center"><select name="tea" size="1">
                    <option value="igen" selected>Igen</option>
                    <option value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="telepules" size="1">
                    <option <?= $telepules_egy; ?> value="5">Tatabánya 1</option>
                    <option <?= $telepules_ketto; ?> value="6">Tatabánya 2</option>
                    <option value="2">Tata</option>
                    <option value="3">Komárom</option>
                    <option value="4">Oroszlány</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="krizisintervencio" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="segito_kapcsolat" size="1">
                    <option value="igen" selected>Igen</option>
                    <option value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="elsosegely" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="informacio" size="1">
                    <option value="igen" selected>Igen</option>
                    <option value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="ruhapotlas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="gyogyszer" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="egyeb" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
        </tr>
</tbody>
        <tr>
            <th width="1178" colspan="10">
                <p><input type="submit" name="reszletek" value="Adatok rögzítése"></p>
            </th>
        </tr>
</table>
<?php
 } elseif ($_GET['adatbazis'] == 2 ) { 
 ?>
<table id="pattern-style-a" align="center" width="100%">
	<thead>
        <tr>
            <td colspan="14">
                <p align="center">
                <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
            </td>
        </tr>
    <tr>
            <td>
                <p align="center"><b>Az.</b></p>
            </td>
            <td>
                <p align="center"><b>Dátum</b></p>
            </td>
            <td>
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td>
                <p align="center"><b>Születési  év </b></p>
            </td>
            <td>
                <p align="center"><b>Regisztrálás</b></p>
            </td>
            <td>
                <p align="center"><b>Igazolvány hosszabbítás</b></p>
            </td>
            <td>
                <p align="center"><b>Igazolvány pótlása</b></p>
            </td>
            <td>
                <p align="center"><b>Segélyezéshez dokumentum</b></p>
            </td>
            <td>
                <p align="center"><b>Illetékmentesség kiállítása</b></p>
            </td>
            <td>
                <p align="center"><b>TAJ igénylés</b></p>
            </td>
            <td>
                <p align="center"><b>SzIG igénylés</b></p>
            </td>
            <td>
                <p align="center"><b>Lakcímkártya igénylés</b></p>
            </td>
            <td>
                <p align="center"><b>Adókártya igénylés</b></p>
            </td>
            <td>
                <p align="center"><b>Anyakönyvi igénylés</b></p>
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
    <?  $hufnyi = mysql_fetch_array( $adatbevitel_reszletek ); ?>
    <tr>
            <td>            <p align="center"><? print $hufnyi['id']; ?></p>
</td>
            <td>            <p align="center"><? print "<strong>".$hufnyi['frissites_datum']."</strong>"; ?></p>
</td>
            <td>            <p align="center"><? print "<strong>".$hufnyi['vezeteknev'].' '.$hufnyi['keresztnev']."</strong>"; ?></p>
</td>
            <td>            <p align="center"><?echo "<i>(".$hufnyi['szul_ido'].")</i><br><strong>".birthday($hufnyi['szul_ido'])." év</strong>";
?> </p>
</td>
            <td>            <p align="center"><select name="regisztralas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select>        </p>
</td>
            <td>            <p align="center"><select name="ighosszabbitas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="igpotlas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="segely" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="illetekmentesseg" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="tajigenyles" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="szigigenyles" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="lakcimigenyles" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="adokartyaigenyles" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
            <td>            <p align="center"><select name="anyakonyviigenyles" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
</td>
    </tr>
    <tr>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td>
                <p align="center"><b>Erkölcsi beszerzés</b></p>
            </td>
            <td>
                <p align="center"><b>Képzési papírok pótlása</b></p>
            </td>
            <td>
                <p align="center"><b>Nyugdíj intézése</b></p>
            </td>
            <td>
                <p align="center"><b>Információny&uacute;jtás</b></p>
            </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td>
                <p align="center"><b>Egyéb</b></p>
            </td>
    </tr>
        <tr>
        <td>
         </td>
        <td>
         </td>
        <td>
         </td>
        <td>
         </td>
        <td>
            <p align="center"><select name="erkolcsi" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select>        </p>
        </td>
        <td>
            <p align="center"><select name="kepzesi_papirok" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="nyugdij_intezese" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
            <p align="center"><select name="info_nyujtas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        <td>
         </td>
        <td>
         </td>
        <td>
         </td>
        <td>
         </td>
        <td>
         </td>
        
        <td>
            <p align="center"><select name="egyeb_ugyfelfogadas" size="1">
                <option value="igen">Igen</option>
                <option selected value="nem">Nem</option>
</select></p>
        </td>
        </tr></tbody>
        <tr>
            <th colspan="14">
                <p><input type="submit" name="reszletek" value="Adatok rögzítése"></p>
            </th>
        </tr>
</table>
<?php
 } elseif ($_GET['adatbazis'] == 9 ) { 
 ?>
<table id="pattern-style-a" align="center">
	<thead>
        <tr>
            <td colspan="14">
                <p align="center">
                <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
            </td>
        </tr>
    <tr>
            <td>
                <p align="center"><b>Az.</b></p>
            </td>
            <td>
                <p align="center"><b>Dátum</b></p>
            </td>
            <td>
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td>
                <p align="center"><b>Születési  év </b></p>
            </td>
            <td>
                <p align="center"><b>Internetes álláskeresés</b></p>
            </td>
            <td>
                <p align="center"><b>Telefonos ügyintézés</b></p>
            </td>
            <td>
                <p align="center"><b>Online ügyintézés</b></p>
            </td>
            <td>
                <p align="center"><b>Önéletrajz kialakítás</b></p>
            </td>
            <td>
                <p align="center"><b>Motívációs levél</b></p>
            </td>
            <td>
                <p align="center"><b>Tesztírás</b></p>
            </td>
            <td>
                <p align="center"><b>Állásinterj&uacute; felkészítõ</b></p>
            </td>
            <td>
                <p align="center"><b>szituációs gyakorlatok</b></p>
            </td>
            <td>
                <p align="center"><b>Tapasztalatok átbeszélése</b></p>
            </td>
            <td>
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
    <?  $hufnyi = mysql_fetch_array( $adatbevitel_reszletek ); ?>
        <tr>
            <td>
                <p align="center"><? print $hufnyi['id']; ?></p>
            </td>
            <td>
                <p align="center"><? print "<strong>".$hufnyi['frissites_datum']."</strong>"; ?></p>
            </td>
            <td>
                <p align="center"><? print "<strong>".$hufnyi['vezeteknev'].' '.$hufnyi['keresztnev']."</strong>"; ?></p>
            </td>
            <td>
                <p align="center"><?echo "<i>(".$hufnyi['szul_ido'].")</i><br><strong>".birthday($hufnyi['szul_ido'])." év</strong>";
?></p>
            </td>
            <td>
                <p align="center"><select name="allas_internet" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_telefon" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_online_ugy" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_oneletrajz" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_motivacios" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_tesztiras" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_interju" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_szituacios" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_tapasztalatok" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td> </td>
        </tr>
    <tr>
            <td>             </td>
            <td>             </td>
            <td>             </td>
            <td>             </td>
            <td>
                <p align="center"><b>Álláskeresési terv</b></p>
            </td>
            <td>
                <p align="center"><b>Információs tanácsadás</b></p>
            </td>
            <td>
                <p align="center"><b>Képzési tanácsadás</b></p>
            </td>
            <td>
                <p align="center"><b>Munkatanácsadás</b></p>
            </td>
            <td>
                <p align="center"><b>Pályatanácsadás</b></p>
            </td>
            <td>
                <p align="center"><b>Álláskeresési tanácsadás</b></p>
            </td>
            <td>
                <p align="center"> </p>
            </td>
            <td>
                <p align="center"> </p>
            </td>
            <td>
                <p align="center"> </p>
            </td>
            <td> </td>
    </tr>
        <tr>
            <td>
             </td>
            <td>
             </td>
            <td>
             </td>
            <td>
             </td>
            <td>
                <p align="center"><select name="allas_terv" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_info_tanacsadas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_kepzesi_tanacsadas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_munkatanacsadas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_palyatanacsadas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="allas_tanacsadas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"> </p>
            </td>
            <td>
                <p align="center"> </p>
            </td>
            <td>
                <p align="center"> </p>
            </td>
        
        <td>
         </td>
        </tr>
</tbody>
        <tr>
            <th colspan="10">
                <p><input type="submit" name="reszletek" value="Adatok rögzítése"></p>
            </th>
        </tr>
</table>
<?php
 } elseif ($_GET['adatbazis'] == 10 ) { 
 ?>
<table id="pattern-style-a" align="center">
	<thead>
        <tr>
            <td colspan="10">
                <p align="center">
                <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
            </td>
        </tr>
    <tr>
            <td>
                <p align="center"><b>Az.</b></p>
            </td>
            <td>
                <p align="center"><b>Dátum</b></p>
            </td>
            <td>
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td>
                <p align="center"><b>Születési  év </b></p>
            </td>
            <td>
                <p align="center"><b>Krízis helyben</b></p>
            </td>
            <td>
                <p align="center"><b>Krízis vidéken</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás ÉMH</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás HÁSZ</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás haza</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás más intézménybe</b></p>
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
    <?  $hufnyi = mysql_fetch_array( $adatbevitel_reszletek ); ?>
        <tr>
            <td>
                <p align="center"><? print $hufnyi['id']; ?></p>
            </td>
            <td>
                <p align="center"><? print "<strong>".$hufnyi['frissites_datum']."</strong>"; ?></p>
            </td>
            <td>
                <p align="center"><? print "<strong>".$hufnyi['vezeteknev'].' '.$hufnyi['keresztnev']."</strong>"; ?></p>
            </td>
            <td>
                <p align="center"><?echo "<i>(".$hufnyi['szul_ido'].")</i><br><strong>".birthday($hufnyi['szul_ido'])." év</strong>";
?></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_helyben" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_videk" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_ejjeli" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_atmeneti" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_haza" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
 
            <td>
                <p align="center"><b><select name="krizis_szallitas_mas_intezmeny" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
        </tr>
        <tr>
            <td>             </td>
            <td>
                <p align="center"><b>Honnan<br>
</b><b>(szállítás)</b></p>
            </td>
            <td>
                <p align="center"><b>Hova<br>
</b><b>(szállítás)</b></p>
            </td>
            <td>
                <p align="center"><b>Hamis riasztás</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás rendõrségre</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás kórházba</b></p>
            </td>
            <td>
                <p align="center"><b>Szállítás zsilipszobába</b></p>
            </td>
            <td>
                <p align="center"><b>Telefonálás</b></p>
            </td>
            <td>
                <p align="center"><b>Elsõsegélyny&uacute;jtás</b></p>
            </td>
         
            <td>
                <p align="center"><b>Egyéb</b></p>
            </td>
        </tr>
        <tr>
            <td>
             </td>
            <td>
<? $city_data_honnan = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());
	print "<select name='krizis_honnan' size='1'>";
	while($honnan = mysql_fetch_array( $city_data_honnan )) { 
    print "<option ".$selected." value='".$honnan['cit_id']."'>".$honnan['cit_name']." (".$honnan['cit_zip'].")</option>";
						}
	print "</select>"; ?>            </td>
            <td>
<? $city_data_hova = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());
	print "<select name='krizis_hova' size='1'>";
	while($hova = mysql_fetch_array( $city_data_hova )) { 
    print "<option ".$selected." value='".$hova['cit_id']."'>".$hova['cit_name']." (".$hova['cit_zip'].")</option>";
						}
	print "</select>"; ?>            </td>
            <td>
                <p align="center"><select name="krizis_hamis_riasztas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_rendorseg" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_korhaz" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_szallitas_zsilipszoba" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_telefon" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="elsosegely" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="krizis_egyeb" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></b></p>
            </td>
        </tr>
</tbody>
        <tr>
            <th colspan="10">
                <p><input type="submit" name="reszletek" value="Adatok rögzítése"></p>
            </th>
        </tr>
</table>
<? } else {?>
<table id="pattern-style-a" align="center" width="100%">
	<thead>
    <tr>
        <td colspan="13">
            <p align="center">
                
            <h1 align="center"><?= $szolg; ?> forgalmi napló részletek</h1>
        </td>
    </tr>
    <tr>
            <td>
                <p align="center"><b>Az.</b></p>
            </td>
            <td>
                <p align="center"><b>Dátum</b></p>
            </td>
            <td>
                <p align="center"><b>Ügyfél neve</b></p>
            </td>
            <td>
                <p align="center"><b>Születési  év </b></p>
            </td>
            <td>
                <p align="center"><b>Tisztálkodás</b></p>
            </td>
            <td>
                <p align="center"><b>Étel</b></p>
            </td>
            <td>
                <p align="center"><b>Mosás</b></p>
            </td>
            <td>
                <p align="center"><b>Csomagmegõrzés</b></p>
            </td>
            <td>
                <p align="center"><b>Elfoglalt ágy</b></p>
            </td>
            <td>
                <p align="center"><b>Étel</b></p>
            </td>
            <td width="47">
                <p align="center"><b>Gyógyszer</b></p>
            </td>
            <td width="47">
                <p align="center"><b>Ruhapótlás</b></p>
            </td>
            <td width="47">
                <p align="center"><b>Egyéb</b></p>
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
    <?  $hufnyi = mysql_fetch_array( $adatbevitel_reszletek ); ?>
        <tr>
            <td>
                <p align="center"><? print $hufnyi['id']; ?></p>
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
            <td>
                <p align="center"><select name="tisztalkodas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select>        </p>
            </td>
        
            <td>
                <p align="center"><select name="melegites" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="mosas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="csomagmegorzes" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="agyi" size="1">
                    <option selected value="1">1 konténer</option>
                    <option value="2">2 konténer</option>
                    <option value="4">3 konténer</option>
                    <option value="3">+ konténer</option>
</select><select name="agyii" size="1">
                    <option selected value="1">a felsõ</option>
                    <option value="2">az alsó</option>
</select><select name="agyiii" size="1">
                    <option selected value="1">1-es</option>
                    <option value="2">2-es</option>
                    <option value="3">3-as</option>
                    <option value="4">4-es</option>
                    <option value="5">5-ös</option>
                    <option value="6">6-os</option>
                    <option value="7">7-es</option>
                    <option value="8">8-as</option>
                    <option value="9">9-es</option>
</select><select name="agyiv" size="1">
                    <option selected value="1">ágy</option>
                    <option value="2">matrac</option>
                    <option value="3">föld</option>
                    <option value="4">szék</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="etel" size="1">
                    <option value="igen">Igen</option>
                    <option value="nem" selected>Nem</option>
</select></p>
            </td>
            <td width="48">
                <p align="center"><select name="gyogyszer" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td width="48">
                <p align="center"><select name="ruhapotlas" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
            <td width="48">
                <p align="center"><select name="egyeb" size="1">
                    <option value="igen">Igen</option>
                    <option selected value="nem">Nem</option>
</select></p>
            </td>
        </tr>
</tbody>
        <tr>
            <th colspan="13">
                <p><input type="submit" name="reszletek" value="Adatok rögzítése"><input type="hidden" name="ugyintezes" value="nem"><input type="hidden" name="szocialis" value="nem"><input type="hidden" name="postacim" value="nem"><? if ($_GET['adatbazis'] == 4) print '<input type="hidden" name="melyiknap" value="'.$_GET["melyiknap"].'">'; ?></p>
            </th>
        </tr>
</table>
<? } ?>
</form>
<? include("footer.php"); ?>