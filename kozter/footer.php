
	<div class="col-lg-12">
			<div class="box box-underline style-transparent">
				<div class="box-head">
					<header><h4 class="text-light"><i class="fa fa-align-left text-sm fa-calendar"></i> <?= date('Y.m.d.'); ?></h4></header>
				</div>
			
				<p class="lead">A mai napon a következõ ügyfelekkel volt kapcsolat:</p>

									
										<table id="datatable1" class="table table-hover">
											<thead>
												<tr>
													<th>Státusz</th>
													<th class="sort-alpha">Helyszín</th>
													<th>Rögzítés idõponja</th>
													<th class="sort-alpha">Esetgazda</th>
													<th><a href='#' id='example' rel='popover' data-placement='top' data-content='A hibásan felvitt adatokat kérjük törölni.' data-original-title='ADATOK RÖGZÍTÉSÉNEK TÖRLÉSE'>Opció</a>
</th>

												</tr>
											</thead>
											<tbody>
							<?
							
							if (!ISSET($_GET['datum'])) {  $ma = date('Y-m-d'); } else { $ma = $_GET['datum']; }

							$esetkezeles_lista = mysql_query("select * from `kozterulet_reszletek` WHERE datum = '".$ma."' ORDER BY frissites_datum DESC") or die(mysql_error());
							while($krizis_lista = mysql_fetch_array( $esetkezeles_lista )) { 
									
								$uid = $krizis_lista['uid'];
								$kid = $krizis_lista['kid'];
								
								$x = mysql_query("select * from `hufnyi` where `id` = '".$uid."' ") or die(mysql_error());
								$hufnyi = mysql_fetch_assoc( $x );
							//USZSE kiiratása
								$legacy_db_user_query=mysql_query("SELECT * FROM members WHERE username = '".$krizis_lista['esetkezelo']."'");
								$legacy_db_user = mysql_fetch_array($legacy_db_user_query);

					if(($legacy_db_user['kozter']<1)AND($legacy_db_user['username']!="USZSE")OR(($legacy_db_user['username']==="Krízisautó")OR($legacy_db_user['username']==="Diszpécser"))) { $legacy_db_user_kiir =" <small>(USZSE)</small>"; } else { $legacy_db_user_kiir=""; }
								
									
								$helyszin_x = mysql_query("select * from `kozterulet` where `k_id` = '".$kid."' ") or die(mysql_error());
								$helyszin = mysql_fetch_assoc( $helyszin_x );
								if ($krizis_lista['kid'] < 1) { $helyszin['kozterulet'] = "N/A"; }
								if ($krizis_lista['uid'] < 1) { $hufnyi['vezeteknev'] = "N/A"; }
								
								$tid = md5($krizis_lista['id']);
							//	$kivesz = '<a href="kivesz.php?id='.$tid.'"><i class="fa fa-suitcase text-info"> </i></a>';
									
									if($_SESSION['felhasznalonev'] != $krizis_lista['esetkezelo']) { $torol = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Csak a saját bejegyzések törölhetõk!"><i class="fa fa-trash-o text-support2-alt"> </li>'; } else { $torol = '<a onclick="return confirm(\'Bejegyzés törlése véglegesen?\');" href="torol.php?id='.$tid.'"><i class="fa fa-trash-o text-success"> </li></a>'; }

									if ($krizis_lista['statusz'] == 1) { $statusz = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="'.$nyelv['ZOLD_GOMB'].'"><span class="label label-success"><i class="fa fa-check"> </li></span>'; }
									if ($krizis_lista['statusz'] == 2) { $statusz = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="'.$nyelv['NARANCS_GOMB'].'"><span class="label label-warning"><i class="fa fa-exclamation-circle"> </li></span>'; }
									if ($krizis_lista['statusz'] == 3) { $statusz = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="'.$nyelv['PIROS_GOMB'].'"><span class="label label-danger"><i class="fa  fa-exclamation-triangle"> </li></span>'; }
												?><tr>
													<td><?= $statusz; ?></td>
													<td><span data-toggle="tooltip" data-placement="right" title="" data-original-title=" <?= $hufnyi['vezeteknev']." ".$hufnyi['keresztnev']; ?>"><?= $helyszin['kozterulet']; ?></td>
													<td><?= substr($krizis_lista['frissites_datum'],10, 6); ?></td>
<td><strong><?= $krizis_lista['esetkezelo'].$legacy_db_user_kiir; ?></strong></td>
													<td><?= $torol; ?></td>
												</tr>
							<? } ?>

											</tbody>
										</table>
									


				</p>
			
			</div>
	</div>