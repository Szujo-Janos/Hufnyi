
	<div class="col-lg-12">
		<div class="box">
			<div class="form-group">
					<select class="form-control select2-list" name="helyszin">
						<option value="">Helyszín kiválasztása</option>
<?
					$helylista_query = mysql_query("SELECT * FROM kozterulet ORDER BY kozterulet") or die(mysql_error());
						while($helylista = mysql_fetch_array( $helylista_query )) {
    			
						print "<option ".$selected." value='".$helylista['k_id']."'>".$helylista['kozterulet']."</option>";
													}

?>
					</select>
			</div>

		</div>
	</div>
