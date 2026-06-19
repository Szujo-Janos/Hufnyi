<? include("kapcsolat.php");
	include("inc.php"); 
	require("auth.php"); ?>
<? 	// $x = mysql_query("SELECT * FROM hufnyi WHERE id='$id'") or die(mysql_error());
	$x = mysql_query("select * from `hufnyi` where `id` = '$_GET[id]'") or die(mysql_error());
	$hufnyi = mysql_fetch_assoc( $x ); 
?>
<? include("qr.php"); ?>
<?= $header; ?>
<body>
<table border="0" style="background-image:url('kepek/back.jpg'); background-repeat:repeat-y; background-attachment:fixed; border-width:3px; border-color:black; border-style:solid;" cellspacing="5" bordercolordark="white" bordercolorlight="black" cellpadding="0">
    <tr>
        <td height="302" align="center" valign="middle" colspan="3" style="margin-top:2px; margin-bottom:2px;">
            <table cellspacing="3" bordercolordark="white" bordercolorlight="black" cellpadding="3" border="0" width="100%" height="206">
    <tr>
        <td style="background-color:white; margin-top:2px; margin-bottom:2px;" height="153">
            <p align="center"><?$kep = mysql_fetch_array(mysql_query("SELECT * FROM upload_pic WHERE hid = $hufnyi[id]"));
$kep_ell = mysql_query("SELECT * FROM upload_pic WHERE hid = $hufnyi[id]");
if (!mysql_num_rows($kep_ell)) {
	if ($hufnyi['neme']=='nõ') { print "<img src=\"kepek/no.png\" width=\"32\">"; 
	} else { print "<img src=\"kepek/ferfi.png\" width=\"32\">"; }
								} else {
print "<a href=\"".$kep['file_300']."\" class=\"preview\" title=\"".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."\" target=\"_blank\"><img src=\"".$kep['file_300']."\" width=\"100\"></a>";
}?>  </p>
        </td>
        <td style="margin-top:2px; margin-bottom:2px;" height="153">
            <h2 align="right"><b><? print $hufnyi['vezeteknev'].' '.$hufnyi['keresztnev'];?>
</b></h2>
            <p align="right"><u>Anyja neve:</u> <b><? print $hufnyi['anyja_vezeteknev'].' '.$hufnyi['anyja_keresztnev'];?></b><br>
<u>Születési hely, idõ:</u> <b>        <? $city_data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id = '".$hufnyi[szul_hely]."'") or die(mysql_error());

	$varos = mysql_fetch_array( $city_data );
    print $varos['cit_name'];
						
	?>,<?= $hufnyi['szul_ido'];?></b><br>
<u>TAJ száma:</u> <b>        <?= $hufnyi['tajszam'];?><br>
</b><u>Felhasználható</u>: <b><?= date('Y').".06.01. (+7 nap)"; ?></b><br>
<u>Igazolványszám</u>: <b>HI<?= date('y');?><?= $hufnyi['id'];?></b></p>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="background-color:black; margin-top:2px; margin-bottom:2px;" height="36">
            <h2 align="center">
                <p align="center"><font color="white">IDEIGLENES HAJLÉKTALAN IGAZOLVÁNY</font></p>
            </h2>
        </td>
    </tr>
</table>

            <p>Ezt az igazolványt az <b>Utcai Szociális Segítõk Egyesülete</b> állította ki és <br>
ezzel igazolja <b><? print $hufnyi['vezeteknev'].' '.$hufnyi['keresztnev'];?>
</b> hajléktalan személy regisztrációját<br>
(<? if ($hufnyi['regisztracio_ideje'] >= '1991-08-01') {
														print $hufnyi['regisztracio_ideje'];
														} else {
														print "1992-01-05";
														}
														?> óta) és folyamatos gondozását.</p>
        </td>
    </tr>
    <tr>
        <td align="center" valign="middle" rowspan="3" style="margin-top:2px; margin-bottom:2px;">
            <p>Kérjük, ha megtalálta, vagy segítség esetén hívja a</p>
            <h1 align="center">
                <p>34/511-028</p>
            </h1>
            <p>diszpécserszámot. Köszönjük.</p>
            <p>Kelt: Tatabánya, <?= date('Y.m.d.');?></p>
        </td>
        <td align="center" valign="middle" colspan="2" style="margin-top:2px; margin-bottom:2px;">
            <p><b>ÉRVÉNYESSÉG (<?= date('Y'); ?>.)</b></p>
        </td>
    </tr>
    <tr>
        <td align="center" valign="middle" style="margin-top:2px; margin-bottom:2px;">
            <p>01-02-03. hó</p>
        </td>
        <td align="center" valign="middle" style="margin-top:2px; margin-bottom:2px;">
            <p>04-<b><u>05</u></b>-06. hó</p>
        </td>
    </tr>
    <tr>
        <td align="center" valign="middle" style="margin-top:2px; margin-bottom:2px;">
            <p>07-08-09. hó</p>
        </td>
        <td align="center" valign="middle" style="margin-top:2px; margin-bottom:2px;">
            <p>10-11-12. hó</p>
        </td>
    </tr>
</table>
<p> </p>
</body>
</html>
<? mysql_close(); ?>