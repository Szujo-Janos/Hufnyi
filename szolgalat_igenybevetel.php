<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
	

	if ($_GET['hol'] == 'nappali_melegedo') { $szolgalat = "Nappali melegedõ"; $db = "reszletek.adatbazis = '3' AND"; }
	if ($_GET['hol'] == 'ugyfelfogadas') { $szolgalat = "Ügyfélfogadás"; $db = "reszletek.adatbazis = '2' AND"; }
	if ($_GET['hol'] == 'idoszakos') { $szolgalat = "Zsilipszoba"; $db = "reszletek.adatbazis = '4' AND"; }
	if ($_GET['hol'] == 'gondozo_1') { $szolgalat = "Utcai szolgálat 1"; $db = "reszletek.adatbazis = '5' AND"; }
	if ($_GET['hol'] == 'gondozo_2') { $szolgalat = "Utcai szolgálat 2"; $db = "reszletek.adatbazis = '6' AND"; }
	if ($_GET['hol'] == 'gondozo_3') { $szolgalat = "Utcai szolgálat 3"; $db = "reszletek.adatbazis = '7' AND"; }
	if ($_GET['hol'] == 'munkaugy') { $szolgalat = "Munkavállalási tanácsadás"; $db = "reszletek.adatbazis = '9' AND"; }
	if ($_GET['hol'] == 'tea') { $szolgalat = "Teajárat"; $db = "reszletek.tea = 'igen' AND"; }
	if ($_GET['hol'] == 'osszes') { $szolgalat = "Összes szolgáltatás"; $db = ""; }
	
	print "<p align='center'><div class='kimutatas'><h1>Szolgálat nélküli igénybevétel kimutatás</h1>";
	
	if (!ISSET($_GET['ok'])) {
	
?>
<form name="form1">
    <table width="100%">
        <tr>
            <td width="1785">
                <p><select name="valtozo" size="1">
                    <option value="1" selected>Minimum ennyiszer vette igénybe az intervallumon belül [ x &gt;= y ]</option>
                    <option value="2">Maximum ennyiszer vette igénybe az intervallumon belül  [ x &lt;= y ]</option>
                    <option value="3">Pontosan ennyiszer vette igénybe az intervallumon belül [ x = y ]</option>
                    <option value="1"></option>
                    <option value="4">Összesen minimum ennyiszer vette igénybe [ x &gt;= z ]</option>
                    <option value="5">Összesen maximum ennyiszer vette igénybe [ x &lt;= z ]</option>
                    <option value="6">Pontosan ennyiszer vette igénybe [ x = z ]</option>
</select> X=<input type="text" name="minimum_alkalom" value="1" maxlength="3" size="3" style="text-align:center;"></p>
                <p>Vizsgálandó intervallum <input type="text" name="mikortol" value="<?= date('Y-m-d'); ?>" maxlength="10" size="10" style="text-align:center;">-<input type="text" name="meddig" value="<?= date('Y-m-d'); ?>" maxlength="10" size="10" style="text-align:center;"></p>
                <p>Melyik szolgáltatásban keressük <select name="hol" size="1" style="text-align:center;">
                    <option value="nappali_melegedo">Nappali Melegedõ</option>
                    <option value="ugyfelfogadas">Ügyfélfogadás</option>
                    <option value="idoszakos">Idõszakos</option>
                    <option value="gondozo_1">Utca 1</option>
                    <option value="gondozo_2">Utca 2</option>
                    <option value="gondozo_3">Utca 3</option>
                    <option value="munkaugy">Munkavállalási tanácsadás</option>
                    <option value="tea">Teajárat</option>
                    <option value="osszes">Összes szolgáltatás</option>
</select></p>
                <p><input type="submit" name="ok" value="Keresést indít"></p>
                </form>
                </div></td>
        </tr>
</form>
    </table>
</div>
<?
} else {
	
	$i = 1;
	
	$data = mysql_query("SELECT * FROM reszletek INNER JOIN hufnyi ON reszletek.id = hufnyi.id WHERE ".$db." hufnyi.szolgalat < 1 AND reszletek.frissites_datum BETWEEN '$_GET[mikortol]' AND '$_GET[meddig]' AND reszletek.kesz = '1' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev") or die(mysql_error());
	
	while($hufnyi = mysql_fetch_array( $data )) {
	
	$szuk = mysql_query("SELECT*FROM szuksegletfelmeres WHERE hid = ".$hufnyi['id']."");
if (!mysql_num_rows($szuk)) { $szuk = '<img align="absmiddle" src="kepek/iksz.png">'; } else {$szuk = '<img align="absmiddle" src="kepek/ok.png" width="15">'; }
					
					$s ++;
   					if ($s<=4)
   					{
					
	print "<td width='25%'>";
	print $i++.". <b>".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."</b> [USZ/".$hufnyi['id']."] ".$szuk."<br />";
	print "</td>";
											} else {
	echo '</tr><tr>';
	print "<td width='25%'>";
	print $i++.".<b>".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."</b> [USZ/".$hufnyi['id']."] ".$szuk."<br />";
	print "</td>";
	$s = 1;
												}	}  
	
	print "<p align='left' class='noPrint'><a href='javascript:history.back()'>Vissza</a> | ".$nyomtat."</p>";
				}			
	include("footer.php");
?>