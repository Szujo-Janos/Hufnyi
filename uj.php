<? 
require("auth.php");
require("inc.php");

require("kapcsolat.php");echo $header;
echo $bar;
?>
<script>

var checkobj

function agreesubmit(el){
checkobj=el
if (document.all||document.getElementById){
for (i=0;i<checkobj.form.length;i++){  //hunt down submit button
var tempobj=checkobj.form.elements[i]
if(tempobj.type.toLowerCase()=="submit")
tempobj.disabled=!checkobj.checked
}
}
}

function defaultagree(el){
if (!document.all&&!document.getElementById){
if (window.checkobj&&checkobj.checked)
return true
else{
alert("Honnan van az info?")
return false
}
}
}

</script>
<form name="hufnyilvantarto" onSubmit="return defaultagree(this)" target="_self"  method="post" action="adatfelvitel.php" enctype="multipart/form-data">
<p></p>
	<table id="pattern-style-a" align="center">
        <thead>
        <tr>
            <td colspan="5">
                
                <p align="center"><b>Új ügyfél nyilvántartásba vétele</b></p>
            </td>
        </tr></thead>
		<tbody><tr>
            <td>
                <p align="right"><b>Vezetéknév</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="vezeteknev" size="20"></p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Keresztnév</b></p>
            </td>
            <td colspan="4">
                <p><input type="text" name="keresztnev" size="20"></p>
            </td>
        </tr>
        <tr>
            <td colspan="5">
                <p align="center"><b>Neme </b><select name="neme" size="1">
                    <option selected value="1">Férfi</option>
                    <option value="2">Nõ</option>
</select>  | <b> Szolgálat </b> <select name="szolgalat" size="1">
                    <option selected value="0">-- Válassz --</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="99">Parkoló</option>
</select>| <b>Térség </b><b><select name="terseg" size="1">
                    <option selected value="0">-- Válassz --</option>
                    <option value="4">Tata</option>
                    <option value="5">Oroszlány</option>
                    <option value="6">Komárom</option>
</select></b><b> | Régi hajléktalan ig. száma</b> <input type="text" name="hajlektalan_ig" value="0" maxlength="4" size="4"></p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Születési vezetéknév</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="szul_vezeteknev" size="20"> <img align="absmiddle" src="kepek/p/lock.png" title="Késõbb nem lesz módosítható!"></p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Születési keresztnév</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="szul_keresztnev" size="20"> <img align="absmiddle" src="kepek/p/lock.png" title="Késõbb nem lesz módosítható!"></p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Anyja vezetékneve</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="anyja_vezeteknev" size="20"></p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Anyja keresztneve</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="anyja_keresztnev" size="20"></p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Születési hely, idõ</b></p>
            </td>
            <td  colspan="4"><? $city_data = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());
	print "<select name='szul_hely' size='1'>";
	while($varos = mysql_fetch_array( $city_data )) { 
    print "<option ".$selected." value='".$varos['cit_id']."'>".$varos['cit_name']." (".$varos['cit_zip'].")</option>";
						}
	print "</select>"; ?><br><input type="text" name="szul_ido" size="10" value="<?= date('Y-m-d'); ?>"> Helyes formátum: ( <b>ÉÉÉÉ-HH-NN</b> )</td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Regisztráció dátuma</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="regisztracio_ideje" size="10" value="<?= date('Y-m-d'); ?>"> Helyes formátum: ( <b>ÉÉÉÉ-HH-NN</b> )</p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><span id="errmsg"></span>  <b>TAJ-száma</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="tajszam" id="quantity" size="20" value="123456789" maxlength="9"> <img align="absmiddle" src="kepek/k/info.png" title="Csak a 9 jegyû számot írd be!"> Csak a 9 jegyû számot írd be!</p>
            </td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Személyi igazolvány száma</b></p>
            </td>
            <td  colspan="4"><input type="text" name="szigszam" size="20"></td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Nyugdíj törzsszáma</b></p>
            </td>
            <td  colspan="4">
                <p><input type="text" name="lakcimkartyaszam" id="quantit" size="20" value="123456789" maxlength="9"> <img align="absmiddle" src="kepek/k/info.png" title="Csak a 9 jegyû számot írd be!"> <span id="errmsg2"></span></p>
            </td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right"><b>Tartózkodási helye:</b></p>
            </td>
            <td valign="middle" colspan="4">
                <p><select name="tartozkodasi_helye" size="1">
                    <option selected value="0">-- Válassz --</option>
                    <option value="5">Lakás</option>
                    <option value="3">Kiskert</option>
                    <option value="1">Átmeneti szálló</option>
                    <option value="2">Éjjeli menedékhely</option>
                    <option value="4">Utca</option>
                    <option value="99">Börtön</option>
</select> | <b>Orvosa:</b> <select name="orvosa" size="1">
                    <option selected value="0">-- Válassz --</option>
                    <option value="1">Example Doctor 1</option>
                    <option value="2">Example Doctor 2</option>
                    <option value="3">Example Doctor 3</option>
                    <option value="4">Example Doctor 4</option>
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
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Reumatikus panasz?</p>
            </td>
            <td valign="middle"><select name="reumatikus" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Daganatos betegség?</p>
            </td>
            <td valign="middle"><select name="daganatos" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Vérnyomás probléma?</p>
            </td>
            <td valign="middle"><select name="vernyomas" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Cukorbetegség?</p>
            </td>
            <td valign="middle"><select name="cukorbetegseg" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Immunrendszeri megbetegedés?</p>
            </td>
            <td valign="middle"><select name="immunrendszeri" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Érzékelési gondok?</p>
            </td>
            <td valign="middle"><select name="erzekelesi" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Funkcionális zavar?</p>
            </td>
            <td valign="middle"><select name="funkcionalis" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td valign="middle">
                <p align="right">Motoros rendellenesség?</p>
            </td>
            <td valign="middle"><select name="motoros" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
            <td valign="middle">
                <p align="right">Pszichiátriai kezelés?</p>
            </td>
            <td valign="middle"><select name="pszichiatriai" size="1">
                    <option value="Igen">Igen</option>
                    <option selected value="Nem">Nem</option>
</select></td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Mióta hajléktalan (év)</b></p>
            </td>
            <td  colspan="4"><input type="text" name="miota_hajlektalan" size="4" maxlength="4" value="<?= date('Y'); ?>">  <img align="absmiddle" src="kepek/k/info.png" title="Csak az évet add meg!"></td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Legmagasabb iskolai végzettsége</b></p>
            </td>
            <td  colspan="4"><select name="iskolai_vegzettseg" size="1">
                    <option selected value="1">Kevesebb, mint 8 általános</option>
                    <option value="2">8. általános</option>
                    <option value="3">Szakiskola</option>
                    <option value="4">Szakközépiskola</option>
                    <option value="5">Gimnázium</option>
                    <option value="6">Fõiskola</option>
                    <option value="7">Egyetem</option>
                    <option value="8">Egyéb</option>
</select></td>
        </tr>
        <tr>
            <td  rowspan="5">
                <p align="right"><b>Jövedelem forrása</b></p>
            </td>
            <td>
                <p align="right">Van egyáltalán jövedelme?</p>
            </td>
            <td><select name="van_jovedelme" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
            <td>
                <p align="right">Bejelentett munkából?</p>
            </td>
            <td><select name="bejelentett" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
        </tr>
        <tr>
            <td>
                <p align="right">Guberálásból?</p>
            </td>
            <td><select name="guberalasbol" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
            <td>
                <p align="right">Valamilyen támogatásból?</p>
            </td>
            <td><select name="valamilyen" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
        </tr>
        <tr>
            <td>
                <p align="right">Alkalmi munkából?</p>
            </td>
            <td><select name="alkalmi" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
            <td>
                <p align="right">Nyugdíjból?</p>
            </td>
            <td><select name="nyugdijbol" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
        </tr>
        <tr>
            <td>
                <p align="right">Fekete munkából?</p>
            </td>
            <td><select name="fekete" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
            <td>
                <p align="right">Rokkant nyugdíjból?</p>
            </td>
            <td><select name="rokkant" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
        </tr>
        <tr>
            <td>
                <p align="right">Illegális tevékenységbõl?</p>
            </td>
            <td><select name="illegalis" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
            <td>
                <p align="right">Egyéb (alább megjegyzendõ)</p>
            </td>
            <td><select name="egyeb_beteg" size="1">
                    <option value="Igen">Igen</option>
                    <option value="Nem" selected>Nem</option>
</select></td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Átlagos havi jövedelme</b></p>
            </td>
            <td  colspan="4"><input type="text" name="atlagos_jovedelme" id="jovedelem" size="6" maxlength="6"> HUF <span id="errmsgjovedelem"></span></td>
        </tr>
        <tr>
            <td>
                <p align="right"><b>Egyéb fontos megjegyzendõ szöveg</b><br>
(lehet naprakész, korlátlan karakterhasználat)</p>
            </td>
            <td  colspan="4"><textarea name="egyeb_szoveg" rows="5" cols="50"></textarea></td>
        </tr>
</tbody>
        <tr>
            <td><b><p align="right">Nincs esetfelelõs megadva!</b></td>
            <td colspan="4">Az adatlap szerkesztésnél ( <img align='absmiddle' src='kepek/k/user.png'> ikon az ügyfél neve mellett) tudod megadni a felvitel után. <input type="hidden" name="esetfelelos" size="30" readonly value="USZSE">  </td>
        </tr>
        <tr>
            <td colspan="5" style="background-color:rgb(246,228,211);">
                <p align="center"><input name="agreecheck" type="checkbox" onClick="agreesubmit(this)"><b>A fenti adatok az Ügyfél elmondása szerint a valóságnak megfelelnek.</b></p>
            </td>
        </tr>
        <tr>
            <th colspan="5">
                <p align="center"><input type="submit" name="form_submit" value="Adatfelvitel" disabled>  <a href="<?= $_SERVER['HTTP_REFERER']; ?>">Mégse</a></p>
            </th>
        </tr>
    </table>
</form>
</div>
<? include("footer.php"); ?>