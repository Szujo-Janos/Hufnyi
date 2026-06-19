<? 
ob_start();
session_start();
clearstatcache();
include("inc.php");
echo $header . "<meta name='viewport' content='initial-scale=1.0'><div class='centered' id='my-timer'><i class='icon-lock'> </i> <strong>" . $_SESSION['felhasznalonev'] . "</strong> kiléptetése <b id='show-time'>3</b> másodpercen belül</div>";
header("refresh: 1; index.php");
session_destroy();
ob_end_flush();
?>