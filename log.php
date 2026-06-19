<?
require("auth.php");
require("inc.php");
echo $header;
echo $bar;
include("adatbazis.php");
$teljes_lista = "<a href='?teljes'>Belépések nyilvántartása</a>";

$rec_limit = 1000;
print "<p align='center'><div class='kimutatas'>";
print "<h1>A HÜFNYI&trade; rendszerében lévõ mozgások listája:</h1>";
print "<i>A kimutatás a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
print "<div class='kimutatas_no'>";
//$sql = mysql_query("select * from hufnyi WHERE szolgalat = 0 ORDER BY vezeteknev ASC ") or die(mysql_error());
//$sql = mysql_query("select * from hufnyi WHERE tartozkodasi_helye = 0 ORDER BY vezeteknev ASC ") or die(mysql_error());
$sql = "SELECT count(id) FROM log ";
$retval = mysql_query( $sql );
if(! $retval )
{
  die('Could not get data: ' . mysql_error());
}
$row = mysql_fetch_array($retval, MYSQL_NUM );
$rec_count = $row[0];

if( isset($_GET{'page'} ) )
{
   $page = $_GET{'page'} + 1;
   $offset = $rec_limit * $page ;
}
else
{
   $page = 0;
   $offset = 0;
}
$left_rec = $rec_count - ($page * $rec_limit);

$sql = mysql_query("select * from log ORDER BY belepes DESC LIMIT $offset, $rec_limit") or die(mysql_error());
$row = mysql_fetch_array($sql, MYSQL_NUM );

if( isset($_GET{'page'} ) )
{
   $page = $_GET{'page'} + 1;
   $offset = $rec_limit * $page ;
}
else
{
   $page = 0;
   $offset = 0;
}
$left_rec = $rec_count - ($page * $rec_limit);

$rec_count = $row[0];

/// sorszám kiírás
if (ISSET($_GET['page'])) {
						$ssz = (abs($rec_limit * ($_GET['page'] - 1))) + 1; 
						
												} else {
						$ssz = 1;
														} 


while($hufnyi = mysql_fetch_array( $sql )) {
		
print $ssz++.". ".$hufnyi['belepes']." | ".$hufnyi['esetkezelo']." | <a href='".$hufnyi['url']."'>".$hufnyi['url']."</a><br>";
				
}
if( $page > 0 )
{
   $last = $page - 2;
   print "<p></p>";
   echo "<a href=\"$_PHP_SELF?page=$last\">Elõzõ 1000 rekord</a> | ";
   echo "<a href=\"$_PHP_SELF?page=$page\">Következõ 1000 rekord</a>";
}
else if( $page == 0 )
{
print "<p></p>";
print "<p></p>";
   echo "<a href=\"$_PHP_SELF?page=$page\">Következõ 1000 rekord</a>";
}

else if( $left_rec < $rec_limit )
{
   $last = $page - 2;
   print "<p></p>";
   echo "<a href=\"$_PHP_SELF?page=$last\">Elõzõ 1000 rekord</a>";
}
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat." ".$teljes_lista."</p>";
print "</div><p></p>";
include("footer.php");
?>