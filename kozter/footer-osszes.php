
	<div class="col-lg-12">
			<div class="box box-underline style-transparent">
				<div class="box-head">
					<header><h4 class="text-light"><i class="fa fa-align-left text-sm fa-calendar"></i> <?= date('Y.m.d',strtotime("-2 days"))." - ".date('Y.m.d.'); ?></h4></header>
				</div>
			
			<p class="lead">Eredménytelenül, vagy egyáltalán nem látogatott helyszínek:</p>

									
										<table id="datatable1" class="table table-hover">
											<thead>
												<tr>
													<th>Státusz</th>
													<th class="sort-alpha">Helyszín</th>
												
													 
												</tr>
											</thead>
											<tbody>
							<?
							$ma = date('Y-m-d');
							$tegnapelott = date('Y-m-d',strtotime("-2 days"));
							$haromnapja = date('Y-m-d',strtotime("-3 days"));

							$ossz_lista = mysql_query("SELECT * FROM kozterulet WHERE k_id < '900' AND k_id NOT IN ( SELECT kid FROM kozterulet_reszletek WHERE datum BETWEEN '".$tegnapelott."' AND '".$ma."' AND statusz != 3);");

								
							if(mysql_num_rows($ossz_lista)==0) { ?>
									<tr>
													<td><span data-toggle="tooltip" data-placement="right" title="" data-original-title="Köszönjük."><span class="label label-success"><i class="fa  fa-check"> </li></span></td>
													<td><strong>Az összes fontos helyszínt sikerült elérni.</strong></td>
													
												</tr>
													<? }


						
							while($osszes_lista = mysql_fetch_array( $ossz_lista )) { 
									
									
									
												?><tr>
													<td><span data-toggle="tooltip" data-placement="right" title="" data-original-title="Eredménytelenül, vagy egyáltalán nem látogatott helyszín!"><span class="label label-danger"><i class="fa  fa-ban"> </li></span></td>
													<td><strong><?= $osszes_lista['kozterulet']; ?></strong></td>
													
												</tr>
							<? } ?>
	
											</tbody>
										</table>
									


				</p>
			
			</div>
	</div>