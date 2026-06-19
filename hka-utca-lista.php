<? 
	require("auth.php");
	require("inc.php");
?>
<? if (!ISSET($_GET[adatbazis])) { 
	include("intro.php");
	}
?>
<?php
if (($_GET[adatbazis]) == 1) {
    $csere = "teajarat";
	$szolg = "Teajárat";
	$reszletek = "teajarat-tablazat.php";
} elseif (($_GET[adatbazis]) == 2) {
    $csere = "ugyfelfogadas";
	$szolg = "Ügyfélfogadás";
	$reszletek = "teajarat-tablazat.php";
} elseif (($_GET[adatbazis]) == 3) {
    $csere = "nappali_melegedo";
	$szolg = "Nappali melegedõ";
	$reszletek = "nappali-tablazat.php";
} elseif (($_GET[adatbazis]) == 4) {
    $csere = "idoszakos";
	$szolg = "Idõszakos";
	$reszletek = "idoszakos-tablazat.php";
} elseif (($_GET[adatbazis]) == 5) {
    $csere = "gondozo_1";
	$szolg = "Utcai szociális munka szolgálat 1";
	$reszletek = "gondozo-1-tablazat.php";
} elseif (($_GET[adatbazis]) == 6) {
    $csere = "gondozo_2";
	$szolg = "Utcai szociális munka szolgálat 2";
	$reszletek = "gondozo-2-tablazat.php";
} elseif (($_GET[adatbazis]) == 7) {
    $csere = "gondozo_3";
	$harmas = 'AND nap ='.$code;
	$szolg = "Utcai szociális munka szolgálat 3";
	$reszletek = "gondozo-3-tablazat.php";
} elseif (($_GET[adatbazis]) == 8) {
    $csere = "teajarat_2";
	$szolg = "Teajárat 2";
	$reszletek = "gondozo-4-tablazat.php";
}
	include("kapcsolat.php");
	include ("utca-lista-gyogyiknak.php");
//$ma = '2013-06-05';
//$ma = date(Y-m-d);
	$str = date("Ymd");
	echo $header;
	echo $bar; 
?>

<div id="divTopLeft"     style="width:180px; height:600px; position:absolute; z-index:1; visibility:; visibility:;"><? include("hka-utca-lista-float.php"); ?></div>
<form name="reszletes" action="hka-hatterirodafelvitel.php" method="post">
<table id="pattern-style-a" align="center">
	<thead>
        <tr>
            <td colspan="8">
                <p align="center">
                
                
                <h1 align="center"><?= $szolg; ?> területen végzett munka</h1>
            </td>
        </tr>
        <tr>
            <td>
                <p align="center"><b>Szociális térkép</b></p>
            </td>
            <td>
                <p align="center"><b>Terepfelmérés, felderítés</b></p>
            </td>
            <td>
                <p align="center"><b>Bejárás</b></p>
            </td>
            <td>
                <p align="center"><b>Tea</b></p>
            </td>
            <td>
                <p align="center"><b>Vitamin</b></p>
            </td>
            <td>
                <p align="center"><b>Takaró</b></p>
            </td>
            <td>
                <p align="center"><b>Aláfekvõ</b></p>
            </td>
            <td>
                <p align="center"><b>Ruhapótlás</b></p>
            </td>
        </tr>
    </thead><tbody>
        <tr>
            <td>
                <p align="center"><select name="szocterkep" size="1">
                    <option selected value="nem">Nem</option>
                    <option value="igen">Igen</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="terepfelmeres" size="1">
                    <option selected value="nem">Nem</option>
                    <option value="igen">Igen</option>
</select></p>
            </td>
            <td>
                <p align="center"><select name="bejaras" size="1">
                    <option value="nem">Nem</option>
                    <option value="igen" selected>Igen</option>
</select></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="teajarat" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Tea(); ?>"></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="vitamin" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Vitamin(); ?>"></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="takaro" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Takaro(); ?>"></p>
            </td>
            <td>
            
                <p align="center"><b><input type="text" name="alafekvo" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Alafekvo(); ?>"></p>
            
            </td>
            <td>
            
                <p align="center"><b><input type="text" name="ruhapotlas" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Ruhapotlas(); ?>"></p>
            
            </td>
        
        </tr>
</tbody><thead>
        <tr>
            <th>
                <p align="center"><b>Gyógyszer</b></p>
            </th>
            <th>
                <p align="center"><b>Segítõ kapcsolat</b></p>
            </th>
            <th>
                <p align="center"><b>Elsõsegély</b></p>
            </th>
            <th>
                <p align="center"><b>Információ</b></p>
            </th>
            <th>
                <p align="center"><b>Esetkezelés</b></p>
            </th>
            <th>
                <p align="center"><b>Krízisintervenció</b></p>
            </th>
            <th>
                <p align="center"><b>Nem tervezett szállítás</b></p>
            </th>
            <th>
                <p align="center"><b>Tervezett szállítás</b></p>
            </th>
        </tr>
</thead><tbody>
        <tr>
            <td>
                <p align="center"><b><input type="text" name="gyogyszer" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Gyogyszer(); ?>"></p>
            </td>
            <td>
            
                <p align="center"><b><input type="text" name="segito_kapcsolat" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= SegitoKapcsolat(); ?>"></p>
            
            </td>
            <td>
            
                <p align="center"><b><input type="text" name="elsosegely" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Elsosegely(); ?>"></p>
            
            </td>
            <td>
           
                <p align="center"><b><input type="text" name="informacio" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Informacio(); ?>"></p>
            
            </td>
            <td>
                <p align="center"><b><input type="text" name="esetkezeles" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= Esetkezeles(); ?>"></p>
            </td>
            <td>
            
            
                <p align="center"><b><input type="text" name="krizisintervencio" maxlength="3" size="3" value="0"></b> <img src="kepek/k/exclamation.png" align="absmiddle" title = "<?= KrizisIntervencio(); ?>"></p>
            
            
            </td>
            <td>
            
                <p align="center"><b><input type="text" name="nterv_szallitas" maxlength="3" size="3" value="0"></b></p>
            
            </td>
            <td>
            
                <p align="center"><b><input type="text" name="terv_szallitas" maxlength="3" size="3" value="0"></b></p>
            
            </td>
        </tr>
        <tr>
            <th colspan="8">
                <p><b>Dátum:</b> <input type="text" name="frissites_datum" value="<?= date('Y-m-d'); ?>" maxlength="10" size="10"> | <b>Esetkezelõ:</b> <?= $esetkezelo; ?> | <b>Nap:</b>  <?= $nap; ?> | <b>Megálló: </b><? $city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ORDER BY hid ASC ") or die(mysql_error());
	print "<select name='hid' size='1'>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<option ".$selected." value='".$varos['hid']."'>".$varos['helyszin']." ( ".$varosx['cit_name']." ) </option>";
						}
	print "</select>"; ?> </p>
            </th>
        </tr>
</tbody>
        <tr>
            <th colspan="8">
                <p><input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']; ?>"><input type="hidden" name="esetkezelo" value="<?= $esetkezelo; ?>"><input type="hidden" name="tipus" value="1"><input type="submit" name="reszletek" value="Adatok rögzítése"></p>
            </th>
        </tr>
</table>
</form>
<? include("footer.php"); ?>