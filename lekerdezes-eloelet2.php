<p><b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND month(frissites_datum) = '2' AND beallitva = '1' AND year(frissites_datum) = '2012'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
echo $rows;

?></b></p>
<p><b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
echo $rows;
?></b></p>
<p><b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rowsa = $query->num_rows;
echo $rows + $rowsa;
?></b></p>
<p><b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
echo $rows;
?></b></p>
<p><b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rows2 = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]."");
$query->execute();
$query->store_result();
$rows3 = $query->num_rows;
echo $rows + $rows2 + $rows3;
?></b></p>