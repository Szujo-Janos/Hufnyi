<? 	if (ISSET($_GET['id'])) {?>
<? 
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
?>
<? 
	echo $header;
	echo $bar;
$i = 0;
$i = $i+1;
$feltolteslistaquery = mysql_query("SELECT * FROM feltoltes WHERE  id=".$_GET[id]." ORDER BY frissites_datum DESC") or die(mysql_error());
$uploadquery = mysql_query("SELECT * FROM hufnyi WHERE id = ".$_GET[id]."") or die(mysql_error());
$upload = mysql_fetch_array( $uploadquery);

?>
<form action="teszt-upload.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
                <table id="pattern-style-a" align="center">
				<thead>
                    <tr>
                        <th colspan="3">
                            <p align="center"><b>Egyszerû fájlfeltöltõ</b></p>
                        </th>
                    </tr>
                    </thead><tbody>
                    <tr>
                        <td colspan="3">
                            <p align="center">Ügyfél neve:  <b><?= $upload['vezeteknev']." ".$upload['keresztnev']; ?></b></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <p align="center">Feltöltendõ fájl 
<input name="ufile" type="file" id="ufile" size="20" /></p>
                        </td>
                    </tr>
                    <tr>
                        <td  colspan="3" align="center">
                            <p align="center">Feltöltés, mint <select name="feltoltesmint" size="1">
                                <option selected value="0">Válassz!</option>
                                <option value="1">Igazolványkép</option>
                                <option value="2">Személyes papírok</option>
                                <option value="3">Határozatok</option>
                                <option value="4">Igénylések</option>
</select></p>
                        </td>
                    </tr>
                    </tbody>
                    <tr>
            <td  colspan="3" align="center">Fájl átnevezése: <input type="text" name="alias" maxlength="50" value="Pl: <?= trim($upload['vezeteknev']); ?> igazolványképe"></td>
                    </tr>
<? if (!mysql_num_rows($feltolteslistaquery) )
		{
	echo $header . "<p>Még nincs feltöltve egy fájl sem.</p>";
		}
	else
		{	
				while($flista = mysql_fetch_array( $feltolteslistaquery )) {?>				
        <tr>
            <td align="center">
                <p align="center"><? print $i; ?>.</p>
            </td>
            <td align="center">
                <p align="center"><a href="<?= $baseurl."/upload/".$flista['file']; ?>" onmouseover="popup('<img src='<?= $baseurl; ?>/upload/<?=$flista['file']; ?>'')" onmouseout="popout()"><? print $flista['alias']; ?></a></p>
            </td>
            <td align="center">
                <p align="center"><img align='absmiddle' title='Hamarosan...' src='kepek/k/delete.png' width='12'></p>
            </td>
        </tr>
<? $i++;  }}  ?>
                    <tr>
                        <th colspan="3" align="center">
                            <p align="center"><input type="submit" name="Submit" value="Fájl feltöltése" /> <a href="index.php?adatbazis=<?= $_GET[adatbazis]; ?>">Mégse</a></p>
                        </th>
                    </tr>
                </table>
            <input type="hidden" name="id" value="<?= $_GET[id]; ?>">
            <input type="hidden" name="adatbazis" value="<?= $_GET[adatbazis]; ?>">
            </form>
<? } else { print"Ezt nem lehet!"; } ?>
<? include("footer.php"); ?>