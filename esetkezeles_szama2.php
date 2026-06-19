<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;

$link = mysqli_connect("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");

/* check connection */
if (mysqli_connect_errno()) {
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
}

if ($result = mysqli_query($link, "SELECT * FROM members WHERE szuperadmin = 0 AND aktiv = 1")) {

    /* determine number of rows result set */

$row_cnt = mysqli_num_rows($result);

print "
<table id='pattern-style-a' align='center' width='100%'>
<tr>
<td width = 14%><h4>Esetkezelõ:</h2></td>
<td width = 14%><h4>Esetkezelések száma az elmúlt 7 napban</h2></td>
<td width = 14%><h4>Esetkezelések száma az elmúlt 30 napban</h2></td>
<td width = 14%><h4>Esetkezelések száma az elmúlt 60 napban</h2></td>
<td width = 14%><h4>Esetkezelések száma az elmúlt 90 napban</h2></td>
<td width = 14%><h4>Esetkezelések száma az elmúlt 180 napban</h2></td>
<td width = 14%><h4>Esetkezelések száma összesen:</h2></td>
</tr>";

while($nev = mysqli_fetch_array($result)) {

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE() AND esetkezelo = '".$nev['username']."'");
		$query->execute();
		$query->store_result();
		$a7 = $query->num_rows;		

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE() AND esetkezelo = '".$nev['username']."'");
		$query->execute();
		$query->store_result();
		$a30 = $query->num_rows;

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 60 DAY AND CURDATE() AND esetkezelo = '".$nev['username']."'");
		$query->execute();
		$query->store_result();
		$a60 = $query->num_rows;

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 90 DAY AND CURDATE() AND esetkezelo = '".$nev['username']."'");
		$query->execute();
		$query->store_result();
		$a90 = $query->num_rows;

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE frissites_datum BETWEEN CURDATE() - INTERVAL 180 DAY AND CURDATE() AND esetkezelo = '".$nev['username']."'");
		$query->execute();
		$query->store_result();
		$a180 = $query->num_rows;

		$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
		$query = $mysqli->prepare("SELECT * FROM esetkezeles WHERE esetkezelo = '".$nev['username']."'");
		$query->execute();
		$query->store_result();
		$a = $query->num_rows;

//    echo $nev['username']." - ".$a30." - ".$a60." - ".$a90."<br>";

print "<tr>";
print "<td>".$nev['username']."</td>";
print "<td><strong>".$a7."</strong> db</td>";
print "<td><strong>".$a30."</strong> db</td>";
print "<td><strong>".$a60."</strong> db</td>";
print "<td><strong>".$a90."</strong> db</td>";
print "<td><strong>".$a180."</strong> db</td>";
print "<td><strong>".$a."</strong> db</td>";
print "</tr>";


}


mysqli_free_result($result);
}

/* close connection */
mysqli_close($link);

print "</table>";
	
	include("footer.php");
?>