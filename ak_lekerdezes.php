<?
			$mysqli = new mysqli('localhost','hufnyi_db','CHANGE_ME_DB_PASSWORD','hufnyi_db');

			if ($results = $mysqli->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('11', nyujtott_szolg)")) {
			$row_cnt = $results->num_rows;
			printf("Result set has %d rows.\n", $row_cnt);
			$results->close();
																											}											
																?>