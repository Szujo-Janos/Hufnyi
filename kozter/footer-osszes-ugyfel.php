
	<div class="col-lg-12">
			<div class="box box-underline style-transparent">
				<div class="box-head">
					<header><h4 class="text-light"><i class="fa fa-align-left text-sm fa-calendar"></i> <?= date('Y.m.d',strtotime("-2 days"))." - ".date('Y.m.d.'); ?></h4></header>
				</div>
			
			<p class="lead">Nem látott ügyfelek:</p>

									
										<table id="datatable1" class="table table-hover">
											<thead>
												<tr>
													<th>Státusz</th>
													<th class="sort-alpha">Ügyfél</th>
												
													 
												</tr>
											</thead>
											<tbody>
							<?
							$ma = date('Y-m-d');
							$tegnapelott = date('Y-m-d',strtotime("-2 days"));
							$haromnapja = date('Y-m-d',strtotime("-3 days"));

							$ossz_lista_u = mysql_query("SELECT * FROM hufnyi WHERE krizis_kozter = '1' AND id NOT IN ( SELECT uid FROM kozterulet_reszletek WHERE datum BETWEEN '".$tegnapelott."' AND '".$ma."' AND statusz != '3') ORDER BY vezeteknev;");
					

								
							if((mysql_num_rows($ossz_lista_u)==0)) { ?>
									<tr>
													<td><span data-toggle="tooltip" data-placement="right" title="" data-original-title="Köszönjük."><span class="label label-success"><i class="fa  fa-check"> </li></span></td>
													<td><strong>Az összes kiemelt ügyfelet sikerült elérni.</strong></td>
													
												</tr>
													<? }


						
							while($osszes_lista_u = mysql_fetch_array( $ossz_lista_u )) { 
									
									
									
												?><tr>
													<td><span data-toggle="tooltip" data-placement="right" title="" data-original-title="Nem látott ügyfél"><span class="label label-danger"><i class="fa  fa-ban"> </li></span></td>
													<td><strong><?= $osszes_lista_u['vezeteknev']." ".$osszes_lista_u['keresztnev']; ?></strong></td>
													
												</tr>
							<? } ?>
	
											</tbody>
										</table>
									


				</p>
			
			</div>
	</div>