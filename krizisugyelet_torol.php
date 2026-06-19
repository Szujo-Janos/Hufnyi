<?php
require("auth.php");
	$servername = "localhost";
	$username = "hufnyi_db";
	$password = "CHANGE_ME_DB_PASSWORD";
	$dbname = "hufnyi_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// sql to delete a record
$sql = "DELETE FROM krizisugyelet_tabla WHERE MD5(`id`) = '".$_GET['id']."' LIMIT 1";

if (mysqli_query($conn, $sql)) {
	header("refresh: 0; ".$_SERVER['HTTP_REFERER']."?on");
} else {
    header("refresh: 0; ".$_SERVER['HTTP_REFERER']."?off");
}
mysqli_close($conn);
?>
