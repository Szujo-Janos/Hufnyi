<?php
ob_start();
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
if (ISSET($_GET['id'])) {
$to      = 'USZSE <example@example.com>';
$subject = 'HÜFNYI rendszerinformáció';
$message = 'Egy felhasználó ('.$esetkezelo.') a következõ azonosítójú ügyfél törlését kéri: (USZ/'.$_GET["id"].')';
$headers = 'From: HÜFNYI rendszer <example@example.com>' . "\r\n" .
    'Reply-To: ne_valaszolj@legacy_db_user.hu' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
$headers .= 'Bcc: example@example.com' . "\r\n";
mail($to, $subject, $message, $headers);
print "<div class='centered' id='my-timer'><b>Kedves ".$esetkezelo."!</b><br>A kérést továbbítottam magamnak.<br>Vedd úgy, hogy el van intézve. :)<br>Üdv: Szujó</div>";
header("refresh: 3; index.php?adatbazis=$_GET[adatbazis]");
} else {
print "<div class='centered' id='my-timer'>Nincs felhasználó, akit törölhetnék, bocs!</div>";
}
ob_end_flush();
?>