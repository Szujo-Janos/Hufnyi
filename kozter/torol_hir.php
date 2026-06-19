<? 	ob_start();
	require("auth.php");

	include("../kapcsolat.php");
	

	
	$torol = "DELETE FROM kozterulet_hirfolyam WHERE MD5(`id`) = '".$_GET[id]."'LIMIT 1";
	$data = mysql_query($torol);
	//	echo $header . "<div class='centered' id='my-timer'>Köszönöm, a feljegyzést véglegesen töröltem.</div>";
	$_SESSION["torolve"] = "ok";
	header("refresh: 0; ".$_SERVER['HTTP_REFERER']."");


	mysql_close();

	ob_end_flush(); 
?>