<? 
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$letszam = $rows;

?>
