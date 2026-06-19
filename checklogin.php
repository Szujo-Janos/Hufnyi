<?php
ob_start();
include("inc.php");
include("kapcsolat.php");

//if ($_POST['myusername'] === "Rendõrkapitányság") { header("refresh: 0; https://hufnyi.hu/kozter/"); exit; }

$username = $_POST['myusername']; 
$password = $_POST['mypassword'];
$intezmeny_id = $_POST['intezmeny_id'];

// To protect MySQL injection (more detail about MySQL injection)
$username = stripslashes($username);
$password = stripslashes($password);
$intezmeny_id = stripslashes($intezmeny_id);
$username = mysql_real_escape_string($username);
$password = mysql_real_escape_string($password);
$intezmeny_id = mysql_real_escape_string($intezmeny_id);

$sql="SELECT * FROM members WHERE BINARY username='$username' and password='$password' and aktiv = '1' and kozter = '0'";
if (!$result=mysql_query($sql)) { header("refresh: 0; https://hufnyi.hu/kozter/"); exit; } else {

// Mysql_num_row is counting table row
$count=mysql_num_rows($result);
// If result matched $myusername and $mypassword, table row must be 1 row

if($count==1){
// Register $myusername, $mypassword and redirect to file "login_success.php"
session_register("myusername");
session_register("mypassword"); 
echo $header . "<meta name='viewport' content='initial-scale=1.0'><div class='centered' id='my-timer'><i class='icon-lock'></i><strong>" . $username . "</strong> azonosítása <b id='show-time'>3</b> másodpercen belül <i class='icon-spin3 animate-spin'></i></div>";

$_SESSION['felhasznalonev'] = $username;
$_SESSION['intezmeny_id'] = $intezmeny_id;

//$log = mysql_query("INSERT INTO log ('username', 'key') VALUES ('".$username."', time())");
//$logx = mysql_query("SELECT * FROM log WHERE username = '".$username."' ORDER BY lid LIMIT 1");
//$_SESSION['key'] = $logx['key'];
header("refresh: 1; index.php");
}
else {
echo $header . "<meta name='viewport' content='initial-scale=1.0'><div class='centered' id='my-timer'><i class='icon-warning'></i><strong> Hozzáférés megtagadva.</strong><br>Rosszul gépeltél, vagy nincs már jogod belépni. <i class='icon-spin3 animate-spin'></i></div>";
header("refresh: 3; index.php");
}
}
ob_end_flush();
?>