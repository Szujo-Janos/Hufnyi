<?php
ob_start();
include("../kapcsolat.php");

$username = $_POST['myusername']; 
$password = $_POST['mypassword'];
//$intezmeny_id = $_POST['intezmeny_id'];

// To protect MySQL injection (more detail about MySQL injection)
$username = stripslashes($username);
$password = stripslashes($password);
//$intezmeny_id = stripslashes($intezmeny_id);
$username = mysql_real_escape_string($username);
$password = mysql_real_escape_string($password);
//$intezmeny_id = mysql_real_escape_string($intezmeny_id);

$sql="SELECT * FROM members WHERE BINARY username='$username' and password='$password' and aktiv = '1'";
$result=mysql_query($sql);

// Mysql_num_row is counting table row
$count=mysql_num_rows($result);
// If result matched $myusername and $mypassword, table row must be 1 row

if($count==1){
// Register $myusername, $mypassword and redirect to file "login_success.php"
session_register("myusername");
session_register("mypassword");
session_register("kozter"); 
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'><div class='centered' id='my-timer'><i class='icon-lock'></i>" . $username . " azonosítása <b id='show-time'>3</b> másodpercen belül <i class='icon-spin3 animate-spin'></i></div>";

$_SESSION['felhasznalonev'] = $username;
//$_SESSION['intezmeny_id'] = $intezmeny_id;
$_SESSION['kozter'] = $username;

//$log = mysql_query("INSERT INTO log ('username', 'key') VALUES ('".$username."', time())");
//$logx = mysql_query("SELECT * FROM log WHERE username = '".$username."' ORDER BY lid LIMIT 1");
//$_SESSION['key'] = $logx['key'];
header("refresh: 0; index.php");
}
else {
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'><div class='centered' id='my-timer'><i class='icon-warning'></i> Hozzáférés megtagadva.<br>Rosszul gépeltél, vagy nincs már jogod belépni. <i class='icon-spin3 animate-spin'></i></div>";
header("refresh: 3; index.php");
}
ob_end_flush();
?>