<?
	require("auth.php");
	require("inc.php");
	echo $header;
	echo $bar;
	include("adatbazis.php");
$xx = 1;
	print "<p align='center'><div class='kimutatas'>";
	print "<h1>A HÜFNYI&trade; rendszerében lévõ fényképes ügyfelek listája:</h1>";
	print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
	print "<div class='kimutatas_no'>";
		$sql = mysql_query("select * from upload_pic INNER JOIN hufnyi ON hufnyi.id=upload_pic.hid ORDER BY vezeteknev ASC ") or die(mysql_error());
			while($hufnyi = mysql_fetch_array( $sql )) {
			

			
	print "<a href=\"".$hufnyi['file_300']."\" class=\"preview\" title=\"".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."\" target=\"_blank\"><img class=\"".$elhunyt."\"  src=\"".$hufnyi['file_150']."\" width = \"70\"></a> ";
$i = 1;
						} 
	print "<p></p>";
	print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
	print "</div><p></p>";
	include("footer.php");
?>
