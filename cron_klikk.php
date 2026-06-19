<? ob_start(); ?>
<!--
<script type="text/javascript">
var answer = confirm ("Kedves Péter! Arra készülsz, hogy beállítod a  idõpontokat, ha hétfõ van - a hétfõit, ha kedd van - a keddit. A többi napokon nem mûködik. Folytatod?")
if (!answer)
window.location="http://www.disney.com/"
</script>
-->
<?php
include('klikk/config.php');
$today = date("j");
$thisMonth = date("n");
$thisYear = date("Y");

/*
//How to get the day 3 days from now:
echo date("Y.m.d.", mktime(0,0,0, $thisMonth, $today+3, $thisYear))."<br>"; 

//1 week from now:
list($today,$thisMonth,$thisYear) = explode(" ", date("j n Y"));
echo date("Y.m.d.", mktime(0,0,0, $thisMonth, $today+7, $thisYear))."<br>";


//4 months from now:
list($today,$thisMonth,$thisYear) = explode(" ", date("j n Y"));
echo date("Y.m.d.", mktime(0,0,0, $thisMonth+4, $today, $thisYear))."<br>"; 
*/

//$id = date("N");
						if (!ISSET($_GET[ok])) {
$datum = date('Y-m-d') ;
?>
<h2>Következõ idõpontok</h2>
<form name="form1">
    <p>Következõ idõpont <input type="text" name="datum" value="<?= $datum; ?>" maxlength="10" size="10"> </p>
    <p>Foglalkozás azonosítója <input type="text" name="foglalkozas" maxlength="1" size="1"> </p>
    <ol>
        <li><b>Kortárs</b> (Azonosító : <b>1</b>)</li>
        <li><b>Hozzátartozói</b> (Azonosító : <b>2</b>) </li>
        <li><b>Önsegítõ</b>  (Hétfõ) (Azonosító : <b>3</b>) </li>
        <li><b>Önsegítõ</b> (Kedd) (Azonosító : <b>4</b>) </li>
    </ol>
    <p><input type="submit" name="ok" value="Ok"></p>
</form>
<?
						} else {
//$id = "2";
if ($_GET['name'] == 1) { $csoport = "KORTÁRSKÉPZÕ csoport";
} elseif ($_GET['name'] == 2) { $csoport = "HOZZÁTARTOZÓI csoport";
} else { $csoport = "ÖNSEGÍTÕ csoport";
}

/*
//3 years, 2 months and 35 days from now:
list($today,$thisMonth,$thisYear) = explode(" ", date("j n Y"));
$kov_datum = date("Y.m.d.", mktime(0,0,0, $thisMonth, $today+14, $thisYear));
*/

$sql = "UPDATE Messages SET datum='".$_GET['datum']."', up = '0', down ='0' WHERE mes_id = '".$_GET['foglalkozas']."'";
	
$query = mysql_query($sql);
print "Sikerült!;
header("refresh: 3; http://klikk.legacy_db_user.hu/voting.php");
								}
ob_end_flush();
?>