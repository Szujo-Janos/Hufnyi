<? 
ob_start();
session_start();
clearstatcache();
echo $header . "<div class='centered' id='my-timer'>" . $_SESSION['felhasznalonev'] . " kiléptetése <b id='show-time'>3</b> másodpercen belül</div>";
header("refresh: 0; index.php");
session_destroy();
ob_end_flush();
?>