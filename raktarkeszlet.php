<?
require("auth.php");
require("inc.php");
include("adatbazis.php");
echo $header;
echo $bar;
print "<p align='center'><div class='kimutatas'>";
print "<h1>Raktárkészlet</h1>";

print "<i>A lista a ".date('Y.m.d.')." napon érvényes adatok felhasználásával automatikusan készült.</i><p></p></div>";
print "<div class='kimutatas'>";
$raktar_sql = mysql_query("SELECT * FROM raktar_termek ORDER BY termek ASC ") or die(mysql_error());
$count = mysql_num_rows($raktar_sql);
?>
<table width="500" border="0" cellspacing="1" cellpadding="0">
<form name="form1" method="post" action="">
<tr> 
<td>
<table width="500" border="0" cellspacing="1" cellpadding="0">

<tr>
<td align="center">Termék neve</td>
<td align="center">Mennyiség</td>
<td align="center">Egység</td>
</tr>
<tr>
<?
while($raktar_termek = mysql_fetch_array( $raktar_sql )) { ?>
<td align="center"><input name="termek[]" type="text" id="name" value="<? echo $rows['termek']; ?>"></td>
<td align="center"><input name="mennyiseg[]" type="text" id="lastname" value="<? echo $rows['mennyiseg']; ?>"></td>
<td align="center"><input name="egyseg[]" type="text" id="email" value="<? echo $rows['egyseg']; ?>"></td>
<?
}
?>
</tr>
<tr>
<td colspan="4" align="center"><input type="submit" name="Submit" value="Submit"></td>
</tr>
</td>
</form>
</table>
<?

// Check if button name "Submit" is active, do this 
if($Submit){
for($i=0;$i<$count;$i++){
$sql1="UPDATE $tbl_name SET name='$name[$i]', lastname='$lastname[$i]', email='$email[$i]' WHERE id='$id[$i]'";
$result1=mysql_query($sql1);
}
}

if($result1){
header("location:raktarkeszlet.php");
}
														
print "<p></p>";
print "<p align='left' class='noPrint'>".$vissza." ".$nyomtat;
print "</div><p></p>";
include("footer.php");
?>