<? ob_start();

session_start();
require('auth.php');
include("../kapcsolat.php");

$esetkezelo = $_SESSION['felhasznalonev'];

if (ISSET($_POST['hirfolyam_post'])) {	
	
//	if (empty($_POST['hirfolyam_post'])) { $_SESSION["nincs_uzenet"] = "nincs_uzenet"; header("refresh: 0; index.php"); exit; }
		
	$privat = $_POST['privat'];

	$hir = stripslashes($_POST[hirfolyam]);
	$hir = mysql_real_escape_string($_POST[hirfolyam]);

	$hirfolyam_adatfelvitel = "INSERT INTO kozterulet_hirfolyam (`esetkezelo`, `szoveg`, `privat`) VALUES ('$esetkezelo', '$hir', '$privat');"; 
	
	mysql_query($hirfolyam_adatfelvitel);
	
	echo $header . "<div class='centered' id='my-timer'>Köszönöm, az adatok feldolgozása <b id='show-time'>2</b> másodpercen belül megtörténik</div>";
	
	$_SESSION["hirfolyam"] = "ok";
	
	header("refresh: 0; index.php");

exit; 

} else {


	if (ISSET($_POST['egy'])) 	$statusz = 1;	
	if (ISSET($_POST['ketto'])) 	$statusz = 2;	
	if (ISSET($_POST['harom'])) 	$statusz = 3;		

	$kozter_adatfelvitel = "INSERT INTO kozterulet_reszletek (`uid`, `kid`, `datum`, `esetkezelo`, `statusz`) VALUES ('$_POST[ugyfel]', '$_POST[helyszin]', NOW(), '$esetkezelo', '$statusz');"; 
	mysql_query($kozter_adatfelvitel);
	
	echo $header . "<div class='centered' id='my-timer'>Köszönöm, az adatok feldolgozása <b id='show-time'>2</b> másodpercen belül megtörténik</div>";
	
	$_SESSION["uzenet"] = "ok";
	
	header("refresh: 0; index.php");
}
							
mysql_close();
ob_end_flush(); ?>