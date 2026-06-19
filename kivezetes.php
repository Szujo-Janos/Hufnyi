<?	
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;

				if(empty($_GET)) { die("Így nem lehet!"); }

	if (!empty($_POST)) {

		$kivezetes = "INSERT INTO `kivezetes` (`id`, `helyszin`, `adatbazis`, `datum`, `esetkezelo`, `intezmeny_id`) VALUES ('$_POST[id]', '$_POST[helyszin]', '$_POST[adatbazis]', '$_POST[datum]', '$esetkezelo', '$intezmeny_id');";
		mysql_query($kivezetes);
		header('Location: index.php' );

 					} else { 
	$hufnyix = mysql_query("SELECT * FROM hufnyi WHERE id = $_GET[id] LIMIT 1");
	$hufnyi = mysql_fetch_assoc($hufnyix);
	
print '
<form  method="post">
 	<table id="pattern-style-a" align="center">
       	 	<thead>
        		<tr>
				<th>Ügyfél neve</th>
				<th>Honnan / Hova</th>
				<th>Kivezetés dátuma</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td><h2>'.$hufnyi[vezeteknev].' '.$hufnyi[keresztnev].'</h2></td>
				<td>
					<select name = "adatbazis">
  						<option value="5">Utca 1</option>
						<option value="6">Utca 2</option>
						<option value="7">Utca 3</option>
					</select>
				<select name = "helyszin">
  					<option value="ÉMH">ÉMH</option>
					<option value="Konténer">Konténer</option>
					<option value="Család">Család</option>
					<option value="Kiskert">Kiskert</option>
					<option value="Idõsek">Idõsek otthona</option>
					<option value="Rehab">Rehab szálló</option>
  					<option value="ÁSZ">ÁSZ</option>
  					<option value="HÁO">HÁO</option>
  					<option value="Albérlet">Albérlet</option>
				</select>
				</td>
				<td><input type="text" name="datum" value="'.date('Y-m-d').'"></td>
			</tr>
			<tr>
				<td><input type="submit" value="Kivezetés beállítása"><input type="hidden" name="id" value="'.$_GET[id].'"></td>
			</tr>
		</tbody>
	</table>
</form>
';

			}

						
?>