<p align="center"><a href="kep_fajl.php?id=<? print $hufnyi['id']; ?>&amp;adatbazis=<? print $_GET['adatbazis']; ?>"  title="Fénykép feltöltése"><img src="kepek/k/attach.png"></a><a href="szerkeszt.php?id=<? print $hufnyi['id']; ?>&amp;adatbazis=<? print $_GET['adatbazis']; ?>"  title="Adatlap módosítása"><img src="kepek/k/user.png"></a><a href="esetkezeles.php?id=<? print $hufnyi['id'];?>&adatbazis=<? print $_GET['adatbazis']; ?>" title="Esetnapló bejegyzés"><img src="kepek/k/document.png"></a><a href="adomany.php?id=<?
print $hufnyi['id']; ?>&amp;adatbazis=<? print $_GET['adatbazis']; ?>"><img src="kepek/raktar.png" title="Adomány kiosztása" width="24"></a><a href="pdf-igazolvany.php?id=<? print $hufnyi['id']; ?>" title="Hajléktalan igazolvány kiállítása" target="_blank"><img src="kepek/igazolvany.png" height="24"></a><a href="szuksegletfelmeres.php?id=<? print $hufnyi['id']; ?>" title="Szükségletfelmérés"><? $szuk = mysql_query("SELECT*FROM
szuksegletfelmeres WHERE hid = ".$hufnyi['id']."");
if (!mysql_num_rows($szuk)) { ?><img src="kepek/k/clipboard.png"><? } else {?><img src="kepek/k/clipboard-kesz.png"><? } ?></a><a href="pdf-adatlap.php?id=<? print $hufnyi['id']; ?>" title="Adatlap nyomtatása"><img src="kepek/k/printer.png"></a><a href="vandorlas.php?id=<? print $hufnyi['id']; ?>" title="Ügyfél vándorlás"><img src="kepek/k/question.png"></a><a href="ugyfeltorol.php?id=<? print $hufnyi['id']."&adatbazis=".$_GET['adatbazis'];?>" onClick="return confirm('Biztosan törlöd? A törlés végleges!')" title="Ügyfél végleges törlése"><img src="kepek/k/cancel.png"></a><br>
<? 

			$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
			$query = $mysqli->prepare("SELECT * FROM upload_files WHERE hid = ".$hufnyi[id]."");
			$query->execute();
			$query->store_result();
			$fajl = $query->num_rows;



if ($fajl<1) { $fajl = "Nincs fájl feltöltve.</p>"; } else { $fajl = $fajl." db fájl van feltöltve.</p>"; }

print $fajl;

$esetkezelo_lista = mysql_query("select * from `esetkezelok` where `id` = '$_GET[id]'") or die(mysql_error());
$esetkezelo_nev = mysql_fetch_array($esetkezelo_lista);
$esetkezelo_szam = mysql_num_rows($esetkezelo_lista);

//if ($esetkezelo_szam < 1) 


if ($hufnyi['esetkezelo'] === 'USZSE') { $esetkezelo_neve = "<p align=center><a href='esetkezelo_valtas.php?id=".$hufnyi['id']."' title='Nincs esetfelelõs beállítva!' ><img align='absmiddle' src='kepek/esetfelelos_inaktiv.png' title= 'Nincs esetfelelõs beállítva!' border='0'></a></p>"; } else { $esetkezelo_neve = "<p align=center><img align='absmiddle' src='kepek/esetfelelos_aktiv.png' title= '".$hufnyi['esetkezelo']."' border='0'></p>"; }

print $esetkezelo_neve;

?>