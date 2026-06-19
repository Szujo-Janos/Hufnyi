<?
include("inc.php");

//$orvos = mysql_fetch_array(mysql_query("select * from hufnyi WHERE id = '".$_GET[id]."'")) or die(mysql_error());
$orvos = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE hufnyi.id = '".$_GET[id]."' GROUP BY hufnyi.id")) or die(mysql_error());

if ($orvos['telepules'] = 6) $orvosnev = "Example Doctor 1 | Tel: (00) 000 000";
if ($orvos['telepules'] = 5) $orvosnev = "Example Doctor 1 | Tel: (00) 000 000";
if ($orvos['telepules'] = 2) $orvosnev = "Example Doctor 3 | Tel: (00) 000 000";
if ($orvos['telepules'] = 3) $orvosnev = "Example Doctor 2 | Tel: (00) 000 000";
if ($orvos['telepules'] = 4) $orvosnev = "Example Doctor 4 | Tel: (00) 000 000";


print $orvosnev."    ".$orvos['telepules'];
?>