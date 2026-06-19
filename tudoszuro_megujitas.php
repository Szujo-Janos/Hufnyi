<? ob_start();
	require("auth.php");
	include("inc.php");
	print $header;
	
	$esetkezelo = $_SESSION['felhasznalonev'];
	$intezmeny_id = $_SESSION['intezmeny_id'];
		
	include("kapcsolat.php");
	
	$ido = strtotime($_GET['tsz']);
//	$ido = time();
	
	if (!ISSET($_GET['tsz'])) {
	
	print "<div class='centered' id='my-timer'><h2>Tüdõszûrõ kiadásának dátuma</h2><form name='tsz' method='get' action='".$_SERVER[PHP_SELF]."'><input type='text' name='tsz' maxlength='10' value='".date('Y-m-d')."' size='10'>[ Enter ]<input type='hidden' name='hid' value='".$_GET['hid']."'><input type='hidden' name='adatbazis' value='".$_GET['adatbazis']."'></form></div>";
	
	} else {



/*	
	$igdate = $_GET['igdate'];
	$ido = strtotime('$igdate');
*/
	$adatlekeres = "INSERT INTO `tudoszuro_lejarat` (`hid`, `frissites_datum`, `server_time`, `esetkezelo`, `adatbazis`, `intezmeny_id`) VALUES ('$_GET[hid]', NOW(), '$ido', '$esetkezelo', '$_GET[adatbazis]', '$intezmeny_id' );"; 
	$data = mysql_query($adatlekeres) or die(mysql_error());;
	echo $header . "<div class='centered' id='my-timer'>Köszönöm, az adatok feldolgozása <b id='show-time'>2</b> másodpercen belül megtörténik</div>";
	header("refresh: 1; index.php?adatbazis=".$_GET['adatbazis']);
								
			}				

ob_end_flush(); 
?>