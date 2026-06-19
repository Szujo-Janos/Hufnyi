<select class="form-control select2-list" name="privat">
	<option value="">Mindenki láthatja</option>
	<optgroup label="Privát üzenetben neki">
	<option value="USZSE">USZSE</option>

<? $userek_query = mysql_query("SELECT * FROM members WHERE aktiv = 1 AND kozter = 1 AND username != '".$_SESSION[felhasznalonev]."'"); 

	while($userek=mysql_fetch_array($userek_query)) { ?>
		<option value="<?= $userek['username']; ?>"><?= $userek['username']; ?></option>
		<? } ?>												
	</optgroup>
</select>