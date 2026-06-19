<? 
	require("auth.php");
	require("inc.php");

echo $header;
echo $bar;


$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE tisztalkodas = 'igen' AND adatbazis = 3 AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$tisztalkodas = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE mosas = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$mosas = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE melegites = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$melegites = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE ugyintezes = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$ugyintezes = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE szocialis = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$szocialis = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE ruhapotlas = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$ruhapotlas = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE postacim = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$postacim = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE csomagmegorzes = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$csomagmegorzes = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE egyeb = 'igen' AND adatbazis = 3  AND year(frissites_datum)= '".$_GET['ev']."' ");
$query->execute();
$query->store_result();
$egyeb = $query->num_rows;

print "<p align='center'><div class='kimutatas'>";
print "<h1>Nappali melegedõs szolgáltatások igénybevétele ( 2014-es év ):</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i>";
print "<p></p>";
print "<b>Tisztálkodás</b> száma: <b>".$tisztalkodas."</b><br>";
print "<b>Mosás</b> száma: <b>".$mosas."</b><br>";
print "<b>Melegítés</b> száma: <b>".$melegites."</b><br>";
print "<b>Ügyintézés</b> száma: <b>".$ugyintezes."</b><br>";
print "<b>Szociális mentális</b> száma: <b>".$szocialis."</b><br>";
print "<b>Ruhapótlás</b> száma: <b>".$ruhapotlas."</b><br>";
print "<b>Postacím</b> száma: <b>".$postacim."</b><br>";
print "<b>Csomagmegõrzés</b> száma: <b>".$csomagmegorzes."</b><br>";
print "<b>Egyéb</b> száma: <b>".$egyeb."</b><br>";

print "<br>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
?>