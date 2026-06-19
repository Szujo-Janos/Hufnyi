<?
if (ISSET($_POST['kereseset'])) { $kereseset = "&kereseset=".$_POST['kereseset']; } else { $kereseset = ""; }
if ($hufnyi['szolgalat'] == '0') { 
print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" title="Add meg a szolgálat számát!"><span class="blink"><font color="red">Add meg!</font></a></span> | '; 
} else {
if ($hufnyi['szolgalat'] == '99') { print "Parkoló szolgálathoz tartozik | "; } else {
print "<b>".$hufnyi['szolgalat'].".</b> szolgálathoz tartozik | ";
if (($hufnyi['szolgalat']>2) AND ($hufnyi['terseg']<1))	{ print '<a href="szerkeszt.php?id='.$hufnyi[id].'&adatbazis='.$_GET['adatbazis'].'" ><span class="blink"><font color="red">[<i class="icon-info" title="Add meg a térséget!"></i>]</font></a></span> | '; }
} }

$uduf = mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '2' ORDER BY frissites_datum DESC LIMIT 1"));
$udnm = mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '3' ORDER BY frissites_datum DESC LIMIT 1"));
$udif = mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '4' ORDER BY frissites_datum DESC LIMIT 1"));
$udu = 	mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis IN(5,6,7) ORDER BY frissites_datum DESC LIMIT 1"));
$udmu = mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '9' ORDER BY frissites_datum DESC LIMIT 1"));
$udkr = mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '10' ORDER BY frissites_datum DESC LIMIT 1"));
$udtj = mysql_fetch_assoc(mysql_query("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND tea = 'igen' ORDER BY frissites_datum DESC LIMIT 1"));
$udeset = mysql_fetch_assoc(mysql_query("SELECT * FROM esetkezeles WHERE id = ".$hufnyi[id]." ORDER BY frissites_datum DESC LIMIT 1"));

?><a href="esetkezeles_datum_szerint_reszletes.php?id=<?= $hufnyi['id']; ?>&mikortol=2012-01-01&meddig=<?= date('Y-m-d').$kereseset; ?>" title="<?= $hufnyi['vezeteknev']; ?> <?= $hufnyi['keresztnev']; ?> esetbejegyzései (<?= $udeset[frissites_datum]; ?>)">Esetkezelés</a>: <b>
<?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE id = ".$hufnyi[id]."");
$query->execute();
$query->store_result();
$eset = $query->num_rows;
echo $eset."</a>";;
?></b><br><a title="<?= $udnm[frissites_datum]; ?>">Nm: <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '3'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$nappali = $rows;
echo $nappali."</a>";
?></b> | <a title="<?= $udif[frissites_datum]; ?>">If: <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '4'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$idoszakos = $rows;
echo $idoszakos."</a>";
?></b> | <a title="<?= $udtj[frissites_datum]; ?>">Tj: <b><?php

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$d10 = $query->num_rows;

$tea = $d10;
echo $tea."</a>";

?></b> | <a title="<?= $uduf[frissites_datum]; ?>">Üf: <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '2'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$ugyfel = $rows;
echo $ugyfel."</a>";

?></b> | <a title="<?= $udu[frissites_datum]; ?>">Ug: <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '5'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '6'");

$query->execute();
$query->store_result();
$rows2 = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '7'");

$query->execute();
$query->store_result();
$rows3 = $query->num_rows;

$utca = $rows + $rows2 + $rows3;
echo $utca."</a>";

/*									
?></b> | <a title="<?= $udkr[frissites_datum]; ?>">Kr: <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '10'");
//$query = $mysqli->prepare("SELECT * FROM krizisugyelet WHERE id = ".$hufnyi[id]." AND beallitva = '1'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$krizis = $rows;
echo $krizis."</a>";
*/

?></b> | <a title="<?= $udmu[frissites_datum]; ?>">Mü: <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$hufnyi[id]." AND kesz = '1' AND adatbazis = '9'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$munka = $rows;
echo $munka."</b>"."</a>";
?>
<?

$kivezetes_query = mysql_query("SELECT*FROM kivezetes WHERE id = ".$hufnyi['id']." ORDER BY frissites_datum DESC");
$kivezetes = mysql_fetch_assoc($kivezetes_query);
if (mysql_num_rows($kivezetes_query)>0) {

?>

<br><i class="icon-flag-checkered blink"> </i> Kivezetve: <?= $kivezetes['datum'];  } ?>
