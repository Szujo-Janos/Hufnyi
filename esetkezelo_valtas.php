<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	include("adatbazis.php");
	echo $header;
	echo $bar;
	
	$x = mysql_query("select * from `hufnyi` where `id` = '$_GET[id]'") or die(mysql_error());
	$hufnyi = mysql_fetch_assoc( $x );
	$esetkezelo_lista = mysql_query("select * from `esetkezelok` where `id` = '$_GET[id]' ORDER BY frissites_datum DESC") or die(mysql_error());
	$hufnyi_esetkezelo_lista = mysql_fetch_array($esetkezelo_lista);
	$esetkezelo_regi = $hufnyi['esetkezelo'];

?>


<form name="esetkezeles" method="post" action="esetkezelo_valtas_adatbevitel.php">
    <table id="pattern-style-a" align="center">
        <thead><tr>
            <th colspan="2">
                <h2 align="center">Esetfelelõs beállítás</h2>
            </th>
</thead>
        </tr><tbody>
        <tr>
            <td>Ügyfél neve:</td>
            <td>
            
                <p><input type="text" name="ugyfel_neve" size="30" value="<?= trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev])?>" readonly></p>
            </td>
        </tr>

        <tr>
            <td>Jelenlegi esetfelelõs szociális munkás:</td>
            <td>
                <p><input type="text" name="esetkezelo_regi" size="30" readonly value="<?= $esetkezelo_regi; ?>"></p>
            </td>
        </tr>
        
        <tr>
            <td>Új esetfelelõs szociális munkás:</td>
            <td>
                <p><input type="text" name="esetkezelo" size="30" readonly value="<?= $esetkezelo; ?>"></p>
            </td>
        </tr>
        <tr>
            <td>Dátum:</td>
            <td>
                <p><input type="text" name="gondozas_datuma" size="30" readonly value="<?= date('Y-m-d')?>"></p>
            </td>
        </tr>
        <tr>
            <th colspan="2"><input type="submit" name="esetkezeles_gomb" value="Új esetfelelõs beállítása">  <a href="szerkeszt.php?id=<?= $_GET['id']; ?>">Mégse</a></th>
        </tr></tbody>
    </table><input type="hidden" name="id" value="<?= $_GET[id]; ?>">
</form>
<? include("footer.php"); ?>