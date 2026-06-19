<? ob_start();
require("auth.php");
include("inc.php");
include("kapcsolat.php");


	/* tömbösítéskor
	$array_betegsegek = $_POST['betegsegek'];
	$go_betegsegek = implode(",", $array_betegsegek);
	$array_jovedelem = $_POST['jovedelem_forrasa'];
	$go_jovedelem = implode(",", $array_jovedelem);
	*/
	
echo $header;

if (($_POST['szolgalat']!=3) AND ($_POST['terseg']>0))	{ print "<div class='centered' id='my-timer'>A szolgálat/térség nincs jól kitöltve!</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>';
exit;
}

$intezmeny_id = $_SESSION['intezmeny_id'];
$str = $_POST['tajszam'];
if ( !eregi( "^[0-9]+$", $str )) { print "<div class='centered' id='my-timer'>A TAJ szám csak szám lehet!</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>';
exit;
}

$queryxxxx = "SELECT * FROM `hufnyi` WHERE tajszam = ".$_POST[tajszam]."";
$resultxxxx = mysql_query($queryxxxx) or die(mysql_error());

if (mysql_num_rows($resultxxxx) )
{
    echo $header . "<div class='centered' id='my-timer'>Ez a TAJ szám már használatban van valakinél.</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>'; 
//	header("refresh: 2; ".$_SERVER['HTTP_REFERER']."");
}
else
{
	
	$sql="INSERT INTO hufnyi (`id`, `neme`, `vezeteknev`, `keresztnev`, `szul_vezeteknev`, `szul_keresztnev`, `anyja_vezeteknev`, `anyja_keresztnev`, `szul_hely`, `szul_ido`, `regisztracio_ideje`, `frissites_datum`, `tajszam`, `szigszam`, `lakcimkartyaszam`, `tartozkodasi_helye`, `orvosa`, `keringesi`, `daganatos`, `cukorbetegseg`, `erzekelesi`, `motoros`, `reumatikus`, `vernyomas`, `immunrendszeri`, `funkcionalis`, `pszichiatriai`, `van_jovedelme`, `guberalasbol`, `alkalmi`, `fekete`, `illegalis`, `bejelentett`,
`valamilyen`,`nyugdijbol`,`rokkant`,`egyeb_beteg`,`miota_hajlektalan`, `atlagos_jovedelme`, `egyeb_szoveg`, `iskolai_vegzettseg`,`esetkezelo`,`szolgalat`,`terseg`,`hajlektalan_ig`,`intezmeny_id`) VALUES ('' , '$_POST[neme] ' , '$_POST[vezeteknev] ' , '$_POST[keresztnev]' , '$_POST[szul_vezeteknev]' , '$_POST[szul_keresztnev]' , '$_POST[anyja_vezeteknev]', '$_POST[anyja_keresztnev]', '$_POST[szul_hely]' , '$_POST[szul_ido]', '$_POST[regisztracio_ideje]' , CURRENT_TIMESTAMP , '$_POST[tajszam]' , '$_POST[szigszam]'
, '$_POST[lakcimkartyaszam]'
, '$_POST[tartozkodasi_helye]', '$_POST[orvosa]', '$_POST[keringesi]' , '$_POST[daganatos]', '$_POST[cukorbetegseg]', '$_POST[erzekelesi]','$_POST[motoros]','$_POST[reumatikus] ' , '$_POST[vernyomas] ' , '$_POST[immunrendszeri] ' , '$_POST[funkcionalis] ' , '$_POST[pszichiatriai] ' , '$_POST[van_jovedelme] ' , '$_POST[guberalasbol] ' , '$_POST[alkalmi] ' , '$_POST[fekete] ' , '$_POST[illegalis] ' , '$_POST[bejelentett] ' , '$_POST[valamilyen] ' , '$_POST[nyugdijbol] ' ,  '$_POST[rokkant] ' ,  '$_POST[egyeb_beteg]
' ,'$_POST[miota_hajlektalan]', '$_POST[atlagos_jovedelme]','$_POST[egyeb_szoveg]','$_POST[iskolai_vegzettseg]','$_POST[esetfelelos]','$_POST[szolgalat]','$_POST[terseg]','$_POST[hajlektalan_ig]', '$intezmeny_id')";


if (!mysql_query($sql))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, <strong>".$_POST[vezeteknev]." ".$_POST[keresztnev]."</strong> feldolgozása <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 3; index.php");
/// kikapcsolásnál
 }
mysql_close();

ob_end_flush(); ?>