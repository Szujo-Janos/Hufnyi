<? ob_start();
include("inc.php"); ?><? require("auth.php"); ?>
<? 
if (($_GET[adatbazis]) == 1) {
    $csere = "teajarat";
	$szolg = "Teajárat";
} elseif (($_GET[adatbazis]) == 2) {
    $csere = "ugyfelfogadas";
	$szolg = "Ügyfélfogadás";
} elseif (($_GET[adatbazis]) == 3) {
    $csere = "nappali_melegedo";
	$szolg = "Nappali melegedõ";
} elseif (($_GET[adatbazis]) == 4) {
    $csere = "idoszakos";
	$szolg = "Idõszakos";
} elseif (($_GET[adatbazis]) == 5) {
    $csere = "gondozo_1";
	$szolg = "Utcai szolgálat 1";
} elseif (($_GET[adatbazis]) == 6) {
    $csere = "gondozo_2";
	$szolg = "Utcai szolgálat 2";
} elseif (($_GET[adatbazis]) == 7) {
    $csere = "gondozo_3";
	$szolg = "Utcai szolgálat 3";
} elseif (($_GET[adatbazis]) == 8) {
    $csere = "teajarat_2";
	$szolg = "Teajárat 2";
}
	$ma = date('Y-m-d');
	include("kapcsolat.php");
	
//egyezés keresése
$queryxxxx = "SELECT * FROM `hka` WHERE frissites_datum='$ma' AND adatbazis='$_POST[adatbazis]' AND hid ='$_POST[hid]' ";
$resultxxxx = mysql_query($queryxxxx) or die(mysql_error());

if (mysql_num_rows($resultxxxx) )
{
    echo $header . "<div class='centered' id='my-timer'>A mai nap már szerepel a listán!</div>";
	header("refresh: 2; index.php?adatbazis=".$_POST['adatbazis']."");
}
else
{	
	if ($_POST['tipus'] == 0) {
		$sql = "INSERT INTO `hka` (`hid`, `cit_id`, `frissites_datum`, `esetkezelo`, `adatbazis`, `tipus`, `adminisztracio`, `adomanyok_kezelese`, `telefonos_kapcsolattartas_ugyfel`, `telefonos_kapcsolattartas_onk`, `telefonos_kapcsolattartas_civil`, `iratpotlas`, `bejelentes`, `informacio`, `szolgaltatasokhoz`, `munkahoz`, `lakhatashoz`, `jogi_informacio`, `utcai_munka_elokeszites`, `onkentesek`, `leltarozas`, `fertotlenites`, `munkamegbeszeles`, `elsosegely`, `csomagmegorzes`, `posta`, `csoportfoglalkozas`,
`segito_beszelgetes`, `kesz`) VALUES ('$_POST[hid]', '$_POST[cit_id]', '$_POST[frissites_datum]', '$_POST[esetkezelo]', '$_POST[adatbazis]', '$_POST[tipus]', '$_POST[adminisztracio]', '$_POST[adomanyok_kezelese]', '$_POST[telefonos_kapcsolattartas_ugyfel]', '$_POST[telefonos_kapcsolattartas_onk]', '$_POST[telefonos_kapcsolattartas_civil]', '$_POST[iratpotlas]', '$_POST[bejelentes]', '$_POST[informacio]', '$_POST[szolgaltatasokhoz]', '$_POST[munkahoz]', '$_POST[lakhatashoz]', '$_POST[jogi_informacio]', '$_POST[utcai_munka_elokeszites]',
'$_POST[onkentesek]',
'$_POST[leltarozas]',
'$_POST[fertotlenites]', '$_POST[munkamegbeszeles]', '$_POST[elsosegely]', '$_POST[csomagmegorzes]', '$_POST[posta]', '$_POST[csoportfoglalkozas]', '$_POST[segito_beszelgetes]', '1');";

	} else {

$sql = "INSERT INTO `hka` (`hid`, `cit_id`, `frissites_datum`, `esetkezelo`, `adatbazis`, `tipus`, `informacio`, `szocterkep`, `terepfelmeres`, `bejaras`, `teajarat`, `krizisintervencio`, `terv_szallitas`, `nterv_szallitas`, `vitamin`, `gyogyszer`, `takaro`, `alafekvo`, `ruhapotlas`, `esetkezeles`, `segito_kapcsolat`, `elsosegely`, `kesz`) VALUES ( '$_POST[hid]', '$_POST[cit_id]', '$_POST[frissites_datum]', '$_POST[esetkezelo]', '$_POST[adatbazis]', '$_POST[tipus]', '$_POST[informacio]', '$_POST[szocterkep]',
'$_POST[terepfelmeres]', '$_POST[bejaras]', '$_POST[teajarat]', '$_POST[krizisintervencio]', '$_POST[terv_szallitas]', '$_POST[nterv_szallitas]', '$_POST[vitamin]', '$_POST[gyogyszer]', '$_POST[takaro]', '$_POST[alafekvo]', '$_POST[ruhapotlas]', '$_POST[esetkezeles]', '$_POST[segito_kapcsolat]', '$_POST[elsosegely]', '1');";
	}		

}
//$sqlx = "UPDATE `$csere` SET beallitva = '1' WHERE id = '$_GET[id]' AND frissites_datum = '$ma'";

if (!mysql_query($sql))
  {
  
  }
 // mysql_query($sqlx);
echo $header . "<div class='centered' id='my-timer'>Köszönöm.</div>";
header("refresh: 1; hka-utca-lista.php?adatbazis=".$_POST['adatbazis']."&datum=".$_POST['frissites_datum']."");

mysql_close();
?>
<? ob_end_flush(); ?>