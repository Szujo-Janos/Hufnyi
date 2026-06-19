<?

for ($x = 0; $x <= 30; $x++) {


		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo = 'Rendõrkapitányság' AND kid = ".$x."");
		$query->execute();
		$query->store_result();
		$rk_k1 = $query->num_rows;
print "<p>".$x."<br>";
print "Zsaruk - ".$rk_k1;
print "<br>";


		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo = 'Közterület-felügyelet' AND kid = ".$x."");
		$query->execute();
		$query->store_result();
		$rk_kt1 = $query->num_rows;

print "Közterület - ".$rk_kt1;
print "<br>";

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo != 'Közterület-felügyelet' AND esetkezelo != 'Rendõrkapitányság' AND esetkezelo != 'ESZI ÉMH' AND esetkezelo != 'Polgárõrség' AND kid = ".$x."");
		$query->execute();
		$query->store_result();
		$rk_kto1 = $query->num_rows;

print "USZSE - ".$rk_kto1;
print "<br><br>";
print "Össz: ".($rk_k1+$rk_kt1+$rk_kto1);
print "</p>";


				}

for ($x = 0; $x <= 30; $x++) {

	

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo = 'Rendõrkapitányság' AND kid = ".$x."");
		$query->execute();
		$query->store_result();
		$rk_k1 = $query->num_rows;

	
		print "Zsaruk - ".$rk_k1;
		print "<br>";

				}

for ($x = 0; $x <= 30; $x++) {

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo = 'Közterület-felügyelet' AND kid = ".$x."");
		$query->execute();
		$query->store_result();
		$rk_kt1 = $query->num_rows;

print "Közterület - ".$rk_kt1;
print "<br>";
				}

for ($x = 0; $x <= 30; $x++) {

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo != 'Közterület-felügyelet' AND esetkezelo != 'Rendõrkapitányság' AND esetkezelo != 'ESZI ÉMH' AND esetkezelo != 'Polgárõrség' AND kid = ".$x."");
		$query->execute();
		$query->store_result();
		$rk_kto1 = $query->num_rows;

print "USZSE - ".$rk_kto1;
print "<br>";


				}


print "Nem azonosított<br>";


for ($x = 0; $x <= 30; $x++) {

	

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo = 'Rendõrkapitányság'  AND uid < 1");
		$query->execute();
		$query->store_result();
		$rk_k1 = $query->num_rows;

	
		print "Zsaruk - ".$rk_k1;
		print "<br>";

				}

for ($x = 0; $x <= 30; $x++) {

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo = 'Közterület-felügyelet' AND uid < 1");
		$query->execute();
		$query->store_result();
		$rk_kt1 = $query->num_rows;

print "Közterület - ".$rk_kt1;
print "<br>";
				}

for ($x = 0; $x <= 30; $x++) {

		$query = $mysqli->prepare("SELECT * FROM kozterulet_reszletek WHERE esetkezelo != 'Közterület-felügyelet' AND esetkezelo != 'Rendõrkapitányság' AND esetkezelo != 'ESZI ÉMH' AND esetkezelo != 'Polgárõrség' AND uid < 1");
		$query->execute();
		$query->store_result();
		$rk_kto1 = $query->num_rows;

print "USZSE - ".$rk_kto1;
print "<br>";


				}
?>