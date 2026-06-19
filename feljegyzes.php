<? 	
	ob_start();
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	include("adatbazis.php");


	echo $header;
	echo $bar;
if (!ISSET($_GET[teljes])) $limit = "limit 0,100";

	$x = mysql_query("select * from `hufnyi` where `id` = '$_GET[id]'") or die(mysql_error());
	$hufnyi = mysql_fetch_assoc( $x );
	$feljegyzes_lista = mysql_query("select * from `feljegyzes` where `adatbazis` = '$_GET[adatbazis]' ORDER BY frissites_datum DESC ".$limit."") or die(mysql_error());
	
				if(!session_is_registered(atado) AND ($_GET['adatbazis'] == '4')) {
					
					print '<p></p><table id="pattern-style-a" align="center"><thead><tr><td><a href="index.php?adatbazis='.$_GET[adatbazis].'&melyiknap='.$_GET['melyiknap'].'"><button type="button">AZ ÁTADÓT ELOLVASTAM!</button></a></thead></td></tr></table><p></p>';
						$_SESSION['atado']="elolvasva";
						} else {
  ?>


<form name="feljegyzes" method="post" action="feljegyzes_adatbevitel.php">
    <table id="pattern-style-a" align="center">
        <thead><tr>
            <th colspan="2">
                <h2 align="center">Feljegyzés</h2>
            </th>
</thead>
        </tr><tbody>
        <tr>
            <td>Település:</td>
            <td>
                <p align="center">
				
				<? 
				if (($_GET['adatbazis']==5) || ($_GET['adatbazis']==6) || ($_GET['adatbazis']==7)) {
				
				$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '".$_GET['adatbazis']."' ".$harmas." ORDER BY hid ASC ") or die(mysql_error());
	print "<select name='telepules' size='1'>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<option ".$selected." value='".$varos['cit_id']."'>".$varos['helyszin']." ( ".$varosx['cit_name']." ) </option>";
						}
	print "</select>"; 
	
																									} else {
	print "<center><h3>Tatabánya</h3></center>"; 
	
	}
	?> </p>
            </td>
        </tr>
        <tr>
            <td style="background-color:rgb(255,255,153);">Szolgáltatás, amihez kapcsolódik:</td>
            <td style="background-color:rgb(255,255,153);">
                <h3 align="center"><?= $szolg; ?></h3>
            </td>
        </tr>
        <tr>
            <td>Feljegyzés szövege:</td>
            <td><textarea name="feljegyzes" rows="5" cols="30"></textarea></td>
        </tr>
        <tr>
            <td>Felelõs szociális munkás:</td>
            <td>
                <p><input type="text" name="esetkezelo" size="30" readonly value="<?= $esetkezelo; ?>"text" name="esetkezelo" size="30" readonly value="<?= $esetkezelo; ?>"></p>
            </td>
        </tr>
        <tr>
            <td>Felvitel dátuma:</td>
            <td width="213">
                <p><?= date('Y.m.d.'); ?></p>
            </td>
        </tr>
        <tr>
            <th colspan="2"><input type="submit" name="feljegyzes_gomb" value="Feljegyzés bevitele">  <a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>&atado=ok">Mégse</a></th>
        </tr></tbody>
    </table><input type="hidden" name="id" value="<?= $_GET[id]; ?>"><input type="hidden" name="adatbazis" value="<?= $_GET[adatbazis]; ?>"><input type="hidden" name="esetkezelo" value="<?= $_SESSION[felhasznalo]; ?>">
</form><p></p>
<? 	
			}		
?> 

<center>Korábbi feljegyzések megtekintése: <a href="#" rel="toggle[rabbit]" data-openimage="kepek/k/plus.png" data-closedimage="kepek/k/minus.png"><img src="kepek/k/minus.png" border="0" / align="absmiddle"></a><a href="javascript:animatedcollapse.show('rabbit')"></a>

<?  while($hufnyi_feljegyzes_lista = mysql_fetch_array( $feljegyzes_lista )) {   ?>
<center><div class='esetkezeles'>
<p><b>Esetkezelõ szociális munkás:</b> <?= $hufnyi_feljegyzes_lista['esetkezelo']; ?>
</p>
            <!--<p><b>Település:</b> --><? $telepules_query = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id = ".$hufnyi_feljegyzes_lista['telepules']."") or die(mysql_error());
	
$adatlapx = mysql_fetch_array($telepules_query);
//print $adatlapx['cit_name']."</p>"; ?>

            <p><b>Feljegyzés:</b><br>
<?= $hufnyi_feljegyzes_lista['feljegyzes']; ?>
</p>
            <p><b>Kelt: </b><? $telepules_query = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id = ".$hufnyi_feljegyzes_lista['telepules']."") or die(mysql_error());
	
$adatlapx = mysql_fetch_array($telepules_query);
if ($adatlapx['cit_name'] != "") { print $adatlapx['cit_name']; } else { print "Tatabánya"; } ?>, <?= $hufnyi_feljegyzes_lista['frissites_datum']; ?><br>
			<? //if (($hufnyi_feljegyzes_lista['esetkezelo']===$_SESSION['felhasznalonev'])OR($_SESSION['felhasznalonev']==='USZSE')) { ?>
			<? if ($hufnyi_feljegyzes_lista['esetkezelo']===$_SESSION['felhasznalonev']) { ?>
			<a href='esettorol.php?fid=<?= MD5($hufnyi_feljegyzes_lista['fid']); ?>' onClick="return confirm('Biztosan törlöd?')" title='Töröl'&gt;><img align='absmiddle' src='kepek/p/cancel.png' width="24" height="24"></a></p>
			<? } else { print "</p>"; } ?>
</div><? } ?>Teljes feljegyzés megtekintése a $teljes paraméterrel lehetséges
<? include("footer.php"); ?><? ob_end_flush();?>