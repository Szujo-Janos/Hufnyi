<?

require("auth.php");
require("inc.php");
include("kapcsolat.php");
include("szolgaltatasi_szamol_ugyfel.php");
echo $header;
echo $bar;

if (!ISSET($_GET['mikortol'])) {

print "<p align='center'><div class='kimutatas'>";
print "<h1>Ügyfél szolgáltatások kimutatása:</h1>";
print "<p></p>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i></div>";	
?>
<form name="form1">
	<p>Mikortól meddig <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12"></p>
 
    <p><input type="submit" name="ok" value="Ok"></p>
</form></div>
<?
} else {


print "<p align='left' class='noPrint'>";
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
}
include("footer.php");
?>