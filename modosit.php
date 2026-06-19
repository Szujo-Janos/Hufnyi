<? ob_start();
include("inc.php"); ?><? require("auth.php"); ?>
<? 


	include("kapcsolat.php");
	/* tömbösítéskor
	$array_betegsegek = $_POST['betegsegek'];
	$go_betegsegek = implode(",", $array_betegsegek);
	$array_jovedelem = $_POST['jovedelem_forrasa'];
	$go_jovedelem = implode(",", $array_jovedelem);
	*/
	
echo $header;
// ellenõr

if (($_POST['szolgalat']!=3) AND ($_POST['terseg']>0))	{ print "<div class='centered' id='my-timer'><i class='icon-attention'></i> A szolgálat/térség nincs jól kitöltve!</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>';
exit;
}

$str = $_POST['tajszam'];
if ( !eregi( "^[0-9]+$", $str )) { print "<div class='centered' id='my-timer'><i class='icon-attention'></i> A TAJ szám csak szám lehet!</p>";
echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>';
//header("refresh: 2; ".$_SERVER['HTTP_REFERER']."");
exit;
}


if (($_POST['elhunyt']!="Nem") AND ($_POST['elhunyt_mikor'] < 2000))	{ print "<div class='centered' id='my-timer'><i class='icon-attention'></i> Mikor hunyt el?? Add meg az évet is.</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>';
exit;
}

if (($_POST['terseg'] > 0) AND ($_POST['szolgalat'] != 3))	{ print "<div class='centered' id='my-timer'><i class='icon-attention'></i> A szolgálat és/vagy térség nem stimmel.</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>';
exit;
}

$queryxxxx = "SELECT * FROM `hufnyi` WHERE tajszam = ".$str."";
$resultxxxx = mysql_query($queryxxxx) or die(mysql_error());
/*
if (mysql_num_rows($resultxxxx) )
{
    echo $header . "<div class='centered' id='my-timer'>Ez a TAJ szám már használatban van valakinél.</p>";
	echo '<a href="javascript:javascript:history.go(-1)">Vissza</a></div>'; 
//	header("refresh: 2; ".$_SERVER['HTTP_REFERER']."");
}
else
{
*/
	
	$sql_modosit="UPDATE hufnyi SET neme='$_POST[neme]',vezeteknev='$_POST[vezeteknev]',keresztnev='$_POST[keresztnev]',szul_vezeteknev='$_POST[szul_vezeteknev]',szul_keresztnev='$_POST[szul_keresztnev]',anyja_vezeteknev='$_POST[anyja_vezeteknev]',anyja_keresztnev='$_POST[anyja_keresztnev]',szul_hely='$_POST[szul_hely]',szul_ido='$_POST[szul_ido]',regisztracio_ideje='$_POST[regisztracio_ideje]',frissites_datum=CURRENT_TIMESTAMP,tajszam='$_POST[tajszam]',szigszam='$_POST[szigszam]',lakcimkartyaszam='$_POST[lakcimkartyaszam]',tartozkodasi_helye='$_POST[tartozkodasi_helye]',orvosa='$_POST[orvosa]',keringesi='$_POST[keringesi]',daganatos='$_POST[daganatos]',cukorbetegseg='$_POST[cukorbetegseg]',erzekelesi='$_POST[erzekelesi]',motoros='$_POST[motoros]',reumatikus='$_POST[reumatikus]',vernyomas='$_POST[vernyomas]',immunrendszeri='$_POST[immunrendszeri]',funkcionalis='$_POST[funkcionalis]',pszichiatriai='$_POST[pszichiatriai]',van_jovedelme='$_POST[van_jovedelme]',guberalasbol='$_POST[guberalasbol]',alkalmi='$_POST[alkalmi]',fekete='$_POST[fekete]',illegalis='$_POST[illegalis]',bejelentett='$_POST[bejelentett]',valamilyen='$_POST[valamilyen]',nyugdijbol='$_POST[nyugdijbol]',rokkant='$_POST[rokkant]',egyeb_beteg='$_POST[egyeb_beteg]',miota_hajlektalan='$_POST[miota_hajlektalan]',atlagos_jovedelme='$_POST[atlagos_jovedelme]',egyeb_szoveg='$_POST[egyeb_szoveg]',iskolai_vegzettseg='$_POST[iskolai_vegzettseg]',
hajlektalan_ig='$_POST[hajlektalan_ig]',elhunyt='$_POST[elhunyt]',elhunyt_mikor='$_POST[elhunyt_mikor]',
esetkezelo_mod = '$_POST[esetkezelo_mod]', szolgalat = '$_POST[szolgalat]', terseg = '$_POST[terseg]' WHERE id='$_POST[id]'";

if (!mysql_query($sql_modosit))
  {
  die('HIBA: ' . mysql_error());
  }
echo $header . "<div class='centered' id='my-timer'>Köszönöm, <strong>".$_POST[vezeteknev]." ".$_POST[keresztnev]."</strong> módosítása <b id='show-time'>4</b> másodpercen belül befejezõdik</div>";
header("refresh: 2; szerkeszt.php?id=".$_POST['id']."&adatbazis=".$_POST['adatbazis']."");
// }
mysql_close();
?>
<? ob_end_flush(); ?>