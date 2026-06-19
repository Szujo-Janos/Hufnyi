<?php

$igazolv_query = mysql_query("SELECT * FROM igazolvany_lejarat WHERE hid = '".$hufnyi['id']."' AND frissites_datum BETWEEN (NOW() - INTERVAL 85 DAY) AND NOW()");
$igazolv_db = mysql_num_rows($igazolv_query);

$ig_a = mysql_query("SELECT * FROM igazolvany_lejarat WHERE hid = '".$hufnyi['id']."' ORDER BY frissites_datum DESC LIMIT 1");
$tsz_a = mysql_query("SELECT * FROM tudoszuro_lejarat WHERE hid = '".$hufnyi['id']."' ORDER BY frissites_datum desc LIMIT 1");

$idcard = "<img align='absmiddle' src='kepek/kartya.png' width='24' border='0'> ";
//$idcard = '<div id="noti_Container"><img src="kepek/kartya.png"><div class="noti_bubble">'.$igazolv_db.'</div></div>';
$idcard_op = "<img align='absmiddle' src='kepek/kartya_op.png' width='24' border='0'> ";
$idcard_p = "<img align='absmiddle' src='kepek/kartya_p.png' width='24' border='0'> ";
$tudo_op = "<img align='absmiddle' src='kepek/lung_op.png' width='24' border='0'> ";
$tudo = "<img align='absmiddle' src='kepek/lung.png' width='24' border='0'> ";
$tudo_p = "<img align='absmiddle' src='kepek/lung_p.png' width='24' border='0'> ";
$pipa = "<img align='absmiddle' src='kepek/pipa.png' width='24' border='0'> ";
$iksz = "<img align='absmiddle' src='kepek/iksz1.png' width='24' border='0'> ";
$info_ig = "<i class=\"blink icon-warning \" title=\"Az elmúlt 3 hónapban már kiállított igazolványok száma!'\"></i> ";
//$info_ig = '<div id="noti_Container"><img src="kepek/kartya.png"><div class="noti_bubble">'.$igazolv_db.'</div></div>';

$info = "<img align='absmiddle' src='kepek/info1.png' width='24' border='0'> ";

if ($igazolv_db>1) $mutat_ig = "<span class='blink'><b><font color='red'>".$igazolv_db."</font></b></span>".$info_ig;

$megujitas = "<a onclick='return confirm(\"Biztosan meg akarod újítani? (Igazolvány)\")' href=\"igazolvany_megujitas.php?hid=".$hufnyi['id']."&adatbazis=".$_GET['adatbazis']."\" title=\"Hajléktalan igazolvány megújítása egy negyedévvel.\"><i class=\"icon-spin3 animate-spin\" title=\"Hajléktalan igazolvány megújítása egy negyedévvel.\"></i></a>";

$tsz_megujitas = "<a onclick='return confirm(\"Biztosan meg akarod újítani? (Tüdõszûrõ)\")' href=\"tudoszuro_megujitas.php?hid=".$hufnyi['id']."&adatbazis=".$_GET['adatbazis']."\" title=\"Tüdõszûrõ megújítása egy évvel.\"><i class=\"icon-spin3 animate-spin\" title=\"Tüdõszûrõ megújítása egy évvel.\"></i></a>";


if(!$ig_ad = mysql_fetch_array($ig_a)) { print "<p align=center>".$idcard_op." Nincs beállítva igazolvány ".$megujitas."</p>"; } else {
/*
$ig_ad_ev = mysql_query(mysql_fetch_array("SELECT year(frissites_datum) FROM igazolvany_lejarat WHERE hid = '".$hufnyi[id]."' GROUP BY hid DESC"));
$ig_ad_ho = mysql_query(mysql_fetch_array("SELECT month(frissites_datum) FROM igazolvany_lejarat WHERE hid = '".$hufnyi[id]."' GROUP BY hid DESC"));
$ig_ad_nap = mysql_query(mysql_fetch_array("SELECT day(frissites_datum) FROM igazolvany_lejarat WHERE hid = '".$hufnyi[id]."' GROUP BY hid DESC"));
*/

$target = date ($ig_ad['server_time']);
$target = strtotime("+3 months", $target);

$today = time ();
$difference =($target-$today);
$year = $target;
$progress = 100 - ($difference/$year*100);
$days = (int)($difference/86400);
if (($days<15) AND ($days>1)) { print "<p align=center>".$idcard." Az igazolvány már csak <span class='blink' style='background-color:red;'><font color='white'><b> $days </b></span></font> napig érvényes ".$megujitas."</p>"; }
if ($days<1){ print "<p align=center>".$idcard_p." Az igazolvány <span class='blink' style='background-color:red;'><font color='white'><b> érvénytelen </b></span></font> ".$megujitas."</p>"; }
elseif ($days>14) {
print "<p align=center>".$mutat_ig.$idcard." Az igazolvány még <font color='green'><b>$days</b></font> napig érvényes</p>"; }

$bar1 = (int) $progress;
$bar2 = 100 - $bar1;

}

if(!$tsz_ad = mysql_fetch_array($tsz_a)) { print "<p align=center>".$tudo_op." Nincs beállítva tüdõszûrõ ".$tsz_megujitas."</p>"; } else {
/*
$ig_ad_ev = mysql_query(mysql_fetch_array("SELECT year(frissites_datum) FROM igazolvany_lejarat WHERE hid = '".$hufnyi[id]."' GROUP BY hid DESC"));
$ig_ad_ho = mysql_query(mysql_fetch_array("SELECT month(frissites_datum) FROM igazolvany_lejarat WHERE hid = '".$hufnyi[id]."' GROUP BY hid DESC"));
$ig_ad_nap = mysql_query(mysql_fetch_array("SELECT day(frissites_datum) FROM igazolvany_lejarat WHERE hid = '".$hufnyi[id]."' GROUP BY hid DESC"));
*/

$tsz_target = date ($tsz_ad['server_time']);
$tsz_target = strtotime("+1 year", $tsz_target);


$tsz_today = time ();
$tsz_difference =($tsz_target-$tsz_today);
$tsz_year = $tsz_target;
$tsz_progress = 100 - ($tsz_difference/$tsz_year*100);
$tsz_days = (int)($tsz_difference/86400);

if (($tsz_days<15) AND ($tsz_days>0)) { print "<p align=center>".$tudo." A tüdõszûrõ már csak <span class='blink' style='background-color:red;'><font color='white'><b> $tsz_days </b></font></span> napig érvényes ".$tsz_megujitas."</p>"; }
if ($tsz_days<1){ print "<p align=center>".$tudo_p." A tüdõszûrõ <span class='blink' style='background-color:red;'><font color='white'><b> érvénytelen </b></span></font> ".$tsz_megujitas."</p>"; }


elseif ($tsz_days>14) {
print "<p align=center>".$tudo." A tüdõszûrõ még <font color='green'><b>$tsz_days</b></font> napig érvényes</p>"; }
$tsz_bar1 = (int) $tsz_progress;
$tsz_bar2 = 100 - $tsz_bar1;

}
?>