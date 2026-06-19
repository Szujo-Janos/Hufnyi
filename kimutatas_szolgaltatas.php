<?

require("auth.php");
require("inc.php");
include("kapcsolat.php");
include("szolgaltatasi_szamol.php");
echo $header;
echo $bar;

if (!ISSET($_GET['mikortol'])) {

print "<p align='center'><div class='kimutatas'>";
print "<h1>Területi munka szolgáltatások kimutatása:</h1>";
	
?>
<form name="form1">
	<p>Mikortól meddig <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="12" size="12"><input type="submit" name="save" value="OK"></p>
</form><p><a href="kimutatas_szolgaltatas_nappali.php">Váltás a Nappali Melegedõ görbére</a></p></div>
<?

} else {

if (ISSET($_GET['tipus'])) { $a = "mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig']."&tipus=".$_GET['tipus'];
} else {
$a = "mikortol=".$_GET['mikortol']."&meddig=".$_GET['meddig'];
}
if ($_GET['tipus'] == '1') { $szolg = "Területen végzett szolgáltatások görbéje"; }
elseif ($_GET['tipus'] == '0') { $szolg = "Háttérirodai szolgáltatások görbéje";
} else { $szolg = "Területen + Háttérirodában végzett szolgáltatások görbéje"; }
print "<p align='center'><div class='kimutatas'>";
print "<h1>".$szolg."</h1>";
print '<img src="szolgaltatasi_gorbe.php?x&'.$a.'" width="800" height="600" border="1">';
//print '<img src="szolgaltatasi_gorbe.php" border="0">';
print "<p></p>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i></div>";


print "</div>";

print "<p align='center'><div class='kimutatas_nagyobb'>";
print "<b>Jelmagyarázat (1-es szolg. | 2-es szolg. | 3-as szolg.):</b></p>";

print "<table><tr><td width=30%>
            <b>1. Esetkezelés </b>($esetkezeles|$ketto_esetkezeles|$harom_esetkezeles)<br>
           <b> 2. Segítõ kapcsolat </b>($segito_kapcsolat|$ketto_segito_kapcsolat|$harom_segito_kapcsolat)<br>
            3. Ruhapótlás ($ruhapotlas|$ketto_ruhapotlas|$harom_ruhapotlas)<br>
            4. Aláfekvõ ($alafekvo|$ketto_alafekvo|$harom_alafekvo)<br>
			5. Takaró ($takaro|$ketto_takaro|$harom_takaro)<br>
            6. Gyógyszer ($gyogyszer|$ketto_gyogyszer|$harom_gyogyszer)<br>
            <b>7. Vitamin</b>  ($vitamin|$ketto_vitamin|$harom_vitamin)<br>
           8. Nem tervezett szállítás ($nterv_szallitas|$ketto_nterv_szallitas|$harom_nterv_szallitas)<br>
            9. Tervezett szállítás ($terv_szallitas|$ketto_terv_szallitas|$harom_terv_szallitas)<br>
            10. Krízisintervenció ($krizisintervencio|$ketto_krizisintervencio|$harom_krizisintervencio)
</td><td width=30%>
            <b>11. Tea osztás</b> ($teajarat|$ketto_teajarat|$harom_teajarat)<br>
            <b>12. Segítõ beszélgetés</b> ($segito_beszelgetes|$ketto_segito_beszelgetes|$harom_segito_beszelgetes)<br>
            13. Csoportfoglalkozás ($csoportfoglalkozas|$ketto_csoportfoglalkozas|$harom_csoportfoglalkozas)<br>
            14. Posta ($posta|$ketto_posta|$harom_posta)<br>
            15. Csomagmegõrzés ($csomagmegorzes|$ketto_csomagmegorzes|$harom_csomagmegorzes)<br>
            16. Elsõsegély ny&uacute;jtása ($elsosegely|$ketto_elsosegely|$harom_elsosegely)<br>
            17. Önkéntesek ($onkentesek|$ketto_onkentesek|$harom_onkentesek)<br>
            18. Jogi információ ($jogi_informacio|$ketto_jogi_informacio|$harom_jogi_informacio)<br>
            19. Lakhatáshoz segítés ($lakhatashoz|$ketto_lakhatashoz|$harom_lakhatashoz)<br>
			20. Munkához segítés ($munkahoz|$ketto_munkahoz|$harom_munkahoz)<br>
</td><td width=30%>
			
            21. Szolgáltatáshoz segítés ($szolgaltatasokhoz|$ketto_szolgaltatasokhoz|$harom_szolgaltatasokhoz)<br>
         <b>22. Információ</b> ($informacio|$ketto_informacio|$harom_informacio)<br>
           	23. Bejelentés ($bejelentes|$ketto_bejelentes|$harom_bejelentes)<br>
            24. Iratpótlás ($iratpotlas|$ketto_iratpotlas|$harom_iratpotlas)<br>
            25. Telefonos kapcsolatfelvétel civil szervezettel ($telefonos_kapcsolattartas_civil|$ketto_telefonos_kapcsolattartas_civil|$harom_telefonos_kapcsolattartas_civil)<br>
            26. Telefonos kapcsolatfelvétel önkormányzattal ($telefonos_kapcsolattartas_onk|$ketto_telefonos_kapcsolattartas_onk|$harom_telefonos_kapcsolattartas_onk)<br>
            27. Telefonos kapcsolatfelvétel ügyféllel ($telefonos_kapcsolattartas_ugyfel|$ketto_telefonos_kapcsolattartas_ugyfel|$harom_telefonos_kapcsolattartas_ugyfel)<br>
            28. Adományok kezelése ($adomanyok_kezelese|$ketto_adomanyok_kezelese|$harom_adomanyok_kezelese)<br>
            <b>29. Adminisztráció</b> ($adminisztracio|$ketto_adminisztracio|$harom_adminisztracio)
</td></tr></table>";
print "<p align='left' class='noPrint'>";
print '
<a href="kimutatas_szolgaltatas.php?mikortol='.$_GET["mikortol"].'&meddig='.$_GET["meddig"].'&tipus=1">Területen végzett szolgáltatások</a><br>
<a href="kimutatas_szolgaltatas.php?mikortol='.$_GET["mikortol"].'&meddig='.$_GET["meddig"].'&tipus=0">Háttérirodában végzett szolgáltatások</a><br>
<a href="kimutatas_szolgaltatas.php?mikortol='.$_GET["mikortol"].'&meddig='.$_GET["meddig"].'">Összes szolgáltatás</a>';
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
}
include("footer.php");
?>