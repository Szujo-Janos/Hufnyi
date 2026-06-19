<? 
$kep = mysql_fetch_array(mysql_query("SELECT * FROM upload_pic WHERE hid = $hufnyi[id]"));

$kep_ell = mysql_query("SELECT * FROM upload_pic WHERE hid = $hufnyi[id]");


if (!mysql_num_rows($kep_ell)) {
	if ($hufnyi['neme']=='nõ') { print "<img src=\"kepek/no.png\" class=\"img-responsive thumbnail\" width=\"64\">"; } else { print $elhunyt_div."<img src=\"kepek/ferfi.png\" class=\"img-responsive thumbnail\" width=\"64\">"; }
								
																			} else {
print "<a href=\"".$kep['file_300']."\" class=\"preview\" title=\"".trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev'])."\" target=\"_blank\"><img src=\"".$kep['file_300']."\" width=\"64\" class=\"img-responsive thumbnail\"></a>";

																				}
?>