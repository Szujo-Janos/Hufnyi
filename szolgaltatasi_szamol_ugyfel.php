<?

require("auth.php");
require("inc.php");
include("kapcsolat.php");

if (ISSET($_GET['tipus'])) $b = "tipus = '".$_GET['tipus']."' AND ";
else
$b = "id='".$_GET['id']."' AND";


//$eredmeny = $db->sql_query("SELECT SUM(mosas) as szumma FROM `".$_GET['tabla']."` WHERE ".$b."adatbazis = $_GET[adatbazis] AND frissites_datum BETWEEN $_GET[mikortol]' AND $_GET[meddig] ");
///// Utca 1
$cyell = mysql_query("SELECT SUM(adminisztracio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$adminisztracio = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(adomanyok_kezelese) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$adomanyok_kezelese = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_ugyfel) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$telefonos_kapcsolattartas_ugyfel = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_onk) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$telefonos_kapcsolattartas_onk = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_civil) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$telefonos_kapcsolattartas_civil = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(iratpotlas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$iratpotlas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(bejelentes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$bejelentes = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(informacio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$informacio = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(szolgaltatasokhoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$szolgaltatasokhoz = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(munkahoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$munkahoz = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(lakhatashoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$lakhatashoz = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(jogi_informacio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$jogi_informacio = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(onkentesek) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$onkentesek = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(elsosegely) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$elsosegely = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(csomagmegorzes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$csomagmegorzes = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(posta) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$posta = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(csoportfoglalkozas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$csoportfoglalkozas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(segito_beszelgetes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$segito_beszelgetes = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(teajarat) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$teajarat = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(krizisintervencio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$krizisintervencio = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(terv_szallitas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$terv_szallitas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(nterv_szallitas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$nterv_szallitas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(vitamin) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$vitamin = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(gyogyszer) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$gyogyszer = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(takaro) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$takaro = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(alafekvo) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$alafekvo = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(ruhapotlas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$ruhapotlas = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(esetkezeles) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$cardyell=mysql_fetch_assoc($cyell); 
$esetkezeles = $cardyell['yellsum'];

$cyell = mysql_query("SELECT SUM(segito_kapcsolat) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '5' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
$cardyell=mysql_fetch_assoc($cyell); 
$segito_kapcsolat = $cardyell['yellsum'];
///
///// Utca 2
$ketto_cyell = mysql_query("SELECT SUM(adminisztracio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_adminisztracio = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(adomanyok_kezelese) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_adomanyok_kezelese = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_ugyfel) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_telefonos_kapcsolattartas_ugyfel = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_onk) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_telefonos_kapcsolattartas_onk = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_civil) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_telefonos_kapcsolattartas_civil = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(iratpotlas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_iratpotlas = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(bejelentes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_bejelentes = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(informacio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_informacio = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(szolgaltatasokhoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_szolgaltatasokhoz = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(munkahoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_munkahoz = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(lakhatashoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_lakhatashoz = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(jogi_informacio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_jogi_informacio = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(onkentesek) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_onkentesek = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(elsosegely) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_elsosegely = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(csomagmegorzes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_csomagmegorzes = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(posta) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_posta = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(csoportfoglalkozas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_csoportfoglalkozas = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(segito_beszelgetes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_segito_beszelgetes = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(teajarat) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_teajarat = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(krizisintervencio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_krizisintervencio = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(terv_szallitas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_terv_szallitas = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(nterv_szallitas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_nterv_szallitas = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(vitamin) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_vitamin = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(gyogyszer) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_gyogyszer = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(takaro) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_takaro = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(alafekvo) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_alafekvo = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(ruhapotlas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_ruhapotlas = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(esetkezeles) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_esetkezeles = $ketto_cardyell['yellsum'];

$ketto_cyell = mysql_query("SELECT SUM(segito_kapcsolat) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '6' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
$ketto_cardyell=mysql_fetch_assoc($ketto_cyell); 
$ketto_segito_kapcsolat = $ketto_cardyell['yellsum'];
///
///// Utca 3
$harom_cyell = mysql_query("SELECT SUM(adminisztracio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_adminisztracio = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(adomanyok_kezelese) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_adomanyok_kezelese = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_ugyfel) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_telefonos_kapcsolattartas_ugyfel = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_onk) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_telefonos_kapcsolattartas_onk = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(telefonos_kapcsolattartas_civil) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_telefonos_kapcsolattartas_civil = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(iratpotlas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_iratpotlas = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(bejelentes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_bejelentes = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(informacio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_informacio = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(szolgaltatasokhoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_szolgaltatasokhoz = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(munkahoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_munkahoz = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(lakhatashoz) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_lakhatashoz = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(jogi_informacio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_jogi_informacio = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(onkentesek) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_onkentesek = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(elsosegely) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_elsosegely = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(csomagmegorzes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_csomagmegorzes = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(posta) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_posta = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(csoportfoglalkozas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_csoportfoglalkozas = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(segito_beszelgetes) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_segito_beszelgetes = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(teajarat) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_teajarat = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(krizisintervencio) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_krizisintervencio = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(terv_szallitas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_terv_szallitas = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(nterv_szallitas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_nterv_szallitas = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(vitamin) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_vitamin = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(gyogyszer) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_gyogyszer = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(takaro) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_takaro = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(alafekvo) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_alafekvo = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(ruhapotlas) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_ruhapotlas = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(esetkezeles) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'"); 
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_esetkezeles = $harom_cardyell['yellsum'];

$harom_cyell = mysql_query("SELECT SUM(segito_kapcsolat) AS yellsum FROM teruleti_munka WHERE ".$b."adatbazis = '7' AND frissites_datum BETWEEN '".$_GET['mikortol']."' AND '".$_GET['meddig']."'");
$harom_cardyell=mysql_fetch_assoc($harom_cyell); 
$harom_segito_kapcsolat = $harom_cardyell['yellsum'];
///

?>