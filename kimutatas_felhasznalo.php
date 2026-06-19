<?  
	require("auth.php");
	require("inc.php");
	require("admin.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;

			if (ISSET($_SESSION['felhasznalonev'])) {
			$member = mysql_fetch_array(mysql_query("SELECT * FROM members WHERE username = '".$esetkezelo."' LIMIT 1")) or die(mysql_error());
			$szint = $member['szint'];
			}

if (ISSET($_GET['honap'])) { 
$honap = "AND month(frissites_datum) = ".$_GET['honap']."";
$rata_idoszak = "A havi";
}
if (ISSET($_GET['ev'])) {
$ev = "AND year(frissites_datum) = ".$_GET['ev']."";
$rata_idoszak = "Az éves";
}

print "<p align='center'><div class='kimutatas'>";	
//if ($szint==9) {
print "<h1>Havi aktivitási táblázat</h1>";
$sq = 1;
if (!ISSET($_GET['ki'])) {

		$lista_sql = "SELECT * FROM members WHERE aktiv =1 AND szint <9 ORDER BY username ASC";
		$lista_query = mysql_query($lista_sql) or die(mysql_error());
		//$lista = mysql_fetch_array($lista_query);
//		print "Névsor";
		while($lista = mysql_fetch_array($lista_query)) {
		print $sq++.". <a href='kimutatas_felhasznalo.php?ki=".$lista['id']."'>".$lista['username']."</a><br>";
																				}
																} elseif (!ISSET($_GET['honap'])) { 
		$xlista_sql =mysql_query( "SELECT * FROM members WHERE id = ".$_GET['ki']."");
		$xlista = mysql_fetch_array($xlista_sql);
		

print  "<form name='form1'><p><input type='text' name='ev' size='4' value='".date('Y')."'> <input type='text' name='honap' size='2' value='".date('m')."'> melyik hónap érdekel? <input type='submit' name='keres' value='ok'><input type='hidden' name='ki' value='".$_GET['ki']."'></p></form>";

} elseif (ISSET($_GET['honap'])) { 

$xlista_sql =mysql_query( "SELECT * FROM members WHERE id = ".$_GET['ki']."");
$xlista = mysql_fetch_array($xlista_sql);
print "<p><b>".$xlista['username']."</b> részletes <b>".$_GET['ev'].".".$_GET['honap'].". havi</b> kimutatása a vele közremûködött ügyfelekkel szolgáltatás szerint.</p>";

		/// Nappali melegedõ
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aaaaaaa = $rows;
				
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=3 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$eeeeeee = $rows;
		
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=3 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$fffffff = $rows;
		print "Nappali melegedõ: <b>".$aaaaaaa."</b> fõ | Esetkezelés: <b>".$eeeeeee."</b> db| Feljegyzés: <b>".$fffffff."</b> db<br>";
		
		
		/// Idõszakos
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aaaaaa = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=4 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$eeeeee = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=4 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$ffffff = $rows;
		print "Idõszakos férõhely: <b>".$aaaaaa."</b> fõ | Esetkezelés: <b>".$eeeeee."</b> db| Feljegyzés: <b>".$ffffff."</b> db<br>";
		
		/// Ügyfélfogadás
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aaaaa = $rows;
				
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=2 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$eeeee = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=2 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$fffff = $rows;
		print "Ügyfélfogadás: <b>".$aaaaa."</b> fõ | Esetkezelés: <b>".$eeeee."</b> db| Feljegyzés: <b>".$fffff."</b> db<br>";
		
		/// gondozo_1
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aaaa = $rows;
				
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=5 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$eeee = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=5 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$ffff = $rows;
		print "Utcai szociális munka szolgálat 1: <b>".$aaaa."</b> fõ | Esetkezelés: <b>".$eeee."</b> db| Feljegyzés: <b>".$ffff."</b> db<br>";
		
		/// gondozo_2
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aaa = $rows;
		
					$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=6 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$eee = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=6 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$fff = $rows;
		print "Utcai szociális munka szolgálat 2: <b>".$aaa."</b> fõ | Esetkezelés: <b>".$eee."</b> db| Feljegyzés: <b>".$fff."</b> db<br>";
		
		/// gondozo_3
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aa = $rows;
		
					$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=7 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$ee = $rows;
		
					$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=7 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$ff = $rows;
		print "Utcai szociális munka szolgálat 3: <b>".$aa."</b> fõ | Esetkezelés: <b>".$ee."</b> db| Feljegyzés: <b>".$ff."</b> db<br>";
		
		/// NMunkaügy
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap." ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$a = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=9 ".$ev." ".$honap." ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$e = $rows;
		
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=9 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$f = $rows;
		print "Munkavállalási tanácsadás: <b>".$a."</b> fõ | Esetkezelés: <b>".$e."</b> db| Feljegyzés: <b>".$f."</b> db<br>";
		
		///Krízis
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM krizisugyelet WHERE esetkezelo = '".$xlista['username']."' AND beallitva=1 ".$ev." ".$honap." ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$aaaaaaaa = $rows;
		
				$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=10 ".$ev." ".$honap." ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$eeeeeeee = $rows;
		
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM feljegyzes WHERE esetkezelo = '".$xlista['username']."' AND adatbazis=10 ".$ev." ".$honap."  ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$ffffffff = $rows;
		print "Krízisügyelet: <b>".$aaaaaaaa."</b> fõ | Esetkezelés: <b>".$eeeeeeee."</b> db| Feljegyzés: <b>".$ffffffff."</b> db<br>";
		
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM szuksegletfelmeres WHERE esetkezelo = '".$xlista['username']."'");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$szuk = $rows;
		print "Kitöltött szükségletfelmérés: <b>".$szuk."</b> db <a class='noPrint' href='szuksegletfelmeres_kimutatas.php'> ->> Összes megtekintése</a><br>";
		
		
		
			// összegzés
	
		$ossz = $a+$aa+$aaa+$aaaa+$aaaaa+$aaaaaa+$aaaaaaa+$aaaaaaaa;
		$ossz_e = $e+$ee+$eee+$eeee+$eeeee+$eeeeee+$eeeeeee+$eeeeeeee;
		$ossz_f = $f+$ff+$fff+$ffff+$fffff+$ffffff+$fffffff+$ffffffff;
		
		if ($ossz == 0) { 
		
		print "</p><p><b>".$xlista['username']."</b> a vizsgált idõszakban <i>(".$honev.")</i> <b>egy ügyféllel sem</b> találkozott. ".$rata_idoszak." aktivitási ráta így <b>0%</b>-on áll.</p>";
		} else {
		print "</p><p><b>".$xlista['username']."</b> a vizsgált idõszakban <i>(".$honev.")</i> összesen <b>".$ossz." alkalommal</b> találkozott ügyféllel és ebbõl <b>".$ossz_e." db</b> esetkezelés,  <b>".$ossz_f." db</b> feljegyzés született. A havi aktivitási ráta így <b>".round(($ossz_e/$ossz*100),2)."%</b>-on áll.</p>";
		}
		print "</p><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával készült.</i><p></p></div>";
		print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
					 ?>
				<div class='kimutatas_no'><b>Kimutatás részletezése: </b><a href="#" rel="toggle[rabbit]" class="noPrint" data-openimage="kepek/k/minus.png" data-closedimage="kepek/k/plus.png"><img src="kepek/k/plus.png" border="0" / align="absmiddle"></a><a href="javascript:animatedcollapse.hide('rabbit')"></a> <p></p>
<div id="rabbit"><table border="0" width="100%"><tr>
	<?  	
			$nappali_melegedo_sql = mysql_query("SELECT * FROM reszletek WHERE esetkezelo = '".$xlista['username']."'  AND kesz = 1 ".$ev." ".$honap." ORDER BY adatbazis");
			
//			print "<h2>Nappali melegedõ</h2>";
			$i = 0;
			while($nappali_melegedo = mysql_fetch_array( $nappali_melegedo_sql )) {
			$augyfelnev_sql =  mysql_query("SELECT * FROM hufnyi WHERE id = ".$nappali_melegedo['id']."");
			$augyfelnev = mysql_fetch_array($augyfelnev_sql);
			/*
			$esetkezeles_sql = mysql_query("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."'  AND id = '".$augyfelnev['id']."'  beallitva = 1 ".$honap." ORDER BY adatbazis");
			*/
			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$xlista['username']."'  AND id = '".$augyfelnev['id']."' ".$ev." ".$honap." ");
		$query->execute();
		$query->store_result();
		$rows = $query->num_rows;
		$esetkezeles = $rows;
			
			if ($nappali_melegedo['adatbazis'] == 1) $szolg = "Teajárat 1";
			if ($nappali_melegedo['adatbazis'] == 2) $szolg = "Ügyfélfogadás";
			if ($nappali_melegedo['adatbazis'] == 3) $szolg = "Nappali melegedõ";
			if ($nappali_melegedo['adatbazis'] == 4) $szolg = "Idõszakos férõhely";
			if ($nappali_melegedo['adatbazis'] == 5) $szolg = "Utcai szolgálat 1";
			if ($nappali_melegedo['adatbazis'] == 6) $szolg = "Utcai szolgálat 2";
			if ($nappali_melegedo['adatbazis'] == 7) $szolg = "Utcai szolgálat 3";
			if ($nappali_melegedo['adatbazis'] == 8) $szolg = "Teajárat 2";
			if ($nappali_melegedo['adatbazis'] == 9) $szolg = "Munkaügyi tanácsadás";
			if ($nappali_melegedo['adatbazis'] == 10) $szolg = "Krízisügyelet";
			$tajszam = $augyfelnev['tajszam'];
			if (empty($augyfelnev['tajszam'])) { $augyfelnev['tajszam'] = "<font color=red>N/A</font>";
			} elseif ((strlen($augyfelnev['tajszam'])<9) OR ($augyfelnev['tajszam']==='123456789')) { $augyfelnev['tajszam']= "<font color=red>HIBÁS TAJ</font>";
//			$tajszam = $augyfelnev['tajszam'];
			} else { $augyfelnev['tajszam'] = substr($augyfelnev['tajszam'],0,3)."***".substr($augyfelnev['tajszam'],6,9);
			}
				$i ++;
   				if ($i<=6)
   				{
		print "<td width='15%'><a title='Ügyfél: ".$augyfelnev['vezeteknev']." ".$augyfelnev['keresztnev']."\nTAJ szám: ".$tajszam."'><div>Ügyfél azonosító: <b>USZ/".$nappali_melegedo['id']."</b><br>";
		print "Megjelent: <b>".$nappali_melegedo['frissites_datum']."</b><br>";
		print "TAJ száma: <b>".$augyfelnev['tajszam']."</b><br>";
		print "Szolg.: <i>".$szolg."</i><br>";
		print "Ügyfél neve: <b>".substr($augyfelnev['vezeteknev'],0, 3)."** ".substr($augyfelnev['keresztnev'],0, 3)."**</b><br>";
		print "Esetkezelés: <b>".$esetkezeles." db</b><br>";
		print "----------------------------</div></td></a>";
						} else {
		echo '</tr><tr>';
		print "<td width='15%'><a title='Ügyfél: ".$augyfelnev['vezeteknev']." ".$augyfelnev['keresztnev']."\nTAJ szám: ".$tajszam."'><div>Ügyfél azonosító: <b>USZ/".$nappali_melegedo['id']."</b><br>";
		print "Megjelent: <b>".$nappali_melegedo['frissites_datum']."</b><br>";
		print "TAJ száma: <b>".$augyfelnev['tajszam']."</b><br>";
		print "Szolg.: <i>".$szolg."</i><br>";
		print "Ügyfél neve: <b>".substr($augyfelnev['vezeteknev'],0, 3)."** ".substr($augyfelnev['keresztnev'],0, 3)."**</b><br>";
		print "Esetkezelés: <b>".$esetkezeles." db</b><br>";
		print "----------------------------</div></td></a>";
		$i = 1;
																																} }
		echo '</tr></table>';
		print "</div></div></font>";
		print "<p></p>";
//		print "</p><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával készült.</i><p></p>";
//print "</p><a href='kimutatas_felhasznalo.php'>Vissza</a>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
		} else {
header("Location: kimutatas_felhasznalo.php");
}
//} else { 
//print"<p align='center'><h2>Nem vagy jogosult megtekinteni ezt az oldalt.</h2></p>";
//}

print "</div><p></p>";

 include("footer.php"); ?>