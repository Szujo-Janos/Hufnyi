<? ob_start();
 
require("auth.php");
require("inc.php");
require("admin.php");
include("kapcsolat.php");

	$esetkezelo = $_SESSION['felhasznalonev'];
	$intezmeny_id = $_SESSION['intezmeny_id'];
	$id = $_POST['uid'];
	
	if ($uj['aktiv'] > 0) $statusz = "<small><font color='green'>AKTÍV</font></small>";
	if ($uj['aktiv'] < 1) $statusz = "<small><font color='red'>INAKTÍV</font></small>";
	
/*
	$x = mysql_query("select * from `hufnyi` where `id` = '$_GET[id]'") or die(mysql_error());
	$hufnyi = mysql_fetch_assoc( $x );

*/
echo $header;
echo $bar;

	$u =mysql_query("SELECT * FROM `members` WHERE id = '".$_GET[uid]."' AND intezmeny_id = '".$intezmeny_id."'") or die(mysql_error());
	$uj =  mysql_fetch_array($u);
	
	$ui =mysql_query("SELECT * FROM szervezet WHERE intezmeny_id = '".$intezmeny_id."'") or die(mysql_error());
	$uji =  mysql_fetch_array($ui);
	
	$uv = mysql_fetch_array(mysql_query("SELECT * FROM wsh_co_city WHERE cit_id = '".$uji['szervezet_cit_id']."' ")) or die(mysql_error());
	$um = mysql_fetch_array(mysql_query("SELECT * FROM wsh_co_county WHERE cty_id = '".$uji['szervezet_cty_id']."'")) or die(mysql_error());
	
	$szervezet_cime = $uv['cit_zip']." ".$uv['cit_name'].", ".$uji['szervezet_cim']." ( ".$um['cty_name']." megye )";

//$user = mysql_fetch_array(mysql_query("SELECT * FROM members WHERE intezmeny_id = $intezmeny_id") or die(mysql_error());
if (ISSET($_GET['ujfelhasznalo'])) {
		    echo '
			<form name="ujfelhasznalo" method="post" action="ujfelhasznalo.php">
		    <h2>Új felhasználó létrehozása</h2>
		    <p><b>Új felhasználó vezetékneve </b><input type="text" name="felhasznalonev_vezeteknev" size="20"><b><br>
		Új felhasználó keresztneve </b><input type="text" name="felhasznalonev_keresztnev" size="20">
			</p><b>Szervezet neve :</b> '.$uji["szervezet_neve"].'
			<br><b>Szervezet címe :</b> '.$szervezet_cime.'
			<br><b>Intézmény azonosítója :</b> '.$uji["intezmeny_id"].'
		    <a href="kilepes.php"><img align="absmiddle" title="Nem jó a szervezet?" src="kepek/p/cancel.png" border="0" width="12"></a></p><b>
		Felhasználói szintje:</b> <select name="szint" size="1">
		        <option selected value="1">Alkalmazott</option>
		        <option value="9">Teljes jogkör</option>
		</select><select name="aktiv" size="1">
		        <option selected value="1">Aktív</option>
		        <option value="0">Inaktív</option>
		</select></p>
		    <p>Az alkalmazottak nem jogosultak kimutatások, riportok, lekérdezések önálló megtekintéséhez, kizárólag az ügyfelekkel kapcsolatos szakmai munkához szükséges jogokkal rendelkeznek.</p>
		    <p><input type="hidden" name="felhasznalo" value="uj"><input type="submit" name="ujfelhasznalo" value="Új felhasználó felvitele"></p>
		</form><hr>'; 

}  elseif (ISSET($_GET['intezmenyadatok'])) { 

		$queryxxxx = "SELECT * FROM `szervezet` WHERE intezmeny_id = '".$intezmeny_id."'";
		$resultxxxx = mysql_query($queryxxxx) or die(mysql_error());
		
		if (mysql_num_rows($resultxxxx) )
		{
			echo '
			<form name="intezmeny" method="post" action="ujfelhasznalo.php">
			
			<h2>Szervezet / Intézmény pontos megnevezése</h2>
			<p><b>Intézmény felelõs vezetõ személy teljes neve :</b><input type="text" name="intezmeny_felelos_szemely" size="40" maxlength="200" value="'.$uji['intezmeny_felelos_szemely'].'"><b><br>
			Intézmény pontos megnevezése :</b><input type="text" name="intezmeny_neve" size="40" maxlength="200" value="'.$uji['intezmeny_neve'].'"><br>
			<b>Intézmény címe : </b>';
			$icity_data = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());
				print "<select name='intezmeny_cit_id' size='1'>";
while($ivaros = mysql_fetch_array( $icity_data )) { 
					if ($ivaros['cit_id'] != $uji['intezmeny_cit_id']) { $selected = ""; } else { $selected = "selected"; }
			    print "<option ".$selected." value='".$ivaros['cit_id']."'>".$ivaros['cit_name']." (".$ivaros['cit_zip'].")</option>";
																	}
				print "</select>";
				print '<b> </b><input type="text" name="intezmeny_cim" value="'.$uji['intezmeny_cim'].'" size="20"><b> </b>';
				
				$icty_data = mysql_query("SELECT * FROM wsh_co_county ORDER BY cty_name ASC ") or die(mysql_error());
				print "<select name='intezmeny_cty_id' size='1'>";
while($ivcty = mysql_fetch_array( $icty_data )) { 
					if ($ivcty['cty_id'] != $uji['intezmeny_cty_id']) { $selected = ""; } else { $selected = "selected"; }
			    print "<option ".$selected." value='".$ivcty['cty_id']."'>".$ivcty['cty_name']."</option>";
																	}
			    print "</select>";
				print '<p><b>Szervezet felelõs vezetõ személy teljes neve :</b><input type="text" name="szervezet_felelos_szemely" size="40" maxlength="200" value="'.$uji['szervezet_felelos_szemely'].'"><b><br>
			Szervezet pontos megnevezése :</b><input type="text" name="szervezet_neve" size="40" maxlength="200" value="'.$uji['szervezet_neve'].'"><br>
			<b>Szervezet címe : </b>';
			$city_data = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());
				print "<select name='szervezet_cit_id' size='1'>";
					while($varos = mysql_fetch_array( $city_data )) { 
					if ($varos['cit_id'] != $uji['szervezet_cit_id']) { $selected = ""; } else { $selected = "selected"; }
			    print "<option ".$selected." value='".$varos['cit_id']."'>".$varos['cit_name']." (".$varos['cit_zip'].")</option>";
																	}
				print "</select>";
				print '<b> </b><input type="text" name="szervezet_cim" value="'.$uji['szervezet_cim'].'" size="20"><b> </b>';
				
				$cty_data = mysql_query("SELECT * FROM wsh_co_county ORDER BY cty_name ASC ") or die(mysql_error());
				print "<select name='szervezet_cty_id' size='1'>";
					while($vcty = mysql_fetch_array( $cty_data )) { 
					if ($vcty['cty_id'] != $uji['szervezet_cty_id']) { $selected = ""; } else { $selected = "selected"; }
			    print "<option ".$selected." value='".$vcty['cty_id']."'>".$vcty['cty_name']."</option>";
																	}
				echo '</select></p><p><b>Intézmény azonosító : '.$intezmeny_id.'</b><br>
				</p><p><input type="hidden" name="szervezet" value="modosit"><input type="submit" name="intezmeny" value="Szervezeti adatok frissítése"></p>
			</form><hr>';

			} else {

		    echo '
			<form name="intezmeny" method="post" action="ujfelhasznalo.php">
		    <h2>Szervezet / Intézmény pontos megnevezése</h2>
		    <p><b>Szervezet felelõs vezetõ személy teljes neve :</b><input type="text" name="szervezet_felelos_szemely" size="40" maxlength="200" value="'.$uji['szervezet_felelos_szemely'].'"><b><br>
			Szervezet pontos megnevezése :</b><input type="text" name="szervezet_neve" size="40" maxlength="200" value="'.$uji['szervezet_neve'].'"><br>
			<b>Szervezet címe : </b>';
		$city_data = mysql_query("SELECT * FROM wsh_co_city ORDER BY cit_name ASC ") or die(mysql_error());
			print "<select name='szervezet_cit_id' size='1'>";
				while($varos = mysql_fetch_array( $city_data )) { 
		    print "<option ".$selected." value='".$varos['cit_id']."'>".$varos['cit_name']." (".$varos['cit_zip'].")</option>";
																}
			print "</select>";
			print '<input type="text" name="szervezet_cim" value="'.$uji['szervezet_cim'].'" size="20">';
			
			$cty_data = mysql_query("SELECT * FROM wsh_co_county ORDER BY cty_name ASC ") or die(mysql_error());
			print "<select name='szervezet_cty_id' size='1'>";
				while($vcty = mysql_fetch_array( $cty_data )) { 
		    print "<option ".$selected." value='".$vcty['cty_id']."'>".$vcty['cty_name']."</option>";
																}
			echo '</select></p><p><b>Intézmény azonosító : '.$intezmeny_id.'</p>
			<p><input type="hidden" name="szervezet" value="uj"><input type="submit" name="intezmeny" value="Szervezeti adatok felvitele"></p>
		</form><hr>';
				}


} elseif (ISSET($_GET['ujfelhasznalomodositas'])) {

	if ($uj['aktiv'] > 0) $statusz = "<small><font color='green'>AKTÍV</font></small>";
	if ($uj['aktiv'] < 1) $statusz = "<small><font color='red'>INAKTÍV</font></small>";
	if (($uj['aktiv'] < 1) AND ($uj['torolt'] > 0)) $statusz = "<small><font color='red'>INAKTÍV | TÖRÖLT</font></small>";
	
				print "<p align='center'><div class='kimutatas'>";
				print "<h1>".$uj['username']." adatai:</h1>";
				print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i>";
				print "<p></p>";
				print "</div><p></p>";
				print "<p align='center'><div class='kimutatas'>";
	
			print "
			<br><b>Felhasználónév :</b> ".$uj['username']."
			<br><b>Jelszó :</b> ".$uj['password']."
			<br><b>Felhasználói szint :</b> ".$uj['szint']."
			<br><b>Státusz :</b> ".$statusz."
			<br><b>Szervezet neve :</b> ".$uji['szervezet_neve']."
			<br><b>Szervezet címe :</b> ".$szervezet_cime."
			<br><b>Intézmény azonosítója :</b> ".$uj['intezmeny_id']."
			<br><b>Utolsó módosítás dátuma :</b> ".$uj['frissites_datum'];
			print "</div><p></p>";
			print "<p class='noPrint'>".$vissza." | <a href=''><img align='absmiddle' title='".$uj['username']." törlési igénye!' src='kepek/p/cancel.png' border='0' width='24'></a> | ".$nyomtat." </p>";
			print "<hr>";
	
} else {


	
//		    echo '<h2>Összes felhasználó</h2>';

			$users_aktiv = mysql_query("SELECT * FROM `members` WHERE intezmeny_id = ".$intezmeny_id." AND username != 'USZSE' AND aktiv >'0' AND torolt != '1' ORDER BY username") or die(mysql_error());
			$users_inaktiv = mysql_query("SELECT * FROM `members` WHERE intezmeny_id = ".$intezmeny_id." AND username != 'USZSE' AND aktiv < '1' AND torolt < '1' ORDER BY username") or die(mysql_error());
			$users_inaktiv_torolt = mysql_query("SELECT * FROM `members` WHERE intezmeny_id = ".$intezmeny_id." AND username != 'USZSE' AND torolt > '0' ORDER BY username") or die(mysql_error());
			
			print "<p align='center'><div class='kimutatas'>";
			print "<h1>Felhasználók listája:</h1>";
			print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i>";
			print "<p></p>";
			print "</div><p></p>";
			print "<p align='center'><div class='kimutatas'>";
			
			while ($felhasznalolista = mysql_fetch_array($users_aktiv)) {
			
				if ($felhasznalolista['aktiv'] > 0) $statusz = "<small><font color='green'>AKTÍV</font></small>";
				if ($felhasznalolista['aktiv'] < 1) $statusz = "<small><font color='red'>INAKTÍV</font></small>";
				if (($felhasznalolista['aktiv'] < 1) AND ($felhasznalolista['torolt'] > 0)) $statusz = "<small><font color='black'>INAKTÍV | TÖRÖLT</font></small>";
			
			
			print '<a href="?ujfelhasznalomodositas&uid='.$felhasznalolista[id].'">'.$felhasznalolista[username].'</a> ['.$statusz.']';
			
			print "<br>";
																	 
																	}
print "<br>";

while ($felhasznalolista = mysql_fetch_array($users_inaktiv)) {
			
				if ($felhasznalolista['aktiv'] > 0) $statusz = "<small><font color='green'>AKTÍV</font></small>";
				if ($felhasznalolista['aktiv'] < 1) $statusz = "<small><font color='red'>INAKTÍV</font></small>";
				if (($felhasznalolista['aktiv'] < 1) AND ($felhasznalolista['torolt'] > 0)) $statusz = "<small><font color='black'>INAKTÍV | TÖRÖLT</font></small>";
			
			
			print '<a href="?ujfelhasznalomodositas&uid='.$felhasznalolista[id].'">'.$felhasznalolista[username].'</a> ['.$statusz.']';
			
			print "<br>";
																	 
																	}
print "<br>";

while ($felhasznalolista = mysql_fetch_array($users_inaktiv_torolt)) {
			
				if ($felhasznalolista['aktiv'] > 0) $statusz = "<small><font color='green'>AKTÍV</font></small>";
				if ($felhasznalolista['aktiv'] < 1) $statusz = "<small><font color='red'>INAKTÍV</font></small>";
				if (($felhasznalolista['aktiv'] < 1) AND ($felhasznalolista['torolt'] > 0)) $statusz = "<small><font color='black'>INAKTÍV | TÖRÖLT</font></small>";
			
			
			print '<a href="?ujfelhasznalomodositas&uid='.$felhasznalolista[id].'">'.$felhasznalolista[username].'</a> ['.$statusz.']';
			
			print "<br>";
																	 
																	}

 }

//			print "<hr>";
			print "</div><p></p>";
			print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
			

?><p align='left' class='noPrint'>
<a href="?ujfelhasznalo">Felhasználó hozzáadása</a> 
 | 
<a href="?intezmenyadatok">Intézmény adatok</a> 
 | 
<a href="?felhasznalok">Összes felhasználó</a>
<hr align='left' class='noPrint'></p>
<? include("footer.php"); ?>