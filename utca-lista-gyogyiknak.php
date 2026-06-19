<? 
	require("auth.php");
	require("inc.php");


if (($_GET[adatbazis]) == 1) {
    $csere = "teajarat";
	$szolg = "Teajárat";
	$reszletek = "teajarat-tablazat.php";
} elseif (($_GET[adatbazis]) == 2) {
    $csere = "ugyfelfogadas";
	$szolg = "Ügyfélfogadás";
	$reszletek = "teajarat-tablazat.php";
} elseif (($_GET[adatbazis]) == 3) {
    $csere = "nappali_melegedo";
	$szolg = "Nappali melegedõ";
	$reszletek = "nappali-tablazat.php";
} elseif (($_GET[adatbazis]) == 4) {
    $csere = "idoszakos";
	$szolg = "Idõszakos";
	$reszletek = "idoszakos-tablazat.php";
} elseif (($_GET[adatbazis]) == 5) {
    $csere = "gondozo_1";
	$szolg = "Utcai szociális munka szolgálat 1";
	$reszletek = "gondozo-1-tablazat.php";
} elseif (($_GET[adatbazis]) == 6) {
    $csere = "gondozo_2";
	$szolg = "Utcai szociális munka szolgálat 2";
	$reszletek = "gondozo-2-tablazat.php";
} elseif (($_GET[adatbazis]) == 7) {
    $csere = "gondozo_3";
	$harmas = 'AND nap ='.$code;
	$szolg = "Utcai szociális munka szolgálat 3";
	$reszletek = "gondozo-3-tablazat.php";
} elseif (($_GET[adatbazis]) == 8) {
    $csere = "teajarat_2";
	$szolg = "Teajárat 2";
	$reszletek = "gondozo-4-tablazat.php";
}
	

	
///  kezdés gyogyiknak
	
function Tea() {
	
	require("auth.php");
	require("inc.php");
	
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								} 
								
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND tea = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
				
	
												}
						}
///
						
function Vitamin() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND vitamin = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
					
	
												}
						}				
///
function Takaro() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND takaro = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
				
	
												}
						}
///
function Alafekvo() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND alafekvo = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}	
	
												}
						}
///
function Ruhapotlas() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND ruhapotlas = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
				
	
												}
						}
///
function Gyogyszer() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND gyogyszer = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}	
	
												}
						}
///
function SegitoKapcsolat() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND segito_kapcsolat = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
				
	
												}
						}
///
function Elsosegely() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND elsosegely = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
				
	
												}
						}
///
function Informacio() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND informacio = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
				
	
												}
						}
function Esetkezeles() {
	
	require("auth.php");
	require("inc.php");
	
	$ma = date('Y-m-d');

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."'");
		
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	
print $teaosszx;

				
	
											
						}
////
function KrizisIntervencio() {
	
	require("auth.php");
	require("inc.php");
	if (($_GET[adatbazis]) == 7) {
	$harmas = 'AND nap ='.$code; 
								}
//	$ma = '2013-06-05';
	$ma = date('Y-m-d');
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());

while($varos = mysql_fetch_assoc( $city_data )) { 
	
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
		
		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM reszletek WHERE adatbazis = '".$_GET[adatbazis]."' AND frissites_datum = '".$ma."' AND krizisintervencio = 'igen' AND helyszin = '".$varos['hid']."'");
		$query->execute();
		$query->store_result();
		$teaosszx = $query->num_rows;
		
	if (($_GET[adatbazis]) == 7) {
print $varos['helyszin']." ( ".$varosx['cit_name']." ) --> ".$teaosszx."";
print "\n";
								} else {
print $varos['helyszin']." --> ".$teaosszx."";
print "\n";
										}
	
												}
						}

?>