<div class="col-lg-12">
	<div class="box box-bordered style-primary">
		<div class="box-head">
			<header><h4 class="text-light text-labeled">Hír <strong>Doboz</strong><!--<sup class="badge badge-support2">új</sup>--></h4></header>
										
				<div class="tools">
					<div class="btn-group btn-group-transparent">
												<a class="btn btn-equal btn-sm btn-collapse"><i class="fa fa-angle-down"></i></a>
												<a class="btn btn-equal btn-sm btn-close"><i class="fa fa-times"></i></a>
					</div>
				</div>
		</div>
		<div class="box-body height-8 scroll style-white">
						<form action="adatbevitel.php" method="post">
							<div class="row">
								<div class="box-head">
									<div class="col-lg-8">
										<input type="text" name ="hirfolyam" class="form-control" placeholder="Hozzászólás írása..." required>
									</div>
									
									<div class="col-lg-3"><? include("privat-select.php"); ?></div>
								
									<div class="col-lg-1">
										<button input type="submit" name ="hirfolyam_post" type="button" class="btn btn-info btn-loading-state" data-loading-text="<i class='fa fa-spinner fa-spin'></i> újra..."><i class="fa fa-check-square-o"></i> Ok</button><p></p>
									</div>
								</div>
							</div>
						</form>
							<div class="row">
								<div class="col-lg-12">
									<ul class="list-comments">
			<? 	if ($_SESSION['felhasznalonev'] === "USZSE") { $superuser = ""; } else { $superuser ="WHERE esetkezelo = '".$_SESSION[felhasznalonev]."' OR privat = '".$_SESSION[felhasznalonev]."' OR privat = ''";  }
										$hirfolyam_lista = mysql_query("select * from `kozterulet_hirfolyam` ".$superuser." ORDER BY frissites_datum DESC") or die(mysql_error());
										while($hirfolyam = mysql_fetch_array( $hirfolyam_lista )) {
										$mdhir = md5($hirfolyam['id']);
	$ma = date('Y-m-d');
	$tegnap = date('Y-m-d',strtotime("-1 days"));
	$ketnapja = date('Y-m-d',strtotime("-2 days"));
	$haromnapja = date('Y-m-d',strtotime("-3 days"));
	$hirdatum = substr($hirfolyam['frissites_datum'],0, 10);
if ($hirdatum === $ma) { $datumszoveg = "ma";}
elseif ($hirdatum === $tegnap) { $datumszoveg = "tegnap";}
elseif ($hirdatum === $ketnapja) { $datumszoveg = "2 napja";}
elseif ($hirdatum === $haromnapja) { $datumszoveg = "3 napja";}
else { $datumszoveg = $hirdatum; }
											
if($_SESSION['felhasznalonev'] != $hirfolyam['esetkezelo']) { $hir_torol = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Csak a saját bejegyzések törölhetõk!"><i class="fa fa-trash-o text-support2-alt"> </i></span>'; } else { $hir_torol = '<a onclick="return confirm(\'Hír törlése véglegesen?\');" href="torol_hir.php?id='.$mdhir.'"><i class="fa fa-trash-o"> </i></a>'; } 

$privat = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Privát bejegyzés! Csak a címzett ('.$hirfolyam[privat].') számára látható!"><i class="fa fa-eye"> </i></span>';
$nyilvanos = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Nyilvános bejegyzés. Mindenki láthatja."><i class="fa fa-globe"> </i></span>';

if (empty($hirfolyam['privat'])) { $ikon = $nyilvanos; } else { $ikon = $privat; }

?>

<li>							
<div class="row">
	<div class="col-lg-2"><span class="label label-info"><?= $hirfolyam['esetkezelo']; ?></span> írta:<br /><small><?= $datumszoveg." | ".substr($hirfolyam['frissites_datum'],10, 6); ?></small><br /><?= $hir_torol." ".$ikon; ?></div>
	<div class="col-lg-10"><?= $hirfolyam['szoveg']; ?> - <span class="text-light text-support5-alt"><?= $ikon; ?></span></div>
</div>
</li>
								<? } ?>
									</ul>								
								</div>
							</div>
		</div>
	</div>
</div>