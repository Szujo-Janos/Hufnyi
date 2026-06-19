<?

require("auth.php");
require("inc.php");
include("kapcsolat.php");
//include("szolgaltatasi_szamol.php");
echo $header;
echo $bar;

if (!ISSET($_GET['mikortol'])) {

print "<p align='center'><div class='kimutatas'>";
print "<h1>Nappali Melegedõ szolgáltatások kimutatása:</h1>";
	
?>
<form name="form1">
	<p>Mikortól meddig <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12"><input type="submit" name="ok" value="Ok"></p>
</form><p><a href="kimutatas_szolgaltatas.php">Váltás a Területi munka görbére</a></p></div>
<?

} else {

if (ISSET($_GET['tipus'])) { $a = "mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig']."&tipus=".$_GET['tipus'];
} else {
$a = "mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig'];
}
$szolg = "Napali melegdõben igénybe vett szolgáltatások görbéje"; 
print "<p align='center'><div class='kimutatas'>";
print "<h1>".$szolg."</h1>";
print '<img src="szolgaltatasi_gorbe_nappali.php?x&'.$a.'" width="600" height="400" border="1">';
print "<p></p>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i></div>";


print "</div>";

print "<p align='center'><div class='kimutatas_nagyobb'>";
print "<b>Jelmagyarázat:</b></p>";

print "
            1. Tisztálkodás<br>
            2. Mosás<br>
            3. Ételmelegítés<br>
            4. Szociális ügyintézés<br>
		5. Szociális, mentális<br>
            6. Ruhapótlás<br>
            7. Postacím<br>
			8. Csomagmegõrzés<br>
            9. Egyéb<br>
";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
}
include("footer.php");
?>