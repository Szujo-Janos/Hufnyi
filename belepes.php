<? 
include("inc.php");
print $header;
?><p></p><p></p>
<p align="center"><img src="kepek/hufnyi_logo.png" border="0" width="200"></p>
<form name="form1" method="post" action="checklogin.php">
<table id="pattern-style-a" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF" align="center">
<thead>        <tr>
            <th colspan="3">
                <strong><font color="#7688A1"><i class="icon-lock-filled"></i> <?= "HÜFNYI&trade; Adminisztrációs felület"; ?></font></strong></th>
</thead>
        </tr>
<tbody><tr>
                    <td>
                        <p align="right">Felhasználónév</p>
                    </td>
<td> </td>
<td><input name="myusername" type="text" id="myusername" maxlength="30"></td>
</tr>
<tr>
                    <td>
                        <p align="right">Jelszó</p>
                    </td>
<td> </td>
<td><input name="mypassword" type="password" id="mypassword" maxlength="15"></td>
</tr>
        <tr>
            <th colspan="3">
                <input type="submit" name="Submit" value="Belépés">
				<input type="hidden" name="intezmeny_id" value="1366354430">
            </th>
        </tr>
</tbody>
</table></form>
<? include("footer.php"); ?>