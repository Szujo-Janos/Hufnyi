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
	$szolg = "Utcai szociális munka szolgálat 3";
	$reszletek = "gondozo-3-tablazat.php";
} elseif (($_GET[adatbazis]) == 8) {
    $csere = "teajarat_2";
	$szolg = "Teajárat 2";
	$reszletek = "gondozo-4-tablazat.php";
}
	include("kapcsolat.php");
	
	$str = date("Ymd");
	echo $header;
	echo $bar; ?>
	
<form name="reszletes" action="hatterirodafelvitel.php" method="post">
<table id="pattern-style-a" align="center">
	<thead>
        <tr>
            <td colspan="11">
                <p align="center">
                
                <h1 align="center"><?= $szolg; ?> háttérirodai munka</h1>
            </td>
        </tr>
        <tr>
            <td>
                <p align="center"><b>Adminisztráció
 </b></p>
            </td>
            <td>
                <p align="center"><b>Adományok kezelése
 </b></p>
            </td>
            <td>
                <p align="center"><b>Telefonos kapcsolattartás Ügyfél érdekében
 </b></p>
            </td>
            <td>
                <p align="center"><b>Telefonos kapcsolattartás Önkormányzat
 </b></p>
            </td>
            <td>
                <p align="center"><b>Telefonos kapcsolattartás Civil szervekhez</b></p>
            </td>
            <td>
                <p align="center"><b>Bejelentés fogadása</b></p>
            </td>
            <td>
                <p align="center"><b>Információ, tájékoztatás</b></p>
            </td>
            <td>
                <p align="center"><b>Szolgáltatásokhoz való hozzáférés segítése</b></p>
            </td>
            <td>
                <p align="center"><b>Munkához való hozzáférés segítése</b></p>
            </td>
            <td>
                <p align="center"><b>Lakhatáshoz való hozzáférés segítése</b></p>
            </td>
            <td>
                <p align="center"><b>Iratpótlás</b></p>
            </td>
        </tr>
    </thead><tbody>
        <tr>
            <td>
                <p align="center"><b><input type="text" name="adminisztracio" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="adomanyok_kezelese" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="telefonos_kapcsolattartas_ugyfel" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="telefonos_kapcsolattartas_onk" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="telefonos_kapcsolattartas_civil" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="bejelentes" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="informacio" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="szolgaltatasokhoz" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="munkahoz" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="lakhatashoz" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="iratpotlas" maxlength="3" size="3" value="0"></b></p>
            </td>
        
        </tr></tbody><thead>
        <tr>
            <th>
                <p align="center"><b>Fertõtlenítés</b></p>
            </th>
            <th>
                <p align="center"><b>Munkamegbeszélés</b></p>
            </th>
            <th>
                <p align="center"><b>Elsõsegély ny&uacute;jtás</b></p>
            </th>
            <th>
                <p align="center"><b>Csomagmegõrzés</b></p>
            </th>
            <th>
                <p align="center"><b>Posta átadása</b></p>
            </th>
            <th>
                <p align="center"><b>Csoportfoglalkozás</b></p>
            </th>
            <th>
                <p align="center"><b>Segítõ beszélgetés</b></p>
            </th>
            <th>
                <p align="center"><b>Utcai munka elõkészítése</b></p>
            </th>
            <th>
                <p align="center"><b>Önkéntesek felkészítése</b></p>
            </th>
            <th>
                <p align="center"><b>Leltározás</b></p>
            </th>
            <th>
                <p align="center"><b>Jogi információ, áldozatsegítés</b></p>
            </th>
        </tr></thead><tbody>
        <tr>
            <td>
                <p align="center"><b><select name="fertotlenites" size="1">
                    <option selected value="nem">Nem</option>
                    <option value="igen">Igen</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><select name="munkamegbeszeles" size="1">
                    <option selected value="nem">Nem</option>
                    <option value="igen">Igen</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="elsosegely" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="csomagmegorzes" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="posta" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="csoportfoglalkozas" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="segito_beszelgetes" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><select name="utcai_munka_elokeszites" size="1">
                    <option value="nem">Nem</option>
                    <option value="igen" selected>Igen</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="onkentesek" maxlength="3" size="3" value="0"></b></p>
            </td>
            <td>
                <p align="center"><b><select name="leltarozas" size="1">
                    <option selected value="nem">Nem</option>
                    <option value="igen">Igen</option>
</select></b></p>
            </td>
            <td>
                <p align="center"><b><input type="text" name="jogi_informacio" maxlength="3" size="3" value="0"></b></p>
            </td>
        </tr>
        <tr>
            <th colspan="11">
                <p><b>Dátum:</b> <?= date('Y.m.d.'); ?> | <b>Esetkezelõ:</b> <?= $esetkezelo; ?></p>
            </th>
        </tr></tbody>
        <tr>
            <th colspan="11">
                <p>
				<? 
				$hatter_data = "SELECT * FROM teruleti_munka WHERE frissites_datum = '".date('Y-m-d')."' AND tipus = '0' AND adatbazis = '".$_GET['adatbazis']."'";
				$hatter_query = mysql_query($hatter_data) or die(mysql_error());
				$hatter = mysql_fetch_array( $hatter_query );
					if (!mysql_num_rows($hatter_query))
					{ ?>
						<input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']; ?>"><input type="hidden" name="esetkezelo" value="<?= $esetkezelo; ?>"><input type="hidden" name="tipus" value="0"><input type="submit" name="reszletek" value="Adatok rögzítése">
					<?
					} else {
					?>
				<b>Kitöltve! </b><? } ?></p>
            </th>
        </tr>
</table>
</form>
<? include("footer.php"); ?>