<? ob_start(); ?>
<? 
require("auth.php");
require("inc.php");
?>
<? include("kapcsolat.php"); ?>
<? 	// $x = mysql_query("SELECT * FROM hufnyi WHERE id='$id'") or die(mysql_error());
for( $sza=1; $sza<=10; $sza++ )
{

}
	$x = mysql_query("select * from `hufnyi` where `id` = '$_GET[id]'") or die(mysql_error());
	$hufnyi = mysql_fetch_assoc( $x );
	if ($hufnyi['neme'] === 'nõ') { $nox = "Selected"; }else{ $ferfix = "Selected"; }
	if ($hufnyi['keringesi'] === 'Nem') { $k_nem = "Selected"; } elseif ($hufnyi['keringesi'] === 'N/A') { $k_na = "Selected"; } else { $k_igen = "Selected"; }
	if ($hufnyi['daganatos'] === 'Nem') { $d_nem = "Selected"; } elseif ($hufnyi['daganatos'] === 'N/A') { $d_na = "Selected"; }else { $d_igen = "Selected"; }
	if ($hufnyi['cukorbetegseg'] === 'Nem') { $c_nem = "Selected"; }elseif ($hufnyi['cukorbetegseg'] === 'N/A') { $c_na = "Selected"; }else { $c_igen = "Selected"; }
	if ($hufnyi['erzekelesi'] === 'Nem') { $e_nem = "Selected"; }elseif ($hufnyi['erzekelesi'] === 'N/A') { $e_na = "Selected"; }else{ $e_igen = "Selected"; }
	if ($hufnyi['motoros'] === 'Nem') { $m_nem = "Selected"; }elseif ($hufnyi['motoros'] === 'N/A') { $m_na = "Selected"; }else{ $m_igen = "Selected"; }
	if ($hufnyi['reumatikus'] === 'Nem') { $r_nem = "Selected"; }elseif ($hufnyi['reumatikus'] === 'N/A') { $r_na = "Selected"; }else{ $r_igen = "Selected"; }
	if ($hufnyi['vernyomas'] === 'Nem') { $v_nem = "Selected"; }elseif ($hufnyi['vernyomas'] === 'N/A') { $v_na = "Selected"; }else{ $v_igen = "Selected"; }
	if ($hufnyi['immunrendszeri'] === 'Nem') { $i_nem = "Selected"; }elseif ($hufnyi['immunrendszeri'] === 'N/A') { $i_na = "Selected"; }else{ $i_igen = "Selected"; }
	if ($hufnyi['funkcionalis'] === 'Nem') { $f_nem = "Selected"; }elseif ($hufnyi['funkcionalis'] === 'N/A') { $f_na = "Selected"; }else{ $f_igen = "Selected"; }
	if ($hufnyi['pszichiatriai'] === 'Nem') { $p_nem = "Selected"; }elseif ($hufnyi['pszichiatriai'] === 'N/A') { $p_na = "Selected"; }else{ $p_igen = "Selected"; }
	if ($hufnyi['van_jovedelme'] === 'Nem') { $v_nem = "Selected"; }elseif ($hufnyi['van_jovedelme'] === 'N/A') { $v_na = "Selected"; }else{ $v_igen = "Selected"; }
	if ($hufnyi['guberalasbol'] === 'Nem') { $gu_nem = "Selected"; }elseif ($hufnyi['guberalasbol'] === 'N/A') { $gu_na = "Selected"; }else{ $gu_igen = "Selected"; }
	if ($hufnyi['alkalmi'] === 'Nem') { $al_nem = "Selected"; }elseif ($hufnyi['alkalmi'] === 'N/A') { $al_na = "Selected"; }else{ $al_igen = "Selected"; }
	if ($hufnyi['fekete'] === 'Nem') { $fe_nem = "Selected"; }elseif ($hufnyi['fekete'] === 'N/A') { $fe_na = "Selected"; }else{ $fe_igen = "Selected"; }
	if ($hufnyi['illegalis'] === 'Nem') { $il_nem = "Selected"; }elseif ($hufnyi['illegalis'] === 'N/A') { $il_na = "Selected"; }else{ $il_igen = "Selected"; }
	if ($hufnyi['bejelentett'] === 'Nem') { $be_nem = "Selected"; }elseif ($hufnyi['bejelentett'] === 'N/A') { $be_na = "Selected"; }else{ $be_igen = "Selected"; }
	if ($hufnyi['valamilyen'] === 'Nem') { $va_nem = "Selected"; }elseif ($hufnyi['valamilyen'] === 'N/A') { $va_na = "Selected"; }else{ $va_igen = "Selected"; }
	if ($hufnyi['nyugdijbol'] === 'Nem') { $ny_nem = "Selected"; }elseif ($hufnyi['nyugdijbol'] === 'N/A') { $ny_na = "Selected"; }else{ $ny_igen = "Selected"; }
	if ($hufnyi['rokkant'] === 'Nem') { $ro_nem = "Selected"; }elseif ($hufnyi['rokkant'] === 'N/A') { $ro_na = "Selected"; }else{ $ro_igen = "Selected"; }
	if ($hufnyi['egyeb_beteg'] === 'Nem') { $eg_nem = "Selected"; }elseif ($hufnyi['egyeb_beteg'] === 'N/A') { $eg_na = "Selected"; }else{ $eg_igen = "Selected"; }
	
// iskolai végzettség

if ($hufnyi['iskolai_vegzettseg'] === '1') { $vegzettseg_1 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '2') { $vegzettseg_2 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '3') { $vegzettseg_3 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '4') { $vegzettseg_4 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '5') { $vegzettseg_5 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '6') { $vegzettseg_6 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '7') { $vegzettseg_7 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '8') { $vegzettseg_8 = "Selected"; }
	
?>
<?
echo $header;
echo $bar;


$esetkezelo_lista = mysql_query("select * from `esetkezelok` where `id` = '$_GET[id]'") or die(mysql_error());
$esetkezelo_nev = mysql_fetch_array($esetkezelo_lista);
$esetkezelo_szam = mysql_num_rows($esetkezelo_lista);
if (($esetkezelo_szam < 1) OR ($hufnyi['esetkezelo'] === 'USZSE')) { $esetkezelo_neve = "Nincs megadva esetfelelõs!!"; } else { $esetkezelo_neve = $hufnyi['esetkezelo']; }



?>
<form name="hufnyilvantarto" target="_self" metdod="post" action="modosit.php" method="post">
<p></p>
    <table id="pattern-style-a" align="center">
        <thead>
        <tr>
            <td colspan="5">
                <p align="center"><h2 align="center"><b><i class="icon-edit"></i>Adatlap szerkesztése</b></h2></p>
            </td>
        </tr></thead>
		<tbody>
        <tr>
            <td scope="col">
                <p align="right"><b>Vezetéknév</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="vezeteknev" size="20" value="<?= trim($hufnyi['vezeteknev'])?>">  </p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Keresztnév</b></p>
            </td>
            <td colspan="4">
                <p><input type="text" name="keresztnev" size="20" value="<?= trim($hufnyi['keresztnev'])?>">   </p>
            </td>
        </tr>
        <tr>
            <td scope="col" colspan="5">
                <p align="center"><b>Neme </b><select name="neme" size="1">
                    <option <?= $ferfix; ?> value="1">Férfi</option>
                    <option <?= $nox; ?> value="2">Nõ</option>
</select>  | <b> Szolgálat </b> <select name="szolgalat" size="1">
                    <? if (($hufnyi['szolgalat']) == 1) {
$e = "selected"; 
  } elseif (($hufnyi['szolgalat']) == 2) {
  $k = "selected";
  } elseif (($hufnyi['szolgalat']) == 3) {
  $h = "selected";
  } elseif (($hufnyi['szolgalat']) == 99) {
  $ki = "selected"; 
  }	?>
                    <option value="0">-- Válassz --</option>
                    <option <?= $e; ?> value="1">1</option>
                    <option <?= $k; ?> value="2">2</option>
                    <option <?= $h; ?> value="3">3</option>
                    <option <?= $ki; ?> value="99">Parkoló</option>
</select> | <b>Térség</b> <select name="terseg" size="1">
                    <? if (($hufnyi['terseg']) == 4) {
$tt = "selected"; 
  } elseif (($hufnyi['terseg']) == 5) {
  $oo = "selected";
  } elseif (($hufnyi['terseg']) == 6) {
  $kk = "selected";
  } elseif (($hufnyi['terseg']) == 0) {
  $null = "selected"; 
  }	?>
                    <option <?= $null; ?> value="0">-- Válassz --</option>
                    <option <?= $tt; ?> value="4">Tata</option>
                    <option <?= $oo; ?> value="5">Oroszlány</option>
                    <option <?= $kk; ?> value="6">Komárom</option>

</select> <b>Régi hajléktalan ig. száma</b> <input type="text" name="hajlektalan_ig" value="<?= trim($hufnyi['hajlektalan_ig']) ?> " maxlength="4" size="4"></p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Születési vezetéknév</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="szul_vezeteknev" size="20" value="<?= trim($hufnyi['szul_vezeteknev']) ?> "> <img align="absmiddle" src="kepek/k/info.png" title="Még módosítható!"></p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Születési keresztnév</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="szul_keresztnev" size="20" value="<?= trim($hufnyi['szul_keresztnev']) ?>"> <img align="absmiddle" src="kepek/k/info.png" title="Még módosítható!"></p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Anyja vezetékneve</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="anyja_vezeteknev" size="20" value="<?= trim($hufnyi['anyja_vezeteknev'])?>"></p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Anyja keresztneve</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="anyja_keresztnev" size="20" value="<?= trim($hufnyi['anyja_keresztnev'])?>"></p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Születési hely, idõ</b></p>
            </td>
            <td  colspan="4"><? $city_data = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());

	print "<select name='szul_hely' size='1'>";
	while($varos = mysql_fetch_array( $city_data )) {
	if ($hufnyi['szul_hely'] == $varos['cit_id']) { $selected = "selected"; } else { $selected = ""; }
    print "<option ".$selected." value='".$varos['cit_id']."'>".$varos['cit_name']." (".$varos['cit_zip'].")</option>";
						}
	print "</select>"; ?><br><input type="text" name="szul_ido" size="10" value="<?= $hufnyi['szul_ido']?>"> Helyes formátum: ( <b>ÉÉÉÉ-HH-NN</b> )</td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Regisztráció dátuma</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="regisztracio_ideje" size="10" value="<?= $hufnyi['regisztracio_ideje']?>"> Helyes formátum: ( <b>ÉÉÉÉ-HH-NN</b> )</p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>TAJ-száma</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="tajszam" size="20" value="<?= $hufnyi['tajszam']?>" maxlength="9"> <img align="absmiddle" src="kepek/k/info.png" title="Csak a 9 jegyû számot írd be!"> Csak a 9 jegyû számot írd be!</p>
            </td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Személyi igazolvány száma</b></p>
            </td>
            <td  colspan="4"><input type="text" name="szigszam" size="20" value="<?= $hufnyi['szigszam']?>"></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Nyugdíj törzsszáma</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="lakcimkartyaszam" size="20" value="<?= $hufnyi['lakcimkartyaszam']?>" maxlength="9"> <img align="absmiddle" src="kepek/k/info.png" title="Csak a 9 jegyû számot írd be!"> Csak a 9 jegyû számot írd be!</p>
            </td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right"><b>Tartózkodási helye:</b></p>
            </td>
            <td valign="middle" colspan="4">
                <p><select name="tartozkodasi_helye" size="1">
                    <? if (($hufnyi['tartozkodasi_helye']) == 1) {
			$ee = "selected"; 
   } elseif (($hufnyi['tartozkodasi_helye']) == 2) {
   			$kk = "selected";
   } elseif (($hufnyi['tartozkodasi_helye']) == 3) {
   			$hh = "selected";
	} elseif (($hufnyi['tartozkodasi_helye']) == 4) {
   			$nn = "selected";
	} elseif (($hufnyi['tartozkodasi_helye']) == 5) {
   			$ll = "selected";
	} elseif (($hufnyi['tartozkodasi_helye']) == 99) {
   			$bb = "selected";
   } ?>
                    <option selected value="0">-- Válassz --</option>
                    <option <?= $ll; ?> value="5">Lakás</option>
                    <option <?= $hh; ?> value="3">Kiskert</option>
                    <option <?= $ee; ?> value="1">Átmeneti szálló</option>
                    <option <?= $kk; ?> value="2">Éjjeli menedékhely</option>
                    <option <?= $nn; ?> value="4">Utca</option>
                    <option <?= $bb; ?> value="99">Börtön</option>
</select> | <b>Orvosa:</b> <select name="orvosa" size="1">
<? if (($hufnyi['orvosa']) == 1) {
			$oee = "selected"; 
   } elseif (($hufnyi['orvosa']) == 2) {
   			$okk = "selected";
   } elseif (($hufnyi['orvosa']) == 3) {
   			$ohh = "selected";
	} elseif (($hufnyi['orvosa']) == 4) {
   			$onn = "selected"; } 
?>
                    <option selected value="0">-- Válassz --</option>
                    <option <?= $oee; ?> value="1">Example Doctor 1</option>
                    <option <?= $okk; ?> value="2">Example Doctor 2</option>
                    <option <?= $ohh; ?> value="3">Example Doctor 3</option>
                    <option <?= $onn; ?> value="4">Example Doctor 4</option>
</select></p>
            </td>
        </tr>
        <tr>
            <td  valign="middle" rowspan="5">
                <p align="right"><b>Diagnosztizált betegségek</b></p>
            </td>
            <td valign="middle">
                <p align="right">Keringési probléma?</p>
            </td>
            <td valign="middle"><select name="keringesi" size="1">
			<option <?= $k_na; ?> value="N/A">N/A</option>
                    <option <?= $k_igen; ?> value="Igen">Igen</option>
                    <option <?= $k_nem; ?> value="Nem">Nem</option>




</select></td>
            <td valign="middle">
                <p align="right">Reumatikus panasz?</p>
            </td>
            <td valign="middle"><select name="reumatikus" size="1">
		<option <?= $r_na; ?> value="N/A">N/A</option>
                    <option <?= $r_igen; ?> value="Igen">Igen</option>
                    <option <?= $r_nem; ?> value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Daganatos betegség?</p>
            </td>
            <td valign="middle"><select name="daganatos" size="1">
<option <?= $d_na; ?> value="N/A">N/A</option>
                    <option <?= $d_igen; ?> value="Igen">Igen</option>
                    <option <?= $d_nem; ?> value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Vérnyomás probléma?</p>
            </td>
            <td valign="middle"><select name="vernyomas" size="1">
<option <?= $v_na; ?> value="N/A">N/A</option>
                    <option <?= $v_igen; ?> value="Igen">Igen</option>
                    <option <?= $v_nem; ?> value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Cukorbetegség?</p>
            </td>
            <td valign="middle"><select name="cukorbetegseg" size="1">
<option <?= $c_na; ?> value="N/A">N/A</option>
                    <option <?= $c_igen; ?> value="Igen">Igen</option>
                    <option <?= $c_nem; ?> value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Immunrendszeri megbetegedés?</p>
            </td>
            <td valign="middle"><select name="immunrendszeri" size="1">
<option <?= $i_na; ?> value="N/A">N/A</option>
                    <option <?= $i_igen; ?> value="Igen">Igen</option>
                    <option <?= $i_nem; ?> value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Érzékelési gondok?</p>
            </td>
            <td valign="middle"><select name="erzekelesi" size="1">
<option <?= $e_na; ?> value="N/A">N/A</option>
                    <option <?= $e_igen; ?> value="Igen">Igen</option>
                    <option <?= $e_nem; ?> value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Funkcionális zavar?</p>
            </td>
            <td valign="middle"><select name="funkcionalis" size="1">
<option <?= $f_na; ?> value="N/A">N/A</option>
                    <option <?= $f_igen; ?> value="Igen">Igen</option>
                    <option <?= $f_nem; ?> value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Motoros rendellenesség?</p>
            </td>
            <td valign="middle"><select name="motoros" size="1">
<option <?= $m_na; ?> value="N/A">N/A</option>
                    <option <?= $m_igen; ?> value="Igen">Igen</option>
                    <option <?= $m_nem; ?> value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Pszichiátriai kezelés?</p>
            </td>
            <td valign="middle"><select name="pszichiatriai" size="1">
<option <?= $p_na; ?> value="N/A">N/A</option>
                    <option <?= $p_igen; ?> value="Igen">Igen</option>
                    <option <?= $p_nem; ?> value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Mióta hajléktalan (év)</b></p>
            </td>
            <td  colspan="4"><input type="text" name="miota_hajlektalan" size="4" value="<?= $hufnyi['miota_hajlektalan']?>" maxlength="4">  <img align="absmiddle" src="kepek/k/info.png" title="Csak az évet add meg!"></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Legmagasabb iskolai végzettsége</b></p>
            </td>
            <td  colspan="4"><select name="iskolai_vegzettseg" size="1">
                    <option <?= $vegzettseg_1; ?> value="1">Kevesebb, mint 8 általános</option>
                    <option <?= $vegzettseg_2; ?> value="2">8. általános</option>
                    <option <?= $vegzettseg_3; ?> value="3">Szakiskola</option>
                    <option <?= $vegzettseg_4; ?> value="4">Szakközépiskola</option>
                    <option <?= $vegzettseg_5; ?> value="5">Gimnázium</option>
                    <option <?= $vegzettseg_6; ?> value="6">Fõiskola</option>
                    <option <?= $vegzettseg_7; ?> value="7">Egyetem</option>
                    <option <?= $vegzettseg_8; ?> value="8">Egyéb</option>
</select></td>
        </tr>
        <tr>
            <td  rowspan="5">
                <p align="right"><b>Jövedelem forrása</b></p>
            </td>
            <td scope="col">
                <p align="right">Van egyáltalán jövedelme?</p>
            </td>
            <td scope="col"><select name="van_jovedelme" size="1">
<option <?= $v_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $v_igen; ?>>Igen</option>
                    <option value="Nem" <?= $v_nem; ?>>Nem</option>
</select></td>
            <td scope="col">
                <p align="right">Bejelentett munkából?</p>
            </td>
            <td scope="col"><select name="bejelentett" size="1">
<option <?= $be_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $be_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $be_nem; ?>>Nem</option>
</select></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right">Guberálásból?</p>
            </td>
            <td scope="col"><select name="guberalasbol" size="1">
<option <?= $gu_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $gu_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $gu_nem; ?>>Nem</option>
</select></td>
            <td scope="col">
                <p align="right">Valamilyen támogatásból?</p>
            </td>
            <td scope="col"><select name="valamilyen" size="1">
<option <?= $va_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $va_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $va_nem; ?>>Nem</option>
</select></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right">Alkalmi munkából?</p>
            </td>
            <td scope="col"><select name="alkalmi" size="1">
<option <?= $al_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $al_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $al_nem; ?>>Nem</option>
</select></td>
            <td scope="col">
                <p align="right">Nyugdíjból?</p>
            </td>
            <td scope="col"><select name="nyugdijbol" size="1">
<option <?= $ny_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $ny_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $ny_nem; ?>>Nem</option>
</select></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right">Fekete munkából?</p>
            </td>
            <td scope="col"><select name="fekete" size="1">
<option <?= $fe_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $fe_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $fe_nem; ?>>Nem</option>
</select></td>
            <td scope="col">
                <p align="right">Rokkant nyugdíjból?</p>
            </td>
            <td scope="col"><select name="rokkant" size="1">
<option <?= $ro_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $ro_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $ro_nem; ?>>Nem</option>
</select></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right">Illegális tevékenységbõl?</p>
            </td>
            <td scope="col"><select name="illegalis" size="1">
<option <?= $il_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $il_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $il_nem; ?>>Nem</option>
</select></td>
            <td scope="col">
                <p align="right">Egyéb (alább megjegyzendõ)</p>
            </td>
            <td scope="col"><select name="egyeb_beteg" size="1">
<option <?= $eg_na; ?> value="N/A">N/A</option>
                    <option value="Igen" <?= $eg_igen; ?>>Igen</option>
                    <option value="Nem"  <?= $eg_nem; ?>>Nem</option>
</select></td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Átlagos havi jövedelme</b></p>
            </td>
            <td  colspan="4"><input type="text" name="atlagos_jovedelme" size="6" value="<?= $hufnyi['atlagos_jovedelme']?>"> HUF</td>
        </tr>
        <tr>
            <td scope="col">
                <p align="right"><b>Egyéb fontos megjegyzendõ szöveg</b></p>
            </td>
            <td  colspan="4"><textarea name="egyeb_szoveg" rows="5" cols="50"><?= $hufnyi['egyeb_szoveg']; ?></textarea></td>
        </tr>
        <tr>
		</tbody><thead>
            <td scope="col">
                <p align="right"><b>Elhunyt</b>:</p>
            </td>
		
            <td colspan="4">
			<?
			if ($hufnyi['elhunyt'] == 'igen') $elhunyt_zar="disabled=\"disabled\"";
			?>
			<select name="elhunyt" size="1" <? $elhunyt_zar; ?>>
			<?
			if ($hufnyi['elhunyt'] == 'igen') $elhunyt_i="Selected";
			else $elhunyt_n="Selected";
			?>
                    <option <?= $elhunyt_i; ?> value="Igen">Igen</option>
                    <option <?= $elhunyt_n; ?> value="Nem">Nem</option>
</select> | <b>Mikor:  </b><input type="text" name="elhunyt_mikor" size="4" value="<?= $hufnyi['elhunyt_mikor']?>" maxlength="4">             </td>
        </tr></thead><tbody>
        <tr>

            <td scope="col"><b>Esetfelelõs neve:</b></td>
            <td  colspan="4"><input type="text" name="esetkezelo" size="30" value="<?= $esetkezelo_neve; ?>" readonly>  <a href="esetkezelo_valtas.php?id=<?= $_GET['id']?>"><img align="absmiddle" src="kepek/esetkezelo_megadasa.png" ></td>
        </tr>
        </tbody>
        <tr>
            <td><b>Adatokat módosította:</b></td>
            <td colspan="4"><input type="text" name="esetkezelo_mod" size="30" value="<?= $_SESSION['felhasznalonev']?>" readonly>  </td>
        </tr>
        <tr>
            <th colspan="5">
                <p><input type="hidden" name="id" value="<?= $_GET['id']?>">
<input type="hidden" name="url" value="<?= $_SERVER['HTTP_REFERER']; ?>"><input type="hidden" name="esetkezelo_regi" value="<?= $hufnyi['esetkezelo']; ?>"><input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']; ?>">
</p>
                <p align="center"><input type="submit" name="form_submit" value="Adatok frissítése"> <a href ="index.php?adatbazis=<?= $_GET['adatbazis']; ?>">Mégse</a>
													</p>
            </th>
		</tbody><thead>
		
            <td colspan="5" align="center"><a href="kivezetes.php?id=<?= $_GET[id]; ?>"><h2><font color="FF0000">Ügyfél kivezetése <i class="icon-flag-checkered"></i></h2></a></p></td>
        </tr></thead><tbody>
        </tr>
    </table>
</form>
<? include("footer.php"); ?>