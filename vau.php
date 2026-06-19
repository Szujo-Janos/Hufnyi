<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	
print "<div class='kimutatas_no'>";
print "<h1>Ügyfél statisztika elérés helye szerint</h1><i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával készült.</i></div>";
print "<div class='kimutatas_no'>";

$mam = date('Y');


							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE miota_hajlektalan between '2013' AND '2014'");
							$query->execute();
							$query->store_result();
							$letszam = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE neme != 'no' AND miota_hajlektalan between '2013' AND '2014'");
								$query->execute();
								$query->store_result();
								$letszam_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE miota_hajlektalan between '2009' AND '2012'");
							$query->execute();
							$query->store_result();
							$letszam1 = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE neme != 'no' AND miota_hajlektalan between '2009' AND '2012'");
								$query->execute();
								$query->store_result();
								$letszam1_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE miota_hajlektalan between '2004' AND '2008'");
							$query->execute();
							$query->store_result();
							$letszam2 = $query->num_rows;
							mysqli_close($mysqli);
														
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE neme != 'no' AND miota_hajlektalan between '2004' AND '2008'");
								$query->execute();
								$query->store_result();
								$letszam2_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE miota_hajlektalan < '2004'");
							$query->execute();
							$query->store_result();
							$letszam3 = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE neme != 'no' AND miota_hajlektalan < '2004'");
								$query->execute();
								$query->store_result();
								$letszam3_ferfi = $query->num_rows;
								mysqli_close($mysqli);
	
	$ossz = $letszam+$letszam1+$letszam2+$letszam3;
	$ossz_ferfi = $letszam_ferfi+$letszam1_ferfi+$letszam2_ferfi+$letszam3_ferfi;					
		
	print "<h2>Összes ügyfél</h2>";						
	print "<p>Kevesebb, mint 1 éve hajléktalanként él az összes ügyfélbõl <b>".$letszam."</b> fõ, ebbõl férfi <b>".$letszam_ferfi."</b> fõ</p>";
	print "<p>Több mint 2 éve (de kevesebb, mint öt éve)2009-2012 között hajléktalan az összes ügyfélbõl <b>".$letszam1."</b> fõ, ebbõl férfi <b>".$letszam1_ferfi."</b> fõ</p>";
	print "<p>Több mint öt éve (de kevesebb, mint tíz éve) 2004-2009 hajléktalan az összes ügyfélbõl <b>".$letszam2."</b> fõ, ebbõl férfi <b>".$letszam2_ferfi."</b> fõ</p>";
	print "<p>Több mint tíz éve 2004 elõtt hajléktalan az összes ügyfélbõl <b>".$letszam3."</b> fõ, ebbõl férfi <b>".$letszam3_ferfi."</b> fõ</p>";
	print "<p>Összesen: <b>".$ossz."</b> fõ, ebbõl férfi <b>".$ossz_ferfi."</b> fõ</p>";
	
	
	
	///// Szállós
	
	
	print "<h2>Szállón élõk</h2>";
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND miota_hajlektalan between '2013' AND '2014'");
							$query->execute();
							$query->store_result();
							$letszamx = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND neme != 'no' AND miota_hajlektalan between '2013' AND '2014'");
								$query->execute();
								$query->store_result();
								$letszamx_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND miota_hajlektalan between '2009' AND '2012'");
							$query->execute();
							$query->store_result();
							$letszam1x = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND neme != 'no' AND miota_hajlektalan between '2009' AND '2012'");
								$query->execute();
								$query->store_result();
								$letszam1x_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND miota_hajlektalan between '2004' AND '2008'");
							$query->execute();
							$query->store_result();
							$letszam2x = $query->num_rows;
							mysqli_close($mysqli);
														
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND neme != 'no' AND miota_hajlektalan between '2004' AND '2008'");
								$query->execute();
								$query->store_result();
								$letszam2x_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND miota_hajlektalan < '2004'");
							$query->execute();
							$query->store_result();
							$letszam3x = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '1' AND neme != 'no' AND miota_hajlektalan < '2004'");
								$query->execute();
								$query->store_result();
								$letszam3x_ferfi = $query->num_rows;
								mysqli_close($mysqli);
	
	$osszx = $letszamx+$letszam1x+$letszam2x+$letszam3x;
	$osszx_ferfi = $letszamx_ferfi+$letszam1x_ferfi+$letszam2x_ferfi+$letszam3x_ferfi;					
							
	print "<p>Kevesebb, mint 1 éve hajléktalanként él az összes ügyfélbõl <b>".$letszamx."</b> fõ, ebbõl férfi <b>".$letszamx_ferfi."</b> fõ</p>";
	print "<p>Több mint 2 éve (de kevesebb, mint öt éve)2009-2012 között hajléktalan az összes ügyfélbõl <b>".$letszam1x."</b> fõ, ebbõl férfi <b>".$letszam1x_ferfi."</b> fõ</p>";
	print "<p>Több mint öt éve (de kevesebb, mint tíz éve) 2004-2009 hajléktalan az összes ügyfélbõl <b>".$letszam2x."</b> fõ, ebbõl férfi <b>".$letszam2x_ferfi."</b> fõ</p>";
	print "<p>Több mint tíz éve 2004 elõtt hajléktalan az összes ügyfélbõl <b>".$letszam3x."</b> fõ, ebbõl férfi <b>".$letszam3x_ferfi."</b> fõ</p>";
	print "<p>Összesen: <b>".$osszx."</b> fõ, ebbõl férfi <b>".$osszx_ferfi."</b> fõ</p>";
	
	print "<h2>Utcán, közterületen élõk</h2>";
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND miota_hajlektalan between '2013' AND '2014'");
							$query->execute();
							$query->store_result();
							$letszamxy = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND neme != 'no' AND miota_hajlektalan between '2013' AND '2014'");
								$query->execute();
								$query->store_result();
								$letszamxy_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND miota_hajlektalan between '2009' AND '2012'");
							$query->execute();
							$query->store_result();
							$letszam1xy = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND neme != 'no' AND miota_hajlektalan between '2009' AND '2012'");
								$query->execute();
								$query->store_result();
								$letszam1xy_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND miota_hajlektalan between '2004' AND '2008'");
							$query->execute();
							$query->store_result();
							$letszam2xy = $query->num_rows;
							mysqli_close($mysqli);
														
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND neme != 'no' AND miota_hajlektalan between '2004' AND '2008'");
								$query->execute();
								$query->store_result();
								$letszam2xy_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND miota_hajlektalan < '2004'");
							$query->execute();
							$query->store_result();
							$letszam3xy = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '4' AND neme != 'no' AND miota_hajlektalan < '2004'");
								$query->execute();
								$query->store_result();
								$letszam3xy_ferfi = $query->num_rows;
								mysqli_close($mysqli);
	
	$osszxy = $letszamxy+$letszam1xy+$letszam2xy+$letszam3xy;
	$osszxy_ferfi = $letszamxy_ferfi+$letszam1xy_ferfi+$letszam2xy_ferfi+$letszam3xy_ferfi;					
							
	print "<p>Kevesebb, mint 1 éve hajléktalanként él az összes ügyfélbõl <b>".$letszamxy."</b> fõ, ebbõl férfi <b>".$letszamxy_ferfi."</b> fõ</p>";
	print "<p>Több mint 2 éve (de kevesebb, mint öt éve)2009-2012 között hajléktalan az összes ügyfélbõl <b>".$letszam1xy."</b> fõ, ebbõl férfi <b>".$letszam1xy_ferfi."</b> fõ</p>";
	print "<p>Több mint öt éve (de kevesebb, mint tíz éve) 2004-2009 hajléktalan az összes ügyfélbõl <b>".$letszam2xy."</b> fõ, ebbõl férfi <b>".$letszam2xy_ferfi."</b> fõ</p>";
	print "<p>Több mint tíz éve 2004 elõtt hajléktalan az összes ügyfélbõl <b>".$letszam3xy."</b> fõ, ebbõl férfi <b>".$letszam3xy_ferfi."</b> fõ</p>";
	print "<p>Összesen: <b>".$osszxy."</b> fõ, ebbõl férfi <b>".$osszxy_ferfi."</b> fõ</p>";
	
	print "<h2>Kiskertben élõk</h2>";
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND miota_hajlektalan between '2013' AND '2014'");
							$query->execute();
							$query->store_result();
							$letszamxyz = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND neme != 'no' AND miota_hajlektalan between '2013' AND '2014'");
								$query->execute();
								$query->store_result();
								$letszamxyz_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND miota_hajlektalan between '2009' AND '2012'");
							$query->execute();
							$query->store_result();
							$letszam1xyz = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND neme != 'no' AND miota_hajlektalan between '2009' AND '2012'");
								$query->execute();
								$query->store_result();
								$letszam1xyz_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND miota_hajlektalan between '2004' AND '2008'");
							$query->execute();
							$query->store_result();
							$letszam2xyz = $query->num_rows;
							mysqli_close($mysqli);
														
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND neme != 'no' AND miota_hajlektalan between '2004' AND '2008'");
								$query->execute();
								$query->store_result();
								$letszam2xyz_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND miota_hajlektalan < '2004'");
							$query->execute();
							$query->store_result();
							$letszam3xyz = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '3' AND neme != 'no' AND miota_hajlektalan < '2004'");
								$query->execute();
								$query->store_result();
								$letszam3xyz_ferfi = $query->num_rows;
								mysqli_close($mysqli);
	
	$osszxyz = $letszamxyz+$letszam1xyz+$letszam2xyz+$letszam3xyz;
	$osszxyz_ferfi = $letszamxyz_ferfi+$letszam1xyz_ferfi+$letszam2xyz_ferfi+$letszam3xyz_ferfi;					
							
	print "<p>Kevesebb, mint 1 éve hajléktalanként él az összes ügyfélbõl <b>".$letszamxyz."</b> fõ, ebbõl férfi <b>".$letszamxyz_ferfi."</b> fõ</p>";
	print "<p>Több mint 2 éve (de kevesebb, mint öt éve)2009-2012 között hajléktalan az összes ügyfélbõl <b>".$letszam1xyz."</b> fõ, ebbõl férfi <b>".$letszam1xyz_ferfi."</b> fõ</p>";
	print "<p>Több mint öt éve (de kevesebb, mint tíz éve) 2004-2009 hajléktalan az összes ügyfélbõl <b>".$letszam2xyz."</b> fõ, ebbõl férfi <b>".$letszam2xyz_ferfi."</b> fõ</p>";
	print "<p>Több mint tíz éve 2004 elõtt hajléktalan az összes ügyfélbõl <b>".$letszam3xyz."</b> fõ, ebbõl férfi <b>".$letszam3xyz_ferfi."</b> fõ</p>";
	print "<p>Összesen: <b>".$osszxyz."</b> fõ, ebbõl férfi <b>".$osszxyz_ferfi."</b> fõ</p>";
	
	print "<h2>Idõszakos férõhelyen élõk</h2>";
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND miota_hajlektalan between '2013' AND '2014'");
							$query->execute();
							$query->store_result();
							$letszamxyzq = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND neme != 'no' AND miota_hajlektalan between '2013' AND '2014'");
								$query->execute();
								$query->store_result();
								$letszamxyzq_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND miota_hajlektalan between '2009' AND '2012'");
							$query->execute();
							$query->store_result();
							$letszam1xyzq = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND neme != 'no' AND miota_hajlektalan between '2009' AND '2012'");
								$query->execute();
								$query->store_result();
								$letszam1xyzq_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND miota_hajlektalan between '2004' AND '2008'");
							$query->execute();
							$query->store_result();
							$letszam2xyzq = $query->num_rows;
							mysqli_close($mysqli);
														
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND neme != 'no' AND miota_hajlektalan between '2004' AND '2008'");
								$query->execute();
								$query->store_result();
								$letszam2xyzq_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND miota_hajlektalan < '2004'");
							$query->execute();
							$query->store_result();
							$letszam3xyzq = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '2' AND neme != 'no' AND miota_hajlektalan < '2004'");
								$query->execute();
								$query->store_result();
								$letszam3xyzq_ferfi = $query->num_rows;
								mysqli_close($mysqli);
	
	$osszxyzq = $letszamxyzq+$letszam1xyzq+$letszam2xyzq+$letszam3xyzq;
	$osszxyzq_ferfi = $letszamxyzq_ferfi+$letszam1xyzq_ferfi+$letszam2xyzq_ferfi+$letszam3xyzq_ferfi;					
							
	print "<p>Kevesebb, mint 1 éve hajléktalanként él az összes ügyfélbõl <b>".$letszamxyzq."</b> fõ, ebbõl férfi <b>".$letszamxyzq_ferfi."</b> fõ</p>";
	print "<p>Több mint 2 éve (de kevesebb, mint öt éve)2009-2012 között hajléktalan az összes ügyfélbõl <b>".$letszam1xyzq."</b> fõ, ebbõl férfi <b>".$letszam1xyzq_ferfi."</b> fõ</p>";
	print "<p>Több mint öt éve (de kevesebb, mint tíz éve) 2004-2009 hajléktalan az összes ügyfélbõl <b>".$letszam2xyzq."</b> fõ, ebbõl férfi <b>".$letszam2xyzq_ferfi."</b> fõ</p>";
	print "<p>Több mint tíz éve 2004 elõtt hajléktalan az összes ügyfélbõl <b>".$letszam3xyzq."</b> fõ, ebbõl férfi <b>".$letszam3xyzq_ferfi."</b> fõ</p>";
	print "<p>Összesen: <b>".$osszxyzq."</b> fõ, ebbõl férfi <b>".$osszxyzq_ferfi."</b> fõ</p>";
	
	print "<h2>Lakásban élõk</h2>";
	$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND miota_hajlektalan between '2013' AND '2014'");
							$query->execute();
							$query->store_result();
							$letszamxyzqx = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND neme != 'no' AND miota_hajlektalan between '2013' AND '2014'");
								$query->execute();
								$query->store_result();
								$letszamxyzqx_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND miota_hajlektalan between '2009' AND '2012'");
							$query->execute();
							$query->store_result();
							$letszam1xyzqx = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND neme != 'no' AND miota_hajlektalan between '2009' AND '2012'");
								$query->execute();
								$query->store_result();
								$letszam1xyzqx_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND miota_hajlektalan between '2004' AND '2008'");
							$query->execute();
							$query->store_result();
							$letszam2xyzqx = $query->num_rows;
							mysqli_close($mysqli);
														
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND neme != 'no' AND miota_hajlektalan between '2004' AND '2008'");
								$query->execute();
								$query->store_result();
								$letszam2xyzqx_ferfi = $query->num_rows;
								mysqli_close($mysqli);
							
							$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
							$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND miota_hajlektalan < '2004'");
							$query->execute();
							$query->store_result();
							$letszam3xyzqx = $query->num_rows;
							mysqli_close($mysqli);
							
								$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
								$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE tartozkodasi_helye = '5' AND neme != 'no' AND miota_hajlektalan < '2004'");
								$query->execute();
								$query->store_result();
								$letszam3xyzqx_ferfi = $query->num_rows;
								mysqli_close($mysqli);
	
	$osszxyzqx = $letszamxyzqx+$letszam1xyzqx+$letszam2xyzqx+$letszam3xyzqx;
	$osszxyzqx_ferfi = $letszamxyzqx_ferfi+$letszam1xyzqx_ferfi+$letszam2xyzqx_ferfi+$letszam3xyzqx_ferfi;					
							
	print "<p>Kevesebb, mint 1 éve hajléktalanként él az összes ügyfélbõl <b>".$letszamxyzqx."</b> fõ, ebbõl férfi <b>".$letszamxyzqx_ferfi."</b> fõ</p>";
	print "<p>Több mint 2 éve (de kevesebb, mint öt éve)2009-2012 között hajléktalan az összes ügyfélbõl <b>".$letszam1xyzqx."</b> fõ, ebbõl férfi <b>".$letszam1xyzqx_ferfi."</b> fõ</p>";
	print "<p>Több mint öt éve (de kevesebb, mint tíz éve) 2004-2009 hajléktalan az összes ügyfélbõl <b>".$letszam2xyzq."</b> fõ, ebbõl férfi <b>".$letszam2xyzqx_ferfi."</b> fõ</p>";
	print "<p>Több mint tíz éve 2004 elõtt hajléktalan az összes ügyfélbõl <b>".$letszam3xyzqx."</b> fõ, ebbõl férfi <b>".$letszam3xyzqx_ferfi."</b> fõ</p>";
	print "<p>Összesen: <b>".$osszxyzqx."</b> fõ, ebbõl férfi <b>".$osszxyzqx_ferfi."</b> fõ</p>";
	
	print "</div>";
	print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat."</p>";
	
	
		
	include("footer.php");
?>