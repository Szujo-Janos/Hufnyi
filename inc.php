<? ob_start();


//set_time_limit(100);
//ignore_user_abort(1);

// böngésző ellenőrzés
if (strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome') == FALSE) { 
echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html><head>
<title>HÜFNYI&trade;&#8480 - Online Hajléktalan Ügyfélnyilvántartó Vállalatirányítási Rendszer</title>
<meta name="viewport" content="initial-scale=1.0">
<meta http-equiv="content-type" content="text/html; charset=ISO-8859-2">
<meta name="author" content="Szujó János | example@example.com | (c) 2011">
<meta name="description" content="HÜFNYI - Online Hajléktalan Ügyfélnyilvántartó Vállalatirányítási Rendszer">
<meta name="keywords" content="hajléktalan,ügyfél,nyilvántartó,szoftver,rendszer,intézmény">
<meta name="google-site-verification" content="xnMcyvanW7MJPpAKpjHO5uxGRNCdRdBmwlzl0UXjSIg" />
<link rel="shortcut icon" href="favicon.ico">
</head><body>
<br><br><br><br><h2 align="center">A H&Uuml;FNYI&trade; rendszer használatához <a href="https://www.google.com/chrome/eula.html?hl=hu&brand=CHMB&utm_campaign=hu&utm_source=hu-ha-emea-hu-sk&utm_medium=ha&installdataindex=homepagepromo">Google Chrome böngésző</a> szükséges.</h2><p align="center"><img src="kepek\bongeszo.jpg" height="100%" border="0" align="absmiddle"></p>
</body></html>';
exit; }

/// SSL ellenőr
if (empty($_SERVER['HTTPS'])) {
    print "<meta name='viewport' content='initial-scale=1.0'><font color='red'><b><span style='background-color:yellow;'>HTTP protokoll nem biztonságos. Állítsd át HTTPS-re a címben, </span></b></font><br><a href='https://hufnyi.hu/index.php'> vagy kattints ide a főoldalra való visszatéréshez.</a>";
    exit;
}
///
$_SESSION['adatbazis'] = $_GET[adatbazis]; // cucc
$esetkezelo = $_SESSION['felhasznalonev'];
$intezmeny_id = $_SESSION['intezmeny_id'];
include ("kapcsolat.php");
include ("funkcio.php");

////  ha hibát generál
$intezmeny = mysql_fetch_array(mysql_query("SELECT * FROM szervezet INNER JOIN wsh_co_city ON wsh_co_city.cit_id = szervezet.szervezet_cit_id  WHERE szervezet.intezmeny_id = '".$intezmeny_id."'"));

$intezmenyvezeto = "<div class='kimutatas_footer' align='right'><b>".$intezmeny['intezmeny_felelos_szemely']."</b><i><br>intézményvezető</i><br><br><b>".$intezmeny['intezmeny_neve']."</b><br>".$intezmeny['cit_name'].", ".$intezmeny['intezmeny_cim']."</div>";
//// 
if (!empty($intezmeny['intezmeny_neve'])) { $int_szerv = "<br />".$intezmeny['intezmeny_neve']; } else { $int_szerv = ""; }
if (ISSET($_SESSION['felhasznalonev'])) { $jogosult = "<br />A rendszer használatára jogosult: <strong>".$intezmeny['szervezet_neve'].$int_szerv."</strong>"; } else { $jogosult =""; }
/////////
/////// Karbantartás  ( minden 9-es szint alatti felhasználó blokkolása! )
$uc = '0';
///////
///////
$baseurl = "https://hufnyi.hu";
$verzio = 'v1.48 final';
$idoszak ='2012.02.15. - '.date('Y.m.d.');
$hufnyi_start = '2012-02-15';
$hany_het_az_ev = '52';
$credit = 'Online Hajléktalan Ügyfélnyilvántartó Vállalatirányítási Rendszer'.$jogosult.'';
/// Karbantartás
if (($uc != '0') AND ($_SESSION['szint'] != 9)) { print "<meta name='viewport' content='initial-scale=1.0'><p><br></p><h1>Karbantartás alatt... pár perc múlva próbálkozz újra!</h1>Ha adatfelvitel közben ért ez a meglepetés, akkor igyál egy kávét, szívj el egy cigit és pár perc múlva kattints ide. <a href='javascript:history.go(0);'><b><u>Frissítés</b></u></a> Ha nem zárod be az ablakot, akkor nagy valószínűséggel nem vesznek el az adataid."; exit; }
if (($uc != '0') AND ($_SESSION['szint'] > 8)) { $ucx = '<font color="red"><b><span style="background-color:yellow;">K A R B A N T A R T Á S  F U N K C I Ó  A K T Í V!</span></b></font>  '; }
/// vége
//$credit = 'Hajléktalan Ügyfélnyilvántartó Vállalatirányítási Rendszer<br/ ><br>A rendszer használatára jogosult: '.$jogosult.'';
$y = md5($idoszak);
if ($_GET['honap'] == '01') {
$honev = 'január';
} elseif ($_GET['honap'] == '02') {
$honev = 'február';
} elseif ($_GET['honap'] == '03') {
$honev = 'március';
} elseif ($_GET['honap'] == '04') {
$honev = 'április';
} elseif ($_GET['honap'] == '05') {
$honev = 'május';
} elseif ($_GET['honap'] == '06') {
$honev = 'június';
} elseif ($_GET['honap'] == '07') {
$honev = 'július';
} elseif ($_GET['honap'] == '08') {
$honev = 'augusztus';
} elseif ($_GET['honap'] == '09') {
$honev = 'szeptember';
} elseif ($_GET['honap'] == '10') {
$honev = 'október';
} elseif ($_GET['honap'] == '11') {
$honev = 'november';
} elseif ($_GET['honap'] == '12') {
$honev = 'december';
}
$time = microtime();
$time = explode(" ", $time);
$time = $time[1] + $time[0];
$start = $time;
	
			if (ISSET($_SESSION['felhasznalonev'])) {
			$member = mysql_fetch_array(mysql_query("SELECT * FROM members WHERE username = '".$esetkezelo."' LIMIT 1")) or die(mysql_error());
			$szint = $member['szint'];
			$_SESSION['szint'] = $szint; // cucc
											}
if (date('D') == 'Thu') {
$nap = 'Csütörtök';
$code = '4';
} elseif (date('D') == 'Fri') {
$nap = 'Péntek';
$code = '5';
} elseif (date('D') == 'Sat') {
$nap = 'Szombat';
$code = '6';
} elseif (date('D') == 'Sun') {
$nap = 'Vasárnap';
$code = '7';
} elseif (date('D') == 'Mon') {
$nap = 'Hétfő';
$code = '1';
} elseif (date('D') == 'Tue') {
$nap = 'Kedd';
$code = '2';
} elseif (date('D') == 'Wed') {
$nap = 'Szerda';
$code = '3';
}

if (($_GET[adatbazis]) == 5||($_GET[adatbazis]) == 6) {

$plusz_utca = '| <a href="feljegyzes_utca.php?adatbazis='.$_GET[adatbazis].'" target="_self" title="Feljegyzés útvonalról"><img align="absmiddle" src=kepek/k/document_note_edit_pencil.png></a>';
}

if (ISSET($_GET[adatbazis])&&($_GET[adatbazis]) == 5||($_GET[adatbazis]) == 6||($_GET[adatbazis]) == 7) {

$feljegyzes = ' | <a href="hatteriroda.php?adatbazis='.$_GET[adatbazis].'" target="_self" title="Háttérirodai munka"><img align="absmiddle" src=kepek/k/document_invoice_info.png></a> | <a href="utca-lista.php?adatbazis='.$_GET[adatbazis].'" target="_self" title="Területen végzett munka"><img align="absmiddle" src=kepek/k/document_invoice.png></a> | <a href="feljegyzes.php?adatbazis='.$_GET[adatbazis].'" target="_self" title="Feljegyzés"><img align="absmiddle" src=kepek/k/document_note_edit_pencil.png></a>'.$plusz_utca;

} elseif (ISSET($_GET[adatbazis])) {

$feljegyzes = ' | <a href="feljegyzes.php?adatbazis='.$_GET[adatbazis].'" target="_self" title="Feljegyzés"><img align="absmiddle" src=kepek/k/document_note_edit_pencil.png></a> ';
}
if ($_SESSION['szint']>8) { 


$menu_plus = ' | <a href="adomany.php" target="_self"><img align="absmiddle" src=kepek/raktar.png title="Raktárkészlet" height="24"></a> | <a href="szuksegletfelmeres_kimutatas.php" target="_self"><img align="absmiddle" src=kepek/k/clipboard-kesz.png title="Szükségletfelmérés kimutatás" height="24"></a> | <a href="beallitasok.php" target="_self"><img align="absmiddle" src=kepek/settings.png title="Rendszer beállítások" height="24"></a> | <a href="esetkezeles_szama.php"
target="_self"><img align="absmiddle" src=kepek/esetkezeles.png title="Esetkezelés kimutatás" width="24" height="24"></a> | ';

$menu_plus .= '<a href="ugyfellista.php" target="_self"><img align="absmiddle" src=kepek/clients.png title="Ügyféllista" width="24" height="24"></a> | <a href="kimutatas_felhasznalo.php" target="_self"><img align="absmiddle" src=kepek/dolgozo.png title="Dolgozói aktivitás" width="24" height="24"></a> | <a href="kimutatas-eves-tablazat.php" target="_self"><img align="absmiddle" src=kepek/diagram.png title="Éves forgalom kimutatás" width="24" height="24"></a> | ';
$menu_plus .= '<a href="igenybevetel_lista.php" target="_self"><img align="absmiddle" src=kepek/report.png title="Igénybevétel kimutatás" width="24" height="24"></a> | <a href="kimutatas_tea.php" target="_self"><img align="absmiddle" src=kepek/k/kimutatas.png title="Teajárat kimutatás" width="24" height="24"></a> | <a href="kimutatas_szolgaltatas.php" target="_self"><img align="absmiddle" src=kepek/diagram.png title="Szolgáltatási görbe" width="24" height="24"></a> | ';
$menu_plus .= '<a href="nrszh.php" target="_self"><img align="absmiddle" src=kepek/nrszh_logo.png title="NRSZH Negyedéveshez" height="24"></a> | <a href="ksh.php" target="_self"><img align="absmiddle" src=kepek/ksh.jpg title="KSH-hoz statisztikai adatok" height="24"></a>';



}
$villogo = '<img align="absmiddle" src=kepek/villogo.gif title="FIGYELEM!">';
$ok = '<img align="absmiddle" src=kepek/ok.png width=12 title="Rendben">';
$ferfi = '<img align="absmiddle" src=kepek/k/man.png title="Férfiak száma">';
$no = '<img align="absmiddle" src=kepek/k/woman.png title="Nők száma">';
$nyomtat = '<a onClick="window.print()"><img align="absmiddle" src=kepek/k/printer.png title="Nyomtatás" width="24" height="24"></a>';
$vissza = "<a href='javascript:history.back()' class='negative'>Vissza</a>";

$randomkepszoveg = array("icon-emo-saint","icon-emo-sleep","icon-emo-tongue","icon-emo-saint","icon-emo-cry","icon-emo-devil","icon-emo-sunglasses","icon-emo-angry","icon-emo-happy","icon-emo-laugh");
$rand_kep = array_rand($randomkepszoveg,2);
$randomkep = $randomkepszoveg[$rand_kep[0]];

$logo = '<img align=absmiddle src=favicon1.ico width=20 height=20 border=0>';


$header = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
<head>
<title>HÜFNYI&trade; - Online Hajléktalan Ügyfélnyilvántartó Vállalatirányítási Rendszer ' . $verzio . '</title>
<meta name="viewport" content="initial-scale=1.0">
<meta http-equiv="content-type" content="text/html; charset=iso-8859-2">
<meta name="author" content="Szujó János | example@example.com | (c) 2011">
<meta name="description" content="HÜFNYI - Online Hajléktalan Ügyfélnyilvántartó Vállalatirányítási Rendszer">
<meta name="keywords" content="HÜFNYI - Hajléktalan Ügyfélnyilvántartó Rendszer">

<link rel="shortcut icon" href="favicon1.ico" type="image/x-icon">
<link rel="icon" href="favicon1.ico" type="image/x-icon">

<link rel="stylesheet" type="text/css" media="print" href="print.css" />
<!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script> -->
<script type="text/javascript" src="js/animatedcollapse.js"></script>
<script type="text/javascript" src="js/animatedcollapse2.js"></script>
<script type="text/javascript" src="js/jquery-1.4.2.js"></script>
<script type="text/javascript" src="js/main.js"></script>
<script type="text/javascript" src="js/dhtmlxchart.js"></script>
<script type="text/javascript" src="js/jquery-pack.js"></script>
<script type="text/javascript" src="js/jquery.ocupload-packed.js"></script>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/main-2.js"></script>
<script type="text/javascript" src="js/csakszam.js"></script>
<script type="text/javascript" src="js/szamol.js"></script>

<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?key=GOOGLE_MAPS_API_KEY_PLACEHOLDER&sensor=false"></script>
<script src="js/jquery-blink.js" language="javascript" type="text/javascript"></script>

<link href="css/dropdown/dropdown.css" media="screen" rel="stylesheet" type="text/css" />
<link href="css/dropdown/themes/flickr.com/default.ultimate.css" media="screen" rel="stylesheet" type="text/css" />


<link rel="stylesheet" type="text/css" href="base.css" >
<link rel="stylesheet" type="text/css" href="style.css" >
<link rel="stylesheet" type="text/css" href="content.css" >
<link rel="stylesheet" type="text/css" href="cropper.css" >
<link rel="STYLESHEET" type="text/css" href="dlf/styles.css">
<link rel="stylesheet" href="css/fontello.css">
<link rel="stylesheet" href="css/animation.css">



</head>
<body onload="document.keres.kereses.focus()">';
$bar = '<div class="myFloatBar" align="right">'.$ucx.' <i class="'.$randomkep.'"></i> <strong> ' . $_SESSION['felhasznalonev'].'</strong>';
$bar .= ' | <a href="nyilvantartas.php" title="Nyilvántartáshoz"><img align="absmiddle" src="kepek/k/document_note_edit_pencil.png"></a> | <a href="lekerdezes.php" title="Statisztikai
lekérdezés"><img align="absmiddle" src="kepek/k/stats.png"></a> | <a href="nyilvantartashoz.php" target="_self"><img align="absmiddle" src=kepek/k/kimutatas.png title="Nyilvántartáshoz" width="24" height="24"></a> | <a href="terkep.php" target="_self"><img align="absmiddle" src=kepek/gmap.png title="Szociális térkép" height="24"></a> | <a href="pdf.php" title="Letöltések"><img align="absmiddle" src="kepek/k/download.png" height="24"></a> '.$menu_plus.$feljegyzes.'| <a href="uj.php" target="_self">';
$bar .= '<img align="absmiddle" src=kepek/k/user.png title="Új ügyfél hozzáadása"></a> | <a href="index.php" target="_self"><img align="absmiddle" src=kepek/k/home2.png title="Kezdőoldal"></a> | <a href="kilepes.php" target="_self"><img align="absmiddle" src=kepek/k/standby.png title="Kijelentkezés"></a> </div>';
$bar .= '<div class="myFloatBarLent" align="center"><a name="top" title="A tétlenségi időkorlát 15 perc, ami elteltével automatikusan frissíti az oldalt, hogy bent tartsa a felhasználót a rendszerben. Ezt vedd figyelembe. A frissítés gombbal újraindíthatod a számlálót."><img align="absmiddle" src=kepek/lock.png height="20"> Időkorlát: <b id="show-time">900</b> másodperc múlva lejár. <a href="javascript:history.go(0);"><b><i class="icon-spin3 animate-spin" title="Frissítés"></i></b></a></div>';
?>