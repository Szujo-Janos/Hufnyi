<?php

require_once ('jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_line.php');

include ("kapcsolat.php");

$sql = "SELECT * FROM hufnyi WHERE id = '".$_GET[id]."'";
$result = mysql_query($sql);
$hufnyi = mysql_fetch_array($result) or die( "Could not open 1");

/// nappali melegedõ
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND month(frissites_datum) = '1' AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]."");
$query->execute();
$query->store_result();
$a1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND month(frissites_datum) = '2' AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]."");
$query->execute();
$query->store_result();
$a2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM nappali_melegedo WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$a12 = $query->num_rows;

/// idõszakos
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM idoszakos WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$b12 = $query->num_rows;

/// ügyfélfogadás
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM ugyfelfogadas WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$c12 = $query->num_rows;

///// teajárat

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$ddd12 = $query->num_rows;

///// teajárat régi

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");

$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1'");
$query->execute();
$query->store_result();
$dddd1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2'");
$query->execute();
$query->store_result();
$dddd2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3'");
$query->execute();
$query->store_result();
$dddd3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4'");
$query->execute();
$query->store_result();
$dddd4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5'");
$query->execute();
$query->store_result();
$dddd5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6'");
$query->execute();
$query->store_result();
$dddd6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7'");
$query->execute();
$query->store_result();
$dddd7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8'");
$query->execute();
$query->store_result();
$dddd8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9'");
$query->execute();
$query->store_result();
$dddd9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10'");
$query->execute();
$query->store_result();
$dddd10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11'");
$query->execute();
$query->store_result();
$dddd11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat_2 WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12'");
$query->execute();
$query->store_result();
$dddd12 = $query->num_rows;

///// teajárat régi

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");

$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1'");
$query->execute();
$query->store_result();
$dd1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2'");
$query->execute();
$query->store_result();
$dd2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3'");
$query->execute();
$query->store_result();
$dd3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4'");
$query->execute();
$query->store_result();
$dd4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5'");
$query->execute();
$query->store_result();
$dd5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6'");
$query->execute();
$query->store_result();
$dd6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7'");
$query->execute();
$query->store_result();
$dd7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8'");
$query->execute();
$query->store_result();
$dd8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9'");
$query->execute();
$query->store_result();
$dd9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10'");
$query->execute();
$query->store_result();
$dd10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11'");
$query->execute();
$query->store_result();
$dd11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM teajarat WHERE id = ".$_GET[id]." AND beallitva = '1' AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12'");
$query->execute();
$query->store_result();
$dd12 = $query->num_rows;

// teajárat össz
/*
$d1 = $dd1+$ddd1+$dddd1;
$d2 = $dd2+$ddd2+$dddd2;
$d3 = $dd3+$ddd3+$dddd3;
$d4 = $dd4+$ddd4+$dddd4;
$d5 = $dd5+$ddd5+$dddd5;
$d6 = $dd6+$ddd6+$dddd6;
$d7 = $dd7+$ddd7+$dddd7;
$d8 = $dd8+$ddd8+$dddd8;
$d9 = $dd9+$ddd9+$dddd9;
$d10 = $dd10+$ddd10+$dddd10;
$d11 = $dd11+$ddd11+$dddd11;
$d12 = $dd12+$ddd12+$dddd12;
*/
$d1 =$ddd1;
$d2 = $ddd2;
$d3 = $ddd3;
$d4 = $ddd4;
$d5 = $ddd5;
$d6 = $ddd6;
$d7 = $ddd7;
$d8 = $ddd8;
$d9 = $ddd9;
$d10 = $ddd10;
$d11 = $ddd11;
$d12 = $ddd12;

/// utca össz
// 1 

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_1 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$ee12 = $query->num_rows;

// 2
//

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_2 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eee12 = $query->num_rows;

// 3
//

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM gondozo_3 WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$eeee12 = $query->num_rows;

//össz

$e1 = $ee1+$eee1+$eeee1;
$e2 = $ee2+$eee2+$eeee2;
$e3 = $ee3+$eee3+$eeee3;
$e4 = $ee4+$eee4+$eeee4;
$e5 = $ee5+$eee5+$eeee5;
$e6 = $ee6+$eee6+$eeee6;
$e7 = $ee7+$eee7+$eeee7;
$e8 = $ee8+$eee8+$eeee8;
$e9 = $ee9+$eee9+$eeee9;
$e10 = $ee10+$eee10+$eeee10;
$e11 = $ee11+$eee11+$eeee11;
$e12 = $ee12+$eee12+$eeee12;

// össz vége

/// ügyfélfogadás

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '1' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f1 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '2' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f2 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '3' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f3 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '4' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f4 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '5' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f5 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '6' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f6 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '7' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f7 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '8' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f8 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '9' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f9 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '10' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f10 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '11' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f11 = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM munkaugy WHERE id = ".$_GET[id]." AND year(frissites_datum) = ".$_GET[ev]." AND month(frissites_datum) = '12' AND beallitva = '1'");
$query->execute();
$query->store_result();
$f12 = $query->num_rows;

/// vége

$datay1 = array($a1,$a2,$a3,$a4,$a5,$a6,$a7,$a8,$a9,$a10,$a11,$a12);
$datay2 = array($b1,$b2,$b3,$b4,$b5,$b6,$b7,$b8,$b9,$b10,$b11,$b12);
$datay3 = array($c1,$c2,$c3,$c4,$c5,$c6,$c7,$c8,$c9,$c10,$c11,$c12);
$datay4 = array($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$d11,$d12);
$datay5 = array($e1,$e2,$e3,$e4,$e5,$e6,$e7,$e8,$e9,$e10,$e11,$e12);
$datay6 = array($f1,$f2,$f3,$f4,$f5,$f6,$f7,$f8,$f9,$f10,$f11,$f12);


// Setup the graph
$graph = new Graph(500,320);
$graph->SetScale("textlin");

$theme_class= new UniversalTheme;
$graph->SetTheme($theme_class);

//$graph->img->SetAntiAliasing(false);
$graph->title->Set(trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev]).' szolgáltatási görbéje '.$_GET[ev].'');
$graph->SetBox(false);

$graph->yaxis->HideZeroLabel();
$graph->yaxis->HideLine(false);
$graph->yaxis->HideTicks(false,false);

$graph->xaxis->SetTickLabels(array('Jan','Feb','Márc','Ápr','Máj','Jún','Júl','Aug','Szept','Okt','Nov','Dec'));
$graph->xaxis->HideZeroLabel();
$graph->ygrid->SetFill(false);

$graph->SetBackgroundImage("kepek/hufnyi_logo_trans.png",BGIMG_FILLFRAME);

//$graph->xgrid->SetColor('#E3E3E3');

// Create the first line
$p1 = new LinePlot($datay1);
$graph->Add($p1);
$p1->value->HideZero();
$p1->value->SetFormat('%d');
$p1->value->Show();
$p1->SetColor("#3700FF");
$p1->SetLegend('Nappali melegedõ');

// Create the second line
$p2 = new LinePlot($datay2);
$graph->Add($p2);
$p2->value->HideZero();
$p2->value->SetFormat('%d');
$p2->value->Show();
$p2->SetColor("#FF0000");
$p2->SetLegend('Idõszakos férõhely');

// Create the third line
$p3 = new LinePlot($datay3);
$graph->Add($p3);
$p3->value->HideZero();
$p3->value->SetFormat('%d');
$p3->value->Show();
$p3->SetColor("#00EEFF");
$p3->SetLegend('Ügyfélfogadás');

// Create the fourth line
$p4 = new LinePlot($datay4);
$graph->Add($p4);
$p4->value->HideZero();
$p4->value->SetFormat('%d');
$p4->value->Show();
$p4->SetColor("#00FF15");
$p4->SetLegend('Teajárat');

// Create the fifth line
$p5 = new LinePlot($datay5);
$graph->Add($p5);
$p5->value->HideZero();
$p5->value->SetFormat('%d');
$p5->value->Show();
$p5->SetColor("#FF9100");
$p5->SetLegend('Utcai gondozás');

// Create the sixth line
$p6 = new LinePlot($datay6);
$graph->Add($p6);
$p6->value->HideZero();
$p6->value->SetFormat('%d');
$p6->value->Show();
$p6->SetColor("#EA00FF");
$p6->SetLegend('Munkaügyi tanácsadás');


$graph->legend->SetFrameWeight(1);

// Output line
$graph->Stroke();
?>