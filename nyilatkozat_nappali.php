<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	include("adatbazis.php");
	echo $header;
	if (ISSET($_GET['datum'])) { 
	?>
	<script>window.print();</script>
	<?
	}
	echo $bar;
	$h = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = ".$_GET['id'].""));
	print '<img src="kepek/logo.jpg" width="400" border="0">';
	print "<p align='center'><div class='kimutatas'>";
	if (ISSET($_GET['datum'])) {

	$sqlx = 'SELECT * FROM wsh_co_city WHERE cit_id = '.$h[szul_hely].'';
	$resultx = mysql_query($sqlx);
		if (mysql_num_rows($resultx) )
			{
			$hx = mysql_fetch_array($resultx) or die( "Nincs megadva születési hely! Pótold, ha lehet.");
			} else { $hx['cit_name'] = "N/A"; }
	
	print "<h1 align = 'center'>NYILATKOZAT</h1>";
	print '<p align ="justify">Alulírott, <b>'.$h[vezeteknev].' '.$h[keresztnev].'</b> [Szül: '.$hx['cit_name'].', '.$h['szul_ido'].', An: '.$h["anyja_vezeteknev"].' '.$h["anyja_keresztnev"].', TAJ: '.$h["tajszam"].']</p><b><p align=center>n y i l a t k o z o m,</b></p><p align="justify">hogy a mai napon az <b>Utcai Szociális Segítõk Egyesülete Alacsonyküszöbû Ellátások Integrált Intézményének <u>Nappali Melegedõ</u></b> szolgáltatásait</p><h3 align=center>i g é n y b e   v e t t e m.</h3><p><br/></p>';
	
	print '<p align ="left"><i>Kelt: Tatabánya, '.$_GET['datum'].'. napján.</i></p>';
	print '<table width="99%"><tr>';
	print "<td width=33%></td><td width=33%><p align='center'>....................................<br />".$intezmenyvezeto."</p></td><td width=33%></td></tr><tr>";
	print "<td width=33%><p align='center'>....................................<br /><b>".$esetkezelo."</b><br/><i>Szolgáltatást nyújtó szociális munkás</i></td>";
	print '<td width=33%><p align="center">P.H.</p></td>';
	print "<td width=33%><p align='center'>....................................<br /><b>".$h[vezeteknev]." ".$h[keresztnev]."</b><br/><i>Szolgáltatást igénybe vevõ</i></p></td></tr><tr>";
	print "</tr></table><p><br/></p></div>";
//	print "<p><br/></p><p><br/></p>";
	print "<p align='left' class='noPrint'><a href='javascript: history.go(-1)'>Vissza</a>  |  ".$nyomtat."</p>";


	} else {
	print "<b>".$h[vezeteknev].' '.$h[keresztnev]."</b>";
	print "<form name='form1'><p><input type='text' name='datum' size='10' value='".date('Y-m-d')."'><br><input type='submit' name='ok' value='Ok'></p>";
	print '<input type="hidden" name="id" value="'.$_GET[id].'"></form></div>';
	}
	include("footer.php");
?>