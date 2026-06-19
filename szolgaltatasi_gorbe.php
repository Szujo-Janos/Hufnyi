<?

require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_line.php');
//require("auth.php");
//require("inc.php");
include("kapcsolat.php");
//echo $header;
//echo $bar;

if (ISSET($_GET['tipus'])) $b = "tipus = '".$_GET['tipus']."' AND ";
else
$b = "";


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
///
$datay1 = array($esetkezeles,$segito_kapcsolat,$ruhapotlas,$alafekvo,$takaro,$gyogyszer,$vitamin,$nterv_szallitas,$terv_szallitas,$krizisintervencio,$teajarat,$segito_beszelgetes,$csoportfoglalkozas,$posta,$csomagmegorzes,$elsosegely,$onkentesek,$jogi_informacio,$lakhatashoz,$munkahoz,$szolgaltatasokhoz,$informacio,$bejelentes,$iratpotlas,$telefonos_kapcsolattartas_civil,$telefonos_kapcsolattartas_onk,$telefonos_kapcsolattartas_ugyfel,$adomanyok_kezelese,$adminisztracio);

$datay2 = array($ketto_esetkezeles,$ketto_segito_kapcsolat,$ketto_ruhapotlas,$ketto_alafekvo,$ketto_takaro,$ketto_gyogyszer,$ketto_vitamin,$ketto_nterv_szallitas,$ketto_terv_szallitas,$ketto_krizisintervencio,$ketto_teajarat,$ketto_segito_beszelgetes,$ketto_csoportfoglalkozas,$ketto_posta,$ketto_csomagmegorzes,$ketto_elsosegely,$ketto_onkentesek,$ketto_jogi_informacio,$ketto_lakhatashoz,$ketto_munkahoz,$ketto_szolgaltatasokhoz,$ketto_informacio,$ketto_bejelentes,$ketto_iratpotlas,$ketto_telefonos_kapcsolattartas_civil,$ketto_telefonos_kapcsolattartas_onk,$ketto_telefonos_kapcsolattartas_ugyfel,$ketto_adomanyok_kezelese,$ketto_adminisztracio);

$datay3 = array($harom_esetkezeles,$harom_segito_kapcsolat,$harom_ruhapotlas,$harom_alafekvo,$harom_takaro,$harom_gyogyszer,$harom_vitamin,$harom_nterv_szallitas,$harom_terv_szallitas,$harom_krizisintervencio,$harom_teajarat,$harom_segito_beszelgetes,$harom_csoportfoglalkozas,$harom_posta,$harom_csomagmegorzes,$harom_elsosegely,$harom_onkentesek,$harom_jogi_informacio,$harom_lakhatashoz,$harom_munkahoz,$harom_szolgaltatasokhoz,$harom_informacio,$harom_bejelentes,$harom_iratpotlas,$harom_telefonos_kapcsolattartas_civil,$harom_telefonos_kapcsolattartas_onk,$harom_telefonos_kapcsolattartas_ugyfel,$harom_adomanyok_kezelese,$harom_adminisztracio);
/*
$datay2 = array(1456);
$datay3 = array(500);
$datay4 = array(2342);
$datay5 = array(633);
$datay6 = array(1543);
*/
// Setup the graph
$graph = new Graph(800,600,'auto');
$graph->SetScale("textlin");

$theme_class= new UniversalTheme;
$graph->SetTheme($theme_class);

//$graph->img->SetAntiAliasing(false);
$graph->title->Set('Szolgáltatási görbe ('.$_GET["mikortol"].' - '.$_GET["meddig"].')');
$graph->SetBox(false);

$graph->yaxis->HideZeroLabel();
$graph->yaxis->HideLine(false);
$graph->yaxis->HideTicks(false,false);

$graph->xaxis->SetTickLabels(array());
$graph->xaxis->HideZeroLabel();
$graph->ygrid->SetFill(false);

$graph->SetBackgroundImage("kepek/hufnyi_logo_trans.png",BGIMG_FILLFRAME);

//$graph->xgrid->SetColor('#E3E3E3');

// Create the first line
$p1 = new LinePlot($datay1);
$graph->Add($p1);
$p1->value->HideZero();
$p1->value->SetFormat('%d');
$p1->value->Show();
$p1->SetColor("#3700FF");
//$p1->SetStyle('dotted');
$p1->SetLegend('Utcai Szolgálat 1');
$p1->mark->SetType(MARK_FILLEDCIRCLE,'',1.0);


// Create the second line
$p2 = new LinePlot($datay2);
$graph->Add($p2);
$p2->value->HideZero();
$p2->value->SetFormat('%d');
$p2->value->Show();
$p2->SetColor("#FF0000");
//$p2->SetStyle('solid');
$p2->SetLegend('Utcai Szolgálat 2');
$p2->mark->SetType(MARK_UTRIANGLE,'',1.0);

// Create the third line
$p3 = new LinePlot($datay3);
$graph->Add($p3);
$p3->value->HideZero();
$p3->value->SetFormat('%d');
$p3->value->Show();
$p3->SetColor("#118203");
//$p3->SetStyle('dotted');
$p3->SetLegend('Utcai Szolgálat 3');
/*
// Create the fourth line
$p4 = new LinePlot($datay4);
$graph->Add($p4);
$p4->value->HideZero();
$p4->value->SetFormat('%d');
$p4->value->Show();
$p4->SetColor("#00FF15");
$p4->SetLegend('Teajárat');

// Create the fifth line
$p5 = new LinePlot($datay5);
$graph->Add($p5);
$p5->value->HideZero();
$p5->value->SetFormat('%d');
$p5->value->Show();
$p5->SetColor("#FF9100");
$p5->SetLegend('Utcai gondozás');

// Create the sixth line
$p6 = new LinePlot($datay6);
$graph->Add($p6);
$p6->value->HideZero();
$p6->value->SetFormat('%d');
$p6->value->Show();
$p6->SetColor("#EA00FF");
$p6->SetLegend('Munkaügyi tanácsadás');

// EREDETI VÉGE
*/
$graph->img->SetImgFormat('jpeg');
$graph->img->SetQuality(100);
$graph->legend->SetFrameWeight(1);

// Output line
$graph->Stroke();
?>