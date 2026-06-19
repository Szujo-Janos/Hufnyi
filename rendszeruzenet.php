<?
require("auth.php");
include("inc.php");
include("kapcsolat.php");
	
echo $header;
echo $bar;



$uzenet_lista = mysql_query("SELECT * FROM uzenetek ORDER BY frissites_datum DESC");

		

///szerkeszt

if (ISSET($_GET['szerkeszt'])) {

	print 	"
		<form name='uzenet-szerkeszt' method='post'>
		<table width='100%'>
    		<tr>
        	<td width='90%'>&nbsp;</td>
        	<td width='10%'>&nbsp;</td>
    		</tr>
		";
	
	$uzenet_lista = mysql_query("SELECT * FROM uzenetek WHERE id=".$_GET[id]."");
	$uzenetek = mysql_fetch_array($uzenet_lista);
										
	$uzi = $uzenetek['uzenet'];

	$opciok = "<a href='?ment&id=".$uzenetek[id]."'><i class='icon-save' title='Mentés'></i></a><br>";

	print 	"
    		<tr>
        	<td><textarea name='uzenet' rows='11' cols='100%'>".$uzi."</textarea></td>
        	<td>".$opciok."</td>
    		</tr>
		";

	print "</form></table>";
	include("footer.php");	
exit;					
	
}
//// szerkeszt vége



print "

<table width='100%'>
    <tr>
        <td width='90%'>&nbsp;</td>
        <td width='10%'>&nbsp;</td>
    </tr>
";

while($uzenetek = mysql_fetch_array($uzenet_lista)) {

$uzi = $uzenetek['uzenet'];
$opciok = "<a href='?szerkeszt&id=".$uzenetek[id]."'><i class='icon-edit' title='Szerkesztés'></i></a><br>";

print "
    <tr>
        <td>".$uzi."</td>
        <td>".$opciok."</td>
    </tr>

";

}
print "</table>";
include("footer.php");
?>