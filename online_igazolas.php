<?
//session_start();
//	require("auth.php");
	require("inc.php");


	echo $header;
//	echo $bar;
	include("adatbazis.php");
	include("kapcsolat.php");
//	$hufnyi = mysql_query(mysql_fetch_array("SELECT * FROM hufnyi WHERE id = ".$_GET['ellenorzo_kod'].""));
	$ev = date('y');
	$evelo = $ev-1;

	if (!ISSET($_GET['ellenorzo_kod'])) { 
		print "<div class='centered' id='my-timer'><h3>Adja meg az igazolvány számát és nyomjon entert a folytatáshoz</h3><form name='ellenorzes' method='get'><b>HI<input type='text' name='ellenorzo_ev' maxlength='2' size='2'></b><input type='text' name='ellenorzo_kod' maxlength='10' size='10'></form></div>"; exit; }
	else {

			$hufnyi_a = mysql_query("SELECT * FROM hufnyi WHERE id = ".$_GET['ellenorzo_kod']." LIMIT 1");
				$count = mysql_num_rows($hufnyi_a);
					if($count>0){
						$hufnyi = mysql_fetch_array($hufnyi_a);
					
						print $hufnyi['vezeteknev'];
					
								} else { print "<div class='centered' id='my-timer'><h3>HIBÁS azonosító kód!</h3>Ellenõrizze és próbálja meg újra!<br><br>".$vissza."</div>"; exit; }

	}

	include("footer.php");
?>