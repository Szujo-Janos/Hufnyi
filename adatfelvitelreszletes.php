<? ob_start();
require("auth.php");
include("inc.php"); 
include("adatbazis.php");
//	$ma = date('Y-m-d');


/////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ
if ($_GET['adatbazis'] == 4) { $ma = $_GET['melyiknap']; } else { $ma = date('Y-m-d'); }
	include("kapcsolat.php");
	$intezmeny_id = $_SESSION['intezmeny_id'];
	$agy = $_POST['agyi'].$_POST['agyii'].$_POST['agyiii'].$_POST['agyiv'];
//egyezés keresése
$queryxxxx = "SELECT * FROM `reszletek` WHERE id = '$_GET[id]' AND frissites_datum='$ma' AND adatbazis='$_GET[adatbazis]' AND intezmeny_id = '$intezmeny_id'";
$resultxxxx = mysql_query($queryxxxx) or die(mysql_error());

if (mysql_num_rows($resultxxxx) )
{
    echo $header . "<div class='centered' id='my-timer'>A tag már szerepel a listán!</div>";
	header("refresh: 2; reszletek-lista.php?adatbazis=".$_GET['adatbazis']."&datum=".$ma."");
}
else
{
		if (($_GET[adatbazis] == 1) OR ($_GET[adatbazis] == 8)) {
		
		$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `ruhapotlas`, `tea`, `etel`, `vitamin`, `gyertya`, `takaro`, `alafekvo`, `telepules`, `egyeb`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$_SESSION[felhasznalonev]', '$_POST[ruhapotlas]', '$_POST[tea]','$_POST[etel]','$_POST[vitamin]','$_POST[gyertya]','$_POST[takaro]','$_POST[alafekvo]','$_POST[telepules]','$_POST[egyeb]','$_GET[adatbazis]','1','$intezmeny_id');";
		
		} elseif ($_GET[adatbazis] == 3) {
		
		$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `tisztalkodas`, `mosas`, `melegites`, `ugyintezes`, `szocialis`, `ruhapotlas`, `postacim`, `csomagmegorzes`, `telepules`, `egyeb`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$_SESSION[felhasznalonev]', '$_POST[tisztalkodas]', '$_POST[mosas]', '$_POST[melegites]', '$_POST[ugyintezes]','$_POST[szocialis]','$_POST[ruhapotlas]', '$_POST[postacim]','$_POST[csomagmegorzes]','$_POST[telepules]','$_POST[egyeb]','$_GET[adatbazis]','1','$intezmeny_id');";
		
		} elseif ($_GET[adatbazis] == 4) {
		
		$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `tisztalkodas`, `mosas`, `melegites`,`ruhapotlas`,`csomagmegorzes`, `agy`, `agyi`, `agyii`, `agyiii`, `agyiv`,`etel`,`gyogyszer`, `egyeb`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$_SESSION[felhasznalonev]', '$_POST[tisztalkodas]', '$_POST[mosas]', '$_POST[melegites]','$_POST[ruhapotlas]','$_POST[csomagmegorzes]','$agy', '$_POST[agyi]', '$_POST[agyii]', '$_POST[agyiii]', '$_POST[agyiv]','$_POST[etel]','$_POST[gyogyszer]','$_POST[egyeb]','$_GET[adatbazis]','1','$intezmeny_id');";
		
		} elseif ($_GET[adatbazis] == 2) {
		
		$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `regisztralas`, `ighosszabbitas`, `igpotlas`,`segely`,`illetekmentesseg`, `tajigenyles`, `szigigenyles`, `lakcimigenyles`, `adokartyaigenyles`, `anyakonyviigenyles`, `erkolcsi`, `kepzesi_papirok`, `nyugdij_intezese`, `info_nyujtas`, `egyeb_ugyfelfogadas`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$_SESSION[felhasznalonev]', '$_POST[regisztralas]', '$_POST[ighosszabbitas]', '$_POST[igpotlas]','$_POST[segely]','$_POST[illetekmentesseg]','$_POST[tajigenyles]',
'$_POST[szigigenyles]','$_POST[lakcimigenyles]', '$_POST[adokartyaigenyles]','$_POST[anyakonyviigenyles]','$_POST[erkolcsi]','$_POST[kepzesi_papirok]','$_POST[nyugdij_intezese]','$_POST[info_nyujtas]','$_POST[egyeb_ugyfelfogadas]','$_GET[adatbazis]','1','$intezmeny_id');";

		} elseif ($_GET[adatbazis] == 9) {
		
		$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `allas_internet`, `allas_telefon`, `allas_online_ugy`,`allas_oneletrajz`,`allas_motivacios`, `allas_tesztiras`, `allas_interju`, `allas_szituacios`, `allas_tapasztalatok`, `allas_terv`, `allas_info_tanacsadas`, `allas_kepzesi_tanacsadas`, `allas_munkatanacsadas`, `allas_palyatanacsadas`,`allas_tanacsadas`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$_SESSION[felhasznalonev]', '$_POST[allas_internet]',
'$_POST[allas_telefon]','$_POST[allas_online_ugy]','$_POST[allas_oneletrajz]','$_POST[allas_motivacios]','$_POST[allas_tesztiras]','$_POST[allas_interju]','$_POST[allas_szituacios]', '$_POST[allas_tapasztalatok]','$_POST[allas_terv]','$_POST[allas_info_tanacsadas]','$_POST[allas_kepzesi_tanacsadas]','$_POST[allas_munkatanacsadas]','$_POST[allas_palyatanacsadas]', '$_POST[allas_tanacsadas]','$_GET[adatbazis]','1','$intezmeny_id');";
		
		} elseif ($_GET[adatbazis] == 10) {
		
		$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `krizis_szallitas_ejjeli`, `krizis_szallitas_atmeneti`, `krizis_szallitas_rendorseg`,`krizis_szallitas_korhaz`,`krizis_szallitas_haza`, `krizis_szallitas_videk`, `krizis_szallitas_helyben`, `krizis_telefon`, `krizis_szallitas_mas_intezmeny`, `krizis_egyeb`, `krizis_szallitas_zsilipszoba`, `krizis_hamis_riasztas`, `elsosegely`, `krizis_honnan`, `krizis_hova`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]',
'igen','$ma', '$_SESSION[felhasznalonev]','$_POST[krizis_szallitas_ejjeli]','$_POST[krizis_szallitas_atmeneti]', '$_POST[krizis_szallitas_rendorseg]', '$_POST[krizis_szallitas_korhaz]', '$_POST[krizis_szallitas_haza]', '$_POST[krizis_szallitas_videk]', '$_POST[krizis_szallitas_helyben]','$_POST[krizis_telefon]', '$_POST[krizis_szallitas_mas_intezmeny]','$_POST[krizis_egyeb]','$_POST[krizis_szallitas_zsilipszoba]', '$_POST[krizis_hamis_riasztas]', '$_POST[elsosegely]','$_POST[krizis_honnan]','$_POST[krizis_hova]','$_GET[adatbazis]','1',
'$intezmeny_id');";
		
		
		} else {
		
// DÁTUM CSERE!!!

	$sql = "INSERT INTO `reszletek` (`id`, `jelen_volt`, `frissites_datum`, `esetkezelo`, `ruhapotlas`, `gyogyszer`, `tea`, `etel`, `vitamin`, `gyertya`, `takaro`, `alafekvo`, `telepules`, `helyszin`, `egyeb`, `krizisintervencio`, `segito_kapcsolat`, `elsosegely`, `informacio`, `esetkezeles`, `adatbazis`, `kesz`, `intezmeny_id`) VALUES ('$_GET[id]', 'igen', '$ma', '$_SESSION[felhasznalonev]', '$_POST[ruhapotlas]', '$_POST[gyogyszer]', '$_POST[tea]','$_POST[etel]','$_POST[vitamin]','$_POST[gyertya]','$_POST[takaro]','$_POST[alafekvo]','$_POST[telepules]','$_POST[hid]','$_POST[egyeb]','$_POST[krizisintervencio]',
'$_POST[segito_kapcsolat]', '$_POST[elsosegely]', '$_POST[informacio]', '$_POST[esetkezeles]', '$_GET[adatbazis]','1', '$intezmeny_id');";
}

//DÁTUM CSERE   $ma
$sqlx = "UPDATE `$csere` SET beallitva = '1' WHERE id = '$_GET[id]' AND frissites_datum = '".$ma."' AND intezmeny_id = '$intezmeny_id'";

if (!mysql_query($sql))
  {
  die('HIBA: ' . mysql_error());
  }
  mysql_query($sqlx);
echo $header . "<div class='centered' id='my-timer'>Köszönöm, <strong>".$_POST[vezeteknev]." ".$_POST[keresztnev]."</strong> feldolgozása <b id='show-time'>3</b> másodpercen belül befejezõdik</div>";
header("refresh: 1; reszletek-lista.php?adatbazis=".$_GET[adatbazis]."&datum=".$ma."&melyiknap=".$ma."");
//else header("refresh: 2; reszletek-lista.php?adatbazis=$_GET[adatbazis]&datum=".$ma."");
//header("refresh: 2; reszletek-lista.php?adatbazis=".$_GET['adatbazis']."&datum=".$ma."");
}
mysql_close();

ob_end_flush(); ?>