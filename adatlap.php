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
	if ($hufnyi['keringesi'] === 'Nem') { $k_nem = "Selected"; }else{ $k_igen = "Selected"; }
	if ($hufnyi['daganatos'] === 'Nem') { $d_nem = "Selected"; }else{ $d_igen = "Selected"; }
	if ($hufnyi['cukorbetegseg'] === 'Nem') { $c_nem = "Selected"; }else{ $c_igen = "Selected"; }
	if ($hufnyi['erzekelesi'] === 'Nem') { $e_nem = "Selected"; }else{ $e_igen = "Selected"; }
	if ($hufnyi['motoros'] === 'Nem') { $m_nem = "Selected"; }else{ $m_igen = "Selected"; }
	if ($hufnyi['reumatikus'] === 'Nem') { $r_nem = "Selected"; }else{ $r_igen = "Selected"; }
	if ($hufnyi['vernyomas'] === 'Nem') { $v_nem = "Selected"; }else{ $v_igen = "Selected"; }
	if ($hufnyi['immunrendszeri'] === 'Nem') { $i_nem = "Selected"; }else{ $i_igen = "Selected"; }
	if ($hufnyi['funkcionalis'] === 'Nem') { $f_nem = "Selected"; }else{ $f_igen = "Selected"; }
	if ($hufnyi['pszichiatriai'] === 'Nem') { $p_nem = "Selected"; }else{ $p_igen = "Selected"; }
	if ($hufnyi['van_jovedelme'] === 'Nem') { $v_nem = "Selected"; }else{ $v_igen = "Selected"; }
	if ($hufnyi['guberalasbol'] === 'Nem') { $gu_nem = "Selected"; }else{ $gu_igen = "Selected"; }
	if ($hufnyi['alkalmi'] === 'Nem') { $al_nem = "Selected"; }else{ $al_igen = "Selected"; }
	if ($hufnyi['fekete'] === 'Nem') { $fe_nem = "Selected"; }else{ $fe_igen = "Selected"; }
	if ($hufnyi['illegalis'] === 'Nem') { $il_nem = "Selected"; }else{ $il_igen = "Selected"; }
	if ($hufnyi['bejelentett'] === 'Nem') { $be_nem = "Selected"; }else{ $be_igen = "Selected"; }
	if ($hufnyi['valamilyen'] === 'Nem') { $va_nem = "Selected"; }else{ $va_igen = "Selected"; }
	if ($hufnyi['nyugdijbol'] === 'Nem') { $ny_nem = "Selected"; }else{ $ny_igen = "Selected"; }
	if ($hufnyi['rokkant'] === 'Nem') { $ro_nem = "Selected"; }else{ $ro_igen = "Selected"; }
	if ($hufnyi['egyeb'] === 'Nem') { $eg_nem = "Selected"; }else{ $eg_igen = "Selected"; }
	
// iskolai végzettség

if ($hufnyi['iskolai_vegzettseg'] === '1') { $vegzettseg_1 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '2') { $vegzettseg_2 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '3') { $vegzettseg_3 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '4') { $vegzettseg_4 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '5') { $vegzettseg_5 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '6') { $vegzettseg_6 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '7') { $vegzettseg_7 = "Selected"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '8') { $vegzettseg_8 = "Selected"; }
echo $header;
?>
<table border="0" width="100%">
    <tr>
        <td colspan="5" width="10%">
            <p align="center"><b>SZEMÉLYES ADATOK</b></p>
        </td>
        <td colspan="5" width="10%">
            <p align="center"><b>ÜGYFÉL TÖRZSADATLAP</b></p>
        </td>
    </tr>
    <tr>
        <td width="10%">Ügyfél neve:</td>
        <td colspan="2" width="10%"><?= $hufnyi['vezeteknev']." ".$hufnyi['keresztnev']; ?></td>
        <td width="10%">Regisztráció dátum:</td>
        <td width="10%"><?= $hufnyi['regisztracio_ideje']; ?></td>
        <td width="10%">Mióta hajléktalan:</td>
        <td width="10%"><?= $hufnyi['miota_hajlektalan']; ?></td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
    </tr>
    <tr>
        <td width="10%">Születési neve:</td>
        <td colspan="2" width="10%"><?= $hufnyi['szul_vezeteknev']." ".$hufnyi['szul_keresztnev']; ?></td>
        <td width="10%">TAJ száma:</td>
        <td width="10%"><?= $hufnyi['tajszam']; ?></td>
        <td width="10%">Legmagasabb iskolai végzettsége:
        </td>
        <td width="10%">
            <?if ($hufnyi['iskolai_vegzettseg'] === '1') { $vegzettseg = "Kevesebb, mint 8 általános"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '2') { $vegzettseg = "8. általános"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '3') { $vegzettseg = "Szakiskola"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '4') { $vegzettseg = "Szakközépiskola"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '5') { $vegzettseg = "Gimnáziumd"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '6') { $vegzettseg = "Fõiskola"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '7') { $vegzettseg = "Egyetem"; }
elseif ($hufnyi['iskolai_vegzettseg'] === '8') { $vegzettseg = "Egyéb"; }

print $vegzettseg?>
        </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
    </tr>
    <tr>
        <td width="10%">Születési idõ:</td>
        <td colspan="2" width="10%"><?= $hufnyi['szul_ido']; ?></td>
        <td width="10%">SzIg száma:</td>
        <td width="10%"><?= $hufnyi['szigszam']; ?></td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
    </tr>
    <tr>
        <td width="10%">Anyja neve:</td>
        <td colspan="2" width="10%"><?= $hufnyi['anyja_vezeteknev']." ".$hufnyi['anyja_keresztnev']?></td>
        <td width="10%">Lakcímk. szám:</td>
        <td width="10%"><?= $hufnyi['lakcimkartyaszam']; ?></td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
        <td width="10%"> </td>
    </tr>
    <tr>
        <td colspan="10" width="10%">
            <p align="center"><b>DIAGNOSZTIZÁLT BETEGSÉGEK</b></p>
        </td>
    </tr>
    <tr>
        <td width="10%">Keringési probléma?</td>
        <td width="10%"><?= $hufnyi['keringesi']; ?></td>
        <td width="10%">
            <p>Daganatos betegség?</p>
        </td>
        <td width="10%"><?= $hufnyi['daganatos']; ?></td>
        <td width="10%">Cukorbetegség?</td>
        <td width="10%"><?= $hufnyi['cukorbetegseg']; ?></td>
        <td width="10%">Érzékelési gondok?</td>
        <td width="10%"><?= $hufnyi['erzekelesi']; ?></td>
        <td width="10%">Motoros rendellenesség?</td>
        <td width="10%"><?= $hufnyi['motoros']; ?></td>
    </tr>
    <tr>
        <td width="10%">
            <p>Reumatikus panasz?</p>
        </td>
        <td width="10%"><?= $hufnyi['reumatikus']; ?></td>
        <td width="10%">Vérnyomás probléma?</td>
        <td width="10%"><?= $hufnyi['vernyomas']; ?></td>
        <td width="10%">Immunrendszeri megbetegedés?</td>
        <td width="10%"><?= $hufnyi['immunrendszeri']; ?></td>
        <td width="10%">Funkcionális zavar?</td>
        <td width="10%"><?= $hufnyi['funkcionalis']; ?></td>
        <td width="10%">Pszichiátriai kezelés?</td>
        <td width="10%"><?= $hufnyi['pszichiatriai']; ?></td>
    </tr>
    <tr>
        <td colspan="10" width="10%">
            <p align="center">Az adatlap a HÜFNYI™ <?= $verzio; ?> Rendszerrel készült.</p>
        </td>
    </tr>
    <tr>
        <td colspan="10" width="10%">
            <p align="center">Az adatlap a <?= date('Y.m.d.'); ?> napon bejegyzett aktuális adatokat tartalmazza.</p>
        </td>
    </tr>
</table>
<p> </p>
</body>

</html>