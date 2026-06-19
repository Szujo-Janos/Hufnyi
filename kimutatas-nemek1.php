<? 
	require("auth.php");
	require("inc.php");

echo $header;
echo $bar;


$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szolgalat=1 AND neme='no'");
$query->execute();
$query->store_result();
$no_1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szolgalat=2 AND neme='no'");
$query->execute();
$query->store_result();
$no_2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szolgalat=3 AND neme='no'");
$query->execute();
$query->store_result();
$no_3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szolgalat=1 AND neme='ferfi'");
$query->execute();
$query->store_result();
$ferfi_1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szolgalat=2 AND neme='ferfi'");
$query->execute();
$query->store_result();
$ferfi_2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE szolgalat=3 AND neme='ferfi'");
$query->execute();
$query->store_result();
$ferfi_3 = $query->num_rows;


print "<p align='center'><div class='kimutatas'>";
print "<h1>Nemek alakulása szolgálatok szerint:</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i>";
print "<p></p>";
print "<b>Nõk</b> száma az 1-2-3-as szolgálatokban: <b>".$no_1." | ".$no_2." | ".$no_3."</b>";
print "<br>";
print "<b>Férfiak</b> száma az 1-2-3-as szolgálatokban: <b>".$ferfi_1." | ".$ferfi_2." | ".$ferfi_3."</b>";
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
?>