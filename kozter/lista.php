
	<div class="col-xs-12">
		<div class="box">
			<div class="form-group">
			<!--	<div class="col-lg-9 col-sm-10"> -->
					<select class="form-control select2-list" name="ugyfel">
						<option value="">Ügyfél kiválasztása</option>
<?					$ma = date('Y-m-d');
					$nevlista_query = mysql_query("SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE hufnyi.krizis_kozter = '1' AND reszletek.tea = 'igen' GROUP BY hufnyi.id ORDER BY hufnyi.vezeteknev, hufnyi.keresztnev") or die(mysql_error());
						while($nevlista = mysql_fetch_array( $nevlista_query )) {
			$nevlista['szul_ido'] = substr($nevlista['szul_ido'],0,4);
	/*
			
			$ellenorzes = mysql_query("SELECT * FROM kozterulet_reszletek WHERE uid = '".$nevlista[id]."' AND datum = '$ma' AND statusz < 3 ");
			$ellenorzes_tea = mysql_query("SELECT * FROM reszletek WHERE id = '".$nevlista[id]."' AND tea = 'igen' AND adatbazis IN ('5','6') AND frissites_datum = '".$ma."' ");
		
			if ((!mysql_num_rows($ellenorzes)) AND (!mysql_num_rows($ellenorzes_tea)))  {
	*/
    			
						print "<option ".$selected." value='".$nevlista['id']."'>".$nevlista['vezeteknev']." ".$nevlista['keresztnev']." (".$nevlista['szul_ido'].")</option>";
													
	// }
							}
?>
					</select>
			<!--	</div> -->
			</div>

		</div>
	</div>
