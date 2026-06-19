<?
$DBhost = "localhost";
$DBuser = "hufnyi_db";
$DBpass = "CHANGE_ME_DB_PASSWORD";
$DBName = "hufnyi_db";
$table = "hufnyi";
mysql_connect($DBhost,$DBuser,$DBpass) or die("Nem sikerült az adatbázishoz csatlakozni. Próbáld meg pár perc múlva.");
@mysql_select_db("$DBName") or die("Nem sikerült a $DBName adatbázishoz csatlakozni.");
mysql_query("SET NAMES 'latin2'");
/*
session_start();
$inactive = 600; // Set timeout period in seconds

if (isset($_SESSION['timeout'])) {
    $session_life = time() - $_SESSION['timeout'];
    if ($session_life > $inactive) {
        session_destroy();
        header("Location: kilépés.php");
    }
}
$_SESSION['timeout'] = time();
*/
?>