<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");
$teljes_lista = "<a href='?teljes'>Teljes lista</a>";
$ii = 1;
print "<p align='center'><div class='kimutatas'>";
print "<h1>A HÜFNYI&trade; rendszerében lévõ ügyfelek listája:</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
print "<div class='kimutatas_no'><table border='0' width='100%'><tr>";
//$sql = mysql_query("select * from hufnyi WHERE szolgalat = 0 ORDER BY vezeteknev ASC ") or die(mysql_error());
//$sql = mysql_query("select * from hufnyi WHERE tartozkodasi_helye = 0 ORDER BY vezeteknev ASC ") or die(mysql_error());
$sql = mysql_query("select * from hufnyi ORDER BY vezeteknev ASC ") or die(mysql_error());
while($hufnyi = mysql_fetch_array( $sql )) {

if (!ISSET($_GET['teljes'])) {
			$tajszam = substr($hufnyi['tajszam'],0,3)." ".substr($hufnyi['tajszam'],3,3)." ".substr($hufnyi['tajszam'],6,3);
			if (empty($hufnyi['tajszam'])) { $hufnyi['tajszam'] = "<font color=red>N/A</font>";
			} elseif ((strlen($hufnyi['tajszam'])<9) OR ($hufnyi['tajszam']==='123456789')) { $hufnyi['tajszam']= "<font color=red>HIBÁS TAJ</font>";
			} else { $hufnyi['tajszam'] = substr($hufnyi['tajszam'],0,3)."***".substr($hufnyi['tajszam'],6,9);
								}


				$i ++;
   				if ($i<=4)
   				{
print "<td width='20%'>";
print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$tajszam."'>".substr($hufnyi['vezeteknev'],0,3)."** ".substr($hufnyi['keresztnev'],0,3)."**</b>  [".$hufnyi['tajszam']."] <b>USZ/".$hufnyi['id']."</b></a><br></td>";
				} else {
echo '</tr><tr>';
print "<td width='20%'>";
print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$tajszam."'>".substr($hufnyi['vezeteknev'],0,3)."** ".substr($hufnyi['keresztnev'],0,3)."**</b>  [".$hufnyi['tajszam']."] <b>USZ/".$hufnyi['id']."</b></a><br></td>";
$i = 1;
						} 
/////
							} else {
/////
			$tajszam = $hufnyi['tajszam'];
			if (empty($hufnyi['tajszam'])) { $hufnyi['tajszam'] = "<font color=red>N/A</font>";
			} elseif ((strlen($hufnyi['tajszam'])<9) OR ($hufnyi['tajszam']==='123456789')) { $hufnyi['tajszam']= "<font color=red>HIBÁS TAJ</font>";
			} else { $hufnyi['tajszam'];
			}
			
$i ++;
   				if ($i<=3)
   				{
print "<td width='33%'>";
print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$tajszam."'>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['tajszam']."] <b>USZ/".$hufnyi['id']."</b></a><br></td>";
				} else {
echo '</tr><tr>';
print "<td width='33%'>";
print $ii++.". <b><a href='szerkeszt.php?id=".$hufnyi['id']."' title='".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."\nTAJ: ".$tajszam."'>".$hufnyi['vezeteknev']." ".$hufnyi['keresztnev']."</b>  [".$hufnyi['tajszam']."] <b>USZ/".$hufnyi['id']."</b></a><br></td>";
$i = 1;
						}
									}
									}
									
echo '</tr></table>';
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
include("footer.php");
?>