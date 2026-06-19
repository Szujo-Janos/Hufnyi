<? 
require("auth.php");
include("inc.php");
print $header;
print $bar;

if (!ISSET($_GET['id'])) {
die("Nana!");
}
$intezmeny_id = $_SESSION['intezmeny_id'];
$nev = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = $_GET[id] AND intezmeny_id = '$intezmeny_id'"));
print "<p align='center'><div class='kimutatas'>";
print "<h2>Fénykép feltöltése ".$nev['vezeteknev']." ".$nev['keresztnev']." profiljához</h2></div>";
?>
<h2><p align='center'><div class='kimutatas'>
<form enctype="multipart/form-data" method="post" action="kep_upload_crop.php">
Válaszd ki a képet:
<input name="uploaded_file" type="file" /><br />
<input type="hidden" name="id" value="<?= $_GET['id']; ?>"><br />
<input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']; ?>"><br />
<input type="submit" value="Kép feltöltése" />
</form></h2><?
$kepx = (mysql_query("SELECT * FROM upload_pic WHERE hid = $_GET[id] AND intezmeny_id = '$intezmeny_id'"));
$kep = mysql_fetch_array($kepx);
if (mysql_num_rows($kepx))
{
print "<p align='center'><div class='kimutatas'>";
print "<h2>Jelenlegi kép.</h2><p>Új kép feltöltésekor a régi <b>felülíródik és véglegesen <u>törlõdik</u></b> a rendszerbõl!</p>";
print '<img align="absmiddle" src="'.$kep[file_300].'" border="1"> <img align="absmiddle" src="'.$kep[file_150].'" border="1"></form><p></p></div>';
}


?>
<h2><p align='center'><form enctype="multipart/form-data" action="upload_files.php" method="POST">
<div class='kimutatas'>Válaszd ki a dokumentumot: 
<input type="hidden" name="id" value="<?= $_GET['id']; ?>">
<input type="hidden" name="adatbazis" value="<?= $_GET['adatbazis']; ?>">
<input name="uploadedfile" type="file" /><br />
Dokumentum leírása: <input type="text" name="fileNev" value="Pl: érettségi bizonyítvány"><br />
<input type="submit" value="Fájl feltöltése" />
</form></h2>

<p align='center'><div class='kimutatas'>
<table border="0" width="1000">
    <tr>
        <td width="440">
            <p><b>Dokumentum megnevezése</b></p>
        </td>
        <td width="440">
            <p><b>Dokumentum típusa</b></p>
        </td>
        <td width="440">
            <p><b>Feltöltés dátuma</b></p>
        </td>
        <td width="440">
            <p><b>Feltöltötte</b></p>
        </td>
        <td width="440">
            <p><b>Fájl opciók</b></p>
        </td>
    </tr>
<?	
$fajlx = (mysql_query("SELECT * FROM upload_files WHERE hid = '$_GET[id]' AND intezmeny_id = '$intezmeny_id'"));
while ($fajl = mysql_fetch_array($fajlx)) {

$filenev = $fajl['file'];
$kaboom = explode(".", $filenev); // Split file name into an array using the dot
$fileExt = end($kaboom); // Now target the last array element to get the file extension
$fileExt = strtoupper($fileExt);

if (($fileExt == 'DOC') OR ($fileExt == 'DOCX')) { $doclink = 'https://docs.google.com/viewer?url='.$baseurl.'/'.$fajl[file]; } else { $doclink = $baseurl.'/'.$fajl[file]; }

if ( $fajl['esetkezelo'] != $esetkezelo) { $torolikon = '<a title="Csak saját feltöltéseket kezehetsz!"><i class="icon-trash"></i></a>'; } else { $torolikon = '<a href="fajl_torol.php?id='.$_GET[id].'&fajl='.$fajl[id].'&adatbazis='.$_GET[adatbazis].'" onClick="return confirm(\'Biztosan törlöd??\nA fájl véglegesen törlõdik a szerverrõl és nem lehet helyreállítani!!\');" title="Törlés"><i class="icon-trash"></i></a>'; }

print '
    <tr>
        <td>'.$fajl['nev'].'</td>
        <td>'.$fileExt.'</td>
        <td>'.$fajl['frissites_datum'].'</td>
        <td>'.$fajl['esetkezelo'].'</td>
        <td><a href="'.$doclink.'" title="Letöltés"><i class="icon-download"></i></a> | '.$torolikon.'</td>
    </tr>';
}
mysql_close();
 ?>
</table>

</div>
<h2><a href='index.php'>Vissza</a></h2>