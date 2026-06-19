<? ob_start();
	require("auth.php");
	include("inc.php");
	print $header;
	
	$esetkezelo = $_SESSION['felhasznalonev'];
	$intezmeny_id = $_SESSION['intezmeny_id'];
		
	include("kapcsolat.php");
	
	$ido = time();
	
	if ($_SESSION['szint']<3) {  print "<div class='centered' id='my-timer'>A Nappali melegedõsök érvényesítik / újítják meg az új igazolványt!</div>";
	header("refresh: 3; ".$_SERVER['HTTP_REFERER'].""); } 
	else { 
	
		if ($_GET['adatbazis'] != 3) { print "<div class='centered' id='my-timer'>A Nappali melegedõben lehet érvényesíteni / megújítani az új igazolványt!</div>";
	header("refresh: 3; ".$_SERVER['HTTP_REFERER']."");
	 } else {
/*	
	$igdate = $_GET['igdate'];
	$ido = strtotime('$igdate');
*/
	$adatlekeres = "INSERT INTO `igazolvany_lejarat` (`hid`, `frissites_datum`, `server_time`, `esetkezelo`, `adatbazis`, `intezmeny_id`) VALUES ('$_GET[hid]', NOW(), '$ido', '$esetkezelo', '$_GET[adatbazis]', '$intezmeny_id' );"; 
	$data = mysql_query($adatlekeres) or die(mysql_error());;
	echo $header . "<div class='centered' id='my-timer'>Köszönöm, az adatok feldolgozása <b id='show-time'>2</b> másodpercen belül megtörténik</div>";
	header("refresh: 1; ".$_SERVER['HTTP_REFERER']."");
															} } 

ob_end_flush(); 
?>