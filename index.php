<? 
	require("auth.php");
	require("inc.php");
?>
<? if (!ISSET($_GET[adatbazis])) { 
	include("intro.php");
	exit;
	}
?>
<?php
	echo $header;
	echo $bar;
include("adatbazis.php");
?>
<? include("kapcsolat.php");
/////   VISSZAMENÕLEGES KORREKCIÓ /// 4 adatbázis //   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ
if ($_GET['adatbazis'] == '4') { $melyiknap = "&melyiknap=".$_GET['melyiknap']; } else { $melyiknap = ""; }

//////// melyik nap

/////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ /////   VISSZAMENÕLEGES KORREKCIÓ
if (!ISSET($_GET['melyiknap']) AND (($_GET['adatbazis'] == '4') OR ($_GET['adatbazis'] == '332'))) {
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	
$melyiknap = "&melyiknap=".$_GET['melyiknap'];

print "<p align='center'><div class='index'>";
print "<h1>Manuális jelenléti ív</h1>";
print "<p>A megadott dátum napjára viszed fel az ügyfeleket!</p>";
print"<form name='melyiknap'><p><input type='text' name='melyiknap' value='".date('Y-m-d')."'><input type='hidden' name='adatbazis' value='".$_GET['adatbazis']."'><input type='submit' name='index' value='Ok'></p></form>";
} else {
/////// vége
			if(!session_is_registered(atado) AND ($_GET['adatbazis'] =='4')) { header("location:feljegyzes.php?adatbazis=".$_GET['adatbazis']."&melyiknap=".$_GET['melyiknap'].""); }
if (isset($_GET['rendezes'])){$rendezes = $_GET['rendezes'];
} else $rendezes = 'vezeteknev';
if (isset($_GET['sortby'])){$sortby = $_GET['sortby'];
} else $sortby = 'ASC';

//check if the starting row variable was passed in the URL or not
if (!isset($_GET['li']) or !is_numeric($_GET['li'])) {
  //we give the value of the starting row to 0 because nothing was found in URL
  $li = 0;
//otherwise we take the value from the URL
} else {
  $li = (int)$_GET['li'];
}
?>
<? 

// szint beállítása

$szintek = $szint;

//paginating

$perpage = 25;
if(isset($_GET["page"]))
{
$page = intval($_GET["page"]);
}
else
{
$page = 1;
}
$calc = $perpage * $page;
$start = $calc - $perpage;

if (!ISSET($_POST['kereses'])) { $limit = "Limit ".$start.", ".$perpage."";
} else { $limit = ""; }
//


	//saját ügyfelek listázása
	if (ISSET($_GET['sajat'])) {
		$data = mysql_query("SELECT * FROM hufnyi WHERE esetkezelo = '$esetkezelo' ORDER BY $rendezes $sortby Limit $start, $perpage") or die(mysql_error());
	} elseif (ISSET($_GET['tatabanya_1'])){
	$data = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON hufnyi.id = reszletek.id WHERE hufnyi.szolgalat = 1 GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['tata'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE terseg = '4' ORDER BY vezeteknev") or die(mysql_error());
//	$data = mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE reszletek.telepules = 2 GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['komarom'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE terseg = '6' ORDER BY vezeteknev") or die(mysql_error());
//	$data = mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE reszletek.telepules = 3 GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['oroszlany'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE terseg = '5' ORDER BY vezeteknev") or die(mysql_error());
//	$data = mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE reszletek.telepules = 4 GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['tatabanya_2'])) {
	$data = mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE hufnyi.szolgalat = 2 GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['ferfi'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE neme = 'férfi' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['atmeneti'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['ejjeli'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['kiskert'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['utca'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['lakas'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['borton'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '99' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['elhunyt'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE elhunyt = 'igen' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_GET['no'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE neme = 'nõ' ORDER BY vezeteknev") or die(mysql_error());
	} elseif (ISSET($_POST['kereseset'])) {
	$data = mysql_query("SELECT * FROM hufnyi INNER JOIN esetkezeles ON hufnyi.id = esetkezeles.id WHERE esetkezeles.eddigi_gondozas_mi_tortent LIKE '%".$_POST['kereseset']."%' OR esetkezeles.eddigi_gondozas_eredmenye LIKE '%".$_POST['kereseset']."%' OR esetkezeles.jelenlegi_gondozas_terv LIKE '%".$_POST['kereseset']."%' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	} elseif (ISSET($_POST['keresazonosito'])) {
	$data = mysql_query("SELECT * FROM hufnyi WHERE id LIKE '".$_POST['keresazonosito']."' ORDER BY $rendezes $sortby $limit") or die(mysql_error());
	} else {
	$data = mysql_query("SELECT * FROM hufnyi WHERE vezeteknev LIKE '%".$_POST['kereses']."%' OR keresztnev LIKE '%".$_POST['kereses']."%' OR id LIKE '%".$_POST['kereses']."%' ORDER BY $rendezes $sortby $limit") or die(mysql_error());
	} 
	//idáig
	$adatbevitel_kattintasra = mysql_query("SELECT * FROM $csere WHERE frissites_datum = '$_GET[datum]'") or die(mysql_error());
	//$hufnyi = mysql_fetch_array( $data );
	include("qr.php");
	$str = date("Ymd");
	$xi = 0;
	$xi = $xi + 1;
	if ($_GET[datum]>date('Y-m-d')) {
			exit("<div class='centered' id='my-timer'>Azért a jövõbe nem látok!!<br>
				<a href='index.php?adatbazis=".$_GET[adatbazis]."'>Vissza</a></div>");
										}
?>
<div id="divTopLeft"     style="width:280px; height:55%; position:absolute; z-index:1; visibility:; overflow:auto;"><? include("jelenletiiv.php"); ?></div>
<div id="divTopRight"     style="width:250px; height:55%; position:absolute; z-index:1; visibility:; overflow:auto;"><? include("jelenletiivajax.php"); ?></div>

<script type="text/javascript">
var ns = (navigator.appName.indexOf("Netscape") != -1);
var d = document;
var px = document.layers ? "" : "px";
function JSFX_FloatDiv(id, sx, sy)
{
	var el=d.getElementById?d.getElementById(id):d.all?d.all[id]:d.layers[id];
	window[id + "_obj"] = el;
	if(d.layers)el.style=el;
	el.cx = el.sx = sx;el.cy = el.sy = sy;
	el.sP=function(x,y){this.style.left=x+px;this.style.top=y+px;};
	el.flt=function()
	{
		var pX, pY;
		pX = (this.sx >= 0) ? 0 : ns ? innerWidth : 
		document.documentElement && document.documentElement.clientWidth ? 
		document.documentElement.clientWidth : document.body.clientWidth;
		pY = ns ? pageYOffset : document.documentElement && document.documentElement.scrollTop ? 
		document.documentElement.scrollTop : document.body.scrollTop;
		if(this.sy<0) 
		pY += ns ? innerHeight : document.documentElement && document.documentElement.clientHeight ? 
		document.documentElement.clientHeight : document.body.clientHeight;
		this.cx += (pX + this.sx - this.cx)/8;this.cy += (pY + this.sy - this.cy)/8;
		this.sP(this.cx, this.cy);
		setTimeout(this.id + "_obj.flt()", 50);
	}
	return el;
}
JSFX_FloatDiv("divTopLeft",       10,   10).flt();
JSFX_FloatDiv("divTopRight", 	 -270,   30).flt();

</script><p></p>
<table id="pattern-style-a" align="center">
	<thead>
    <tr>
        <td colspan="4" width=""> <p align="center"><?  include("rendezes.php"); ?><?  include("index_stat.php"); ?></p></td>
        <td colspan="5" width="">
            <form name="keres" target="_self" method="post" action="index.php?adatbazis=<?= $_GET['adatbazis']?><?= $melyiknap; ?>">
                <h1 align="center">Gyorskeresõ</h1>
                <p align="center"><b>Vezetéknév</b> vagy <b>tajszám </b>| <input type="text" name="kereses"><i class=icon-search-outline title="Simán nyomj entert!"></i><br>
<font color="red">                <? if (ISSET($_POST['kereses'])) print "<p align='center'>Keresés a következõre:<b> ".$_POST['kereses']."</b></p>"; ?></font></p>
            </form>
            <form name="keresazonosito" target="_self" method="post" action="index.php?adatbazis=<?= $_GET['adatbazis']?><?= $melyiknap; ?>">
                <p align="center"><b>Azonosító</b> | <b>USZ/</b><input type="text" name="keresazonosito" size="5"><i class=icon-search-outline title="Simán nyomj entert!"></i><input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']?>"></p>
                <p align="center"><font color="red"><? if (ISSET($_POST['keresazonosito'])) print "<p align='center'>Keresés a következõre:<b> ".$_POST['keresazonosito']."</b></p>"; ?></font></p>
            </form>
            <form name="kereseset" target="_self" method="post" action="index.php?adatbazis=<?= $_GET['adatbazis']?><?= $melyiknap; ?>">
                <p align="center">Az <b>esetkezelésekben</b> keres. | <input type="text" name="kereseset"><i class=icon-search-outline title="Simán nyomj entert!"></i><input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']?>"></p>
                <p align="center"><font color="red"><? if (ISSET($_POST['kereseset'])) print "<p align='center'>Keresés a következõre:<b> ".$_POST['kereseset']."</b></p>"; ?></font></p>
            </form>            <p align="center"><a href="index.php?adatbazis=<?= $_GET['adatbazis']?><?= $melyiknap; ?>&jelenletiiv" target="_self">Jelenleti ív megjelenítése</a></p>
        </td>
    </tr>
    <tr>
        <td colspan="9" style="background-color:white;" width="979">
            <p align="center">
			<? //include("ujmenu.php"); ?>
            <? include("marquee.php"); ?>
            <?
				/////////////////////////////////////////////////////////////
				/////////////////////////////////////////////////////////////
				/*
print "<p align='center'><div class='kimutatas_no'>";
print "<font color=red><p><u><b>Azonos tajszámú ügyfelek:</b></u></font></p>";
$sql = mysql_query("select * from hufnyi group by (tajszam) having count(tajszam)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tajszam = '".$hufnyi['tajszam']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

if (empty($hufnyi['tajszam'])) { $hufnyi['tajszam'] = "<font color=red>N/A</font>";
} elseif ((strlen($hufnyi['tajszam'])<9) OR ($hufnyi['tajszam']==='123456789')) { $hufnyi['tajszam']= "<font color=red>HIBÁS TAJ</font>"; }

				$i ++;
   				if ($i<=6)
   				{
print "<td width='15%'>";
print "[".$hufnyi['tajszam']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print "[".$hufnyi['tajszam']."] | <b>".$rows."db</b><br>";
print "</td>";
				$i = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
print "<p align='center'><div class='kimutatas_no'>";
print "<font color=red><p><u><b>Azonos igazolványszámú ügyfelek:</b></u></font></p>";
$sql = mysql_query("select * from hufnyi group by (hajlektalan_ig) having count(hajlektalan_ig)>1") or die(mysql_error());
print '<table border="0" width="100%"><tr>';
while($hufnyi = mysql_fetch_array( $sql )) {

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE hajlektalan_ig = '".$hufnyi['hajlektalan_ig']."'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;

if (empty($hufnyi['hajlektalan_ig'])) $hufnyi['hajlektalan_ig'] = "<font color=red>N/A</font>";

				$ic ++;
   				if ($ic<=6)
   				{
print "<td width='15%'>";

print "[".$hufnyi['hajlektalan_ig']."] | <b>".$rows."db</b><br>";
print "</td>";
				} else {
echo '</tr><tr>';
print "<td width='15%'>";
print "[".$hufnyi['hajlektalan_ig']."] | <b>".$rows."db</b><br>";
print "</td>";
				$ic = 1;
} }
print "</tr></table></div>";
/////////////////////////////////////////////////////////////
				/////////////////////////////////////////////////////////////
				*/
				?>
        </td>

         <? /* <marquee behavior="slide" direction="left" OnMouseOver="this.stop()" OnMouseOut="this.start()"> */ ?>
    </tr>
    </tr>
    <tr>
        <td scope="col" width="33">
            <p align="center"><b>Az.</b></p>
        </td>
        <td scope="col" width="95">
            <p align="center"><b>Statisztika</b></p>
        </td>
        <td  scope="col" width="301">
            <p align="center"><b>Ügyfél neve</b><br>
        </td>
        <td scope="col" width="98">
            <p align="center"><b>Mûveletek</b></p>
        </td>
        <td scope="col" width="143">
            <p align="center"><b>Kora<br>
Születési hely</b></p>
        </td>
        <td scope="col" width="86">
            <p align="center"><b>Mióta hajléktalan</b></p>
        </td>
        <td scope="col" width="48">
            <p align="center"><b>Hol érhetõ el / Regisztráció dátuma</b></p>
        </td>
        <td scope="col" width="45">
            <p align="center"><b>Anyja neve</b></p>
        </td>
        <td scope="col" width="98">
            <p align="center"><b>TAJ</b></p>
        </td>
    </tr>
    </thead><tbody><? 
	
	function birthday ($birthday)
  {
    list($year,$month,$day) = explode("-",$birthday);
    $year_diff  = date("Y") - $year;
    $month_diff = date("m") - $month;
    $day_diff   = date("d") - $day;
    if ($month_diff < 0) $year_diff--;
    elseif (($month_diff==0) && ($day_diff < 0)) $year_diff--;
    return $year_diff;
  }
  
/// sorszám kiírás
  if (ISSET($_GET['page'])) {
						$ssz = ($perpage * ($_GET['page'] - 1)) + 1; 
												} else {
						$ssz = 1;
														} 
///
  while($hufnyi = mysql_fetch_array( $data )) {
	$nev = trim($hufnyi['vezeteknev']).' '.trim($hufnyi['keresztnev']);
	?>
    <tr>
        <td width="33">
            <p align="center"><? 
			$link = $hufnyi['id'];
			include("kep.php");
			//print printQRCode(utf8_encode($link), 'Ügyfélazonosító ('.$nev.') QR kód'); 

			print "Ssz: ".$ssz++.".<br><b>USZ/".$hufnyi['id']."</b>";
			?><br><?  include("ugyfel_aktiv.php"); ?></p>
        </td>
        <td width="95">
            <p align="center">
           <? //include("kep.php"); ?>
<br>
<small>
<!-- 2012 -->
<a href="lekerdezes-eloelet.php?id=<?= $hufnyi['id']; ?>&ev=2012" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2012</a> | 
<!-- 2013 -->
<a href="lekerdezes-eloelet.php?id=<?= $hufnyi['id']; ?>&ev=2013" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2013</a> |
<!-- 2014 -->
<a href="lekerdezes-eloelet.php?id=<?= $hufnyi['id']; ?>&ev=2014" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2014</a> |
<!-- 2015 -->
<a href="lekerdezes-eloelet.php?id=<?= $hufnyi['id']; ?>&ev=2015" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2015</a> |
<!-- 2016 -->
<a href="lekerdezes-eloelet.php?id=<?= $hufnyi['id']; ?>&ev=2016" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2016</a> |
<a href="lekerdezes-eloelet.php?id=<?= $hufnyi['id']; ?>&ev=2017" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2017</a> <br><br>
<!-- 2012-2013 krízis-->
<a href="lekerdezes-eloelet-krizis.php?id=<?= $hufnyi['id']; ?>&ev=2013" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2012-'13 krízis</a> <br>
<!-- 2013-2014 krízis-->
<a href="lekerdezes-eloelet-krizis.php?id=<?= $hufnyi['id']; ?>&ev=2014" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2013-'14 krízis</a> <br>
<!-- 2014-2015 krízis-->
<a href="lekerdezes-eloelet-krizis.php?id=<?= $hufnyi['id']; ?>&ev=2015" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2014-'15 krízis</a> <br>
<!-- 2015-2016 krízis-->
<a href="lekerdezes-eloelet-krizis.php?id=<?= $hufnyi['id']; ?>&ev=2016" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2015-'16 krízis</a> <br>
<!-- 2016-2017 krízis-->
<a href="lekerdezes-eloelet-krizis.php?id=<?= $hufnyi['id']; ?>&ev=2017" class="preview" title="<?= trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']); ?>" target="_blank">2016-'17 krízis</a>
</small>


<? /* <img align="middle" src="<?= $kep['file']; ?><!--" width="50" height="50">-->
<? } */ ?></p>
        </td>
        <td width="301">
            <p align="center"><? 
	

	if (($szolgaltatas_db > 0) OR ($_GET['adatbazis'] == 3)) 	{
			
		if ($hufnyi['elhunyt'] == 'igen')	 { ?>
		<font size="3"><i class="icon-religious-christian" title="Elhunyt"></i><strike><? print "<strong>".trim($hufnyi['vezeteknev']).' '.trim($hufnyi['keresztnev'])."</strong>"; ?></strike></font><br>
							<? } else { ?>
		<font size="3"><a href="<?= $baseurl; ?>/adatbevitel.php?csere=<?=$csere;?>&id=<?=$hufnyi['id']; ?>&adatbazis=<?=$_GET[adatbazis]; ?><?= $melyiknap; ?>" title="Fel a listára!">
		<? print "<strong>".trim($hufnyi['vezeteknev']).' '.trim($hufnyi['keresztnev'])."</strong>"; ?></a></font><br>
								<? }

					} else {

		
		if ($hufnyi['elhunyt'] == 'igen')	 { ?>
		<font size="3"><i class="icon-religious-christian" title="Elhunyt"></i><strike><? print "<strong>".trim($hufnyi['vezeteknev']).' '.trim($hufnyi['keresztnev'])."</strong>"; ?></strike></font><br>
							<? } else { ?>
		<font size="3"><a href="<?= $baseurl; ?>/adatbevitel.php?csere=<?=$csere;?>&id=<?=$hufnyi['id']; ?>&adatbazis=<?=$_GET[adatbazis]; ?><?= $melyiknap; ?>" onClick="return confirm('Az ügyfél eddig inaktív volt! Nézd meg, van-e esetfelelõse!')" title="Fel a listára!">
		<? print "<strong>".trim($hufnyi['vezeteknev']).' '.trim($hufnyi['keresztnev'])."</strong>"; ?></a></font><br>
								<? }
						}







 

?><? include("index_statisztika.php"); ?><? if ($hufnyi['elhunyt'] != 'igen') { include("aktivbar.php"); include("igazolvany_lejarat.php"); } ?></p>
        </td>
        <td width="98">
            <p align="center"><? include("ikonok.php");  ?></p>
        </td>
        <td width="143">
            <p align="center">
			
            <?	
			if ($hufnyi['elhunyt'] == 'nem') {
			
				if (birthday($hufnyi['szul_ido'])>100) { print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Túl öreg!"><span class="blink"><font color="red">Add meg!</font></a></span>';
				} elseif (birthday($hufnyi['szul_ido'])<18) { print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Túl fiatal!"><span class="blink"><font color="red">Add meg!</font></a></span>';
				} else { print "<i>(".$hufnyi['szul_ido'].")</i><br><strong>".birthday($hufnyi['szul_ido'])." év</strong>"; } 
				
											} else {
				$mikor = $hufnyi['elhunyt_mikor'];
				$mikor_k = substr($hufnyi['szul_ido'],0,4);
				$lenne = $mikor - $mikor_k;
				if ($lenne<1) { print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Mikor hunyt el?"><span class="blink"><font color="red">Add meg!</font></a></span>';
				} else {
				print "<i>(".$mikor_k." - <strong>&#10013; ".$mikor."</strong>)</i><br><strong>Élt ".$lenne." évet</strong>";	
				}
				
													}
								?>
<br>
            <? $city_data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id = '".$hufnyi[szul_hely]."'") or die(mysql_error());

	$varos = mysql_fetch_array( $city_data );
    print $varos['cit_name']." (".$varos['cit_zip'].")";
						
	?></p>
        </td>
        <td width="86">

            <p align="center"><?	$miota = (date(Y) - $hufnyi['miota_hajlektalan']);
		if ($miota <1) { print 'Kevesebb, mint 1 éve';
		} elseif ($miota >90) { 
			print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Túl öreg!"><span class="blink"><font color="red">Add meg!</font></a></span>';
		} else { print "<strong>".$hufnyi['miota_hajlektalan']." óta</strong> <br>".$miota." éve"; } ?></p>
        </td>
		<td width="48"><p align="center"><? if ($hufnyi['elhunyt'] == 'igen') {  $tartozkodasi_helye = "Elhunyt"; 
		} else {
		?>
		<? if (empty($hufnyi['tartozkodasi_helye']) OR ($hufnyi['tartozkodasi_helye']==='0')) {
    print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Hol tartózkodik?"><span class="blink"><font color="red">Add meg!</font></a></span>'; 
} else {
			if ($hufnyi['tartozkodasi_helye'] === '1') $tartozkodasi_helye = "Átmeneti szálló";
			if ($hufnyi['tartozkodasi_helye'] === '2') $tartozkodasi_helye = "Éjjeli menedékhely";
			if ($hufnyi['tartozkodasi_helye'] === '3') $tartozkodasi_helye = "Kiskert";
			if ($hufnyi['tartozkodasi_helye'] === '4') $tartozkodasi_helye = "Utca";
			if ($hufnyi['tartozkodasi_helye'] === '5') $tartozkodasi_helye = "Lakás";
			if ($hufnyi['tartozkodasi_helye'] === '99') $tartozkodasi_helye = "Börtön";	
			
			print $tartozkodasi_helye;  } } ?><br>
			<? if ($hufnyi['regisztracio_ideje']!='0000-00-00') { print "<b>".$hufnyi['regisztracio_ideje']."</b>";
			} else { print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Mióta regisztrált?"><span class="blink"><font color="red">Add meg!</font></a></span>'; } ?></p></td>
        <td width="45">
            <p align="center"><?  if (empty($hufnyi['anyja_vezeteknev'])) {
    print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Add meg az anyja nevét!"><span class="blink"><font color="red">Add meg!</font></a></span>'; 
} else {
			
			print trim($hufnyi['anyja_vezeteknev']).' '.trim($hufnyi['anyja_keresztnev']); } ?>
</p>
        </td>
        <td width="98">
            <p align="center">			<?  if ($hufnyi['orvosa'] == '0') {
    print '<span class="blink"><a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Add meg az orvosát!"><font color="red"><img src="kepek/orvos-nincs.png" width="40"></font></a></span>'; 
} else {
			if ($hufnyi['orvosa'] === '1') $orvosnev = "Example Doctor 1 | Tel: (00) 000 000";
			if ($hufnyi['orvosa'] === '2') $orvosnev = "Example Doctor 2 | Tel: (00) 000 000";
			if ($hufnyi['orvosa'] === '3') $orvosnev = "Example Doctor 3 | Tel: (00) 000 000";
			if ($hufnyi['orvosa'] === '4') $orvosnev = "Example Doctor 4 | Tel: (00) 000 000";

			print '<img src="kepek/orvos.png" width="40" title="'.$orvosnev.'">';
			} ?><br>
<? if (empty($hufnyi['tajszam']) OR ($hufnyi['tajszam']==='123456789')) {
    print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Add meg a TAJ számát"><span class="blink"><font color="red">Add meg!</font></a></span>'; 
} elseif (strlen($hufnyi['tajszam'])<9) {

print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Javítsd a TAJ számát"><span class="blink"><font color="red">Hibás TAJ-szám</font></a></span>';

} else {
			
			
			$tajszam = substr($hufnyi['tajszam'],0,3)." ".substr($hufnyi['tajszam'],3,3)." ".substr($hufnyi['tajszam'],6,3); 
			print "<b>".$tajszam."</b>"; } ?>
</p>
        </td>
        <? } ?></tbody>
    </tr>
    <tr>
        <td colspan="9" width="979">
            <p align="center"><h3 align='center'><? include("navigacio.php"); ?></h3>
        </td>
    </tr>
</table>
<? 
}
include("footer.php"); ?>