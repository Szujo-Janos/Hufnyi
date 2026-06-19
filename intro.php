<? 
	require("auth.php");
	require("inc.php");
	print $header;
	print $bar;
?>
<h1 align="center"><img src="kepek/hufnyi_logo.png" border="0" width="200"></h1>
<div class="buttons">
    <p align="center">
<a href="index.php?adatbazis=2">Ügyfélfogadás</a>
<a href="index.php?adatbazis=3">Nappali melegedõ</a>
<a href="index.php?adatbazis=4">Idõszakos férõhely</a>
<a href="index.php?adatbazis=5">Utcai szociális munka szolgálat 1</a>
<a href="index.php?adatbazis=6">Utcai szociális munka szolgálat 2</a>
<a href="index.php?adatbazis=7">Utcai szociális munka szolgálat 3</a>
<a href="index.php?adatbazis=9">Munkavállalási tanácsadás</a>
<a href="index.php?adatbazis=10">Krízisügyelet</a>
<a href="kozter/"><font color="FF0000">Krízis köztér nyilvántartás</font></a>
</p>
</div>
<? include("footer.php"); ?>