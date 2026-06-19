<table id="pattern-style-a" border="0"><tr>        <td colspan="2">
            <p align="center"><b>Kitöltött &uacute;tvonal</b></p>
        </td>
</tr>
<?  $i = 0;
	$i = $i +1;
$qq = mysql_query("SELECT * FROM teruleti_munka WHERE frissites_datum = '".date('Y-m-d')."' AND adatbazis = '".$_GET['adatbazis']."' AND tipus = '1' ORDER BY hid") or die(mysql_error());
	while($v = mysql_fetch_array( $qq )) { ?>
<tr>
        <td>
<? $qqq = mysql_query("SELECT * FROM helyszin WHERE hid = '".$v['hid']."'") or die(mysql_error());
$vv = mysql_fetch_array( $qqq );
print $i++.". ".$vv[helyszin]; ?>
        </td>
        <td><?= $ok; ?></td>
    </tr><? } ?>
</table>