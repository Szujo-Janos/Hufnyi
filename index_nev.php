<?


$elhunyt_aktiv = '<i class="icon-religious-christian" title="Elhunyt"></i><strike><strong>'.trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev]).'</strong></strike><br>';
$elhunyt_inaktiv = '<i class="icon-religious-christian" title="Elhunyt"></i><strike><strong>'.trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev]).'</strong></strike><br>';
$aktiv = '<a href="'.$baseurl.'/adatbevitel.php?csere='.$csere.'&id='.$hufnyi[id].'&adatbazis='.$_GET[adatbazis].$melyiknap.'" title="Fel a listára!"><strong>'.trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev]).'</strong></a><br>';
$inaktiv = '<a href="'.$baseurl.'/adatbevitel.php?csere='.$csere.'&id='.$hufnyi[id].'&adatbazis='.$_GET[adatbazis].$melyiknap.'" onClick="return confirm(\'Az ügyfél eddig inaktív volt! Nézd meg, van-e esetfelelõse!\')" title="Fel a listára!"><strong>'.trim($hufnyi[vezeteknev]).' '.trim($hufnyi[keresztnev]).'</strong></a><br>';


	if ($szolgaltatas_db > 0) 	{
			
		if ($hufnyi['elhunyt'] == 'igen')	 { $elhunyt_aktiv;	} else { $aktiv; }

					} else {

		
		if ($hufnyi['elhunyt'] == 'igen')	 { $elhunyt_inaktiv;	} else { $inaktiv; }
						
						}

?>