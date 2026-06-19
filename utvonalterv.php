<?

	require("auth.php");
	require("inc.php");
	echo $header;
	echo $bar;

if (($_GET[adatbazis]) == 5) {
    $csere = "gondozo_1";
	$szolg = "Utcai szociális munka szolgálat 1";
	$reszletek = "gondozo-1-tablazat.php";
} elseif (($_GET[adatbazis]) == 6) {
    $csere = "gondozo_2";
	$szolg = "Utcai szociális munka szolgálat 2";
	$reszletek = "gondozo-2-tablazat.php";
} elseif (($_GET[adatbazis]) == 7) {
    $csere = "gondozo_3";
	$harmas = 'AND nap ='.$code;
	$szolg = "Utcai szociális munka szolgálat 3";
	$reszletek = "gondozo-3-tablazat.php";
} 

if (!ISSET($_GET[adatbazis])) { ?>
<p align='center'><div class='kimutatas'><h1>Útvonalterv</h1></div><p align='center'><div class='kimutatas'><form name="form1"><p>Melyik szolgáltatásban keressük <select name="adatbazis" size="1"><option value="5">Utca 1</option><option value="6">Utca 2</option><option value="7">Utca 3</option></select><input type="submit" name="ok" value="Ok"></p></form></div>
<?
} else{
			print "<p align='center'><div class='kimutatas'><h1>Útvonalterv (".$szolg.")</h1></div>";
			print "<p align='center'><div class='kimutatas_nagyobb'>";
	if ($_GET[adatbazis]=='7') {
	
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 1 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Hétfõ</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	print "</ul>";
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 2 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Kedd</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	print "</ul>";
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 3 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Szerda</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	print "</ul>";
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 4 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Csütörtök</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	print "</ul>";
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 5 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Péntek</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	print "</ul>";
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 6 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Szombat</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	print "</ul>";
	
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 7 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Vasárnap</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." ) - ".$varosx['cit_id']."</li>";
						}
	
	} elseif (($_GET[adatbazis]=='6') || ($_GET[adatbazis]=='5')) {
	
	$city_data = mysql_query("SELECT * FROM helyszin WHERE adatbazis = '$_GET[adatbazis]' AND nap = 0 ORDER BY hid ASC ") or die(mysql_error());
	print "<b>Hétfõ - Vasárnap</b><ul>";
	while($varos = mysql_fetch_array( $city_data )) { 
	$data = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$varos['cit_id']."' ");
	$varosx = mysql_fetch_array( $data );
    print "<li>".$varos['helyszin']." ( ".$varosx['cit_name']." )</li>";
						}
	
	} else {
	header("refresh: 0; utvonalterv.php");
	}
	}
	
	
	
	print "</ul>";
	print '</div>';
	print "<p align='left' class='noPrint'><a href='utvonalterv.php'>Vissza</a> | ".$nyomtat."</p>";
//	include("ujmenu.php");
	include("footer.php");
?>