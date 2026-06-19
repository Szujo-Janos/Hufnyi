<? require("auth.php"); 
if (ISSET($_GET['on'])) {
				$kesz= "	
													<script>
														$(document).ready(function() {
															// show when page load
															toastr.warning('Sikeres törlés!');
														});
													</script>
												";
			//	header('refresh: 0; krizisugyelet.php');
			}
if (ISSET($_GET['off'])) {
	$kesz= "	
													<script>
														$(document).ready(function() {
															// show when page load
															toastr.danger('Sikertelen törlési kísérlet!');
														});
													</script>
												";
			}
?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="iso-8859-2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>II/ 3. számú melléklet: Elszámolás és tevékenység dokumentációs adatlap: alacsonyküszöbű szolgáltatásoknál naponta vezetendő</title>

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
    <!--<link rel="shortcut icon" type="image/ico" href="favicon.ico" />-->

    <!-- Vendor styles -->
	<link rel="stylesheet" href="v4/vendor/fontawesome/css/font-awesome.css" />
    <link rel="stylesheet" href="v4/vendor/metisMenu/dist/metisMenu.css" />
    <link rel="stylesheet" href="v4/vendor/animate.css/animate.css" />
    <link rel="stylesheet" href="v4/vendor/bootstrap/dist/css/bootstrap.css" />
    <link rel="stylesheet" href="v4/vendor/xeditable/bootstrap3-editable/css/bootstrap-editable.css" />
    <link rel="stylesheet" href="v4/vendor/select2-3.5.2/select2.css" />
    <link rel="stylesheet" href="v4/vendor/select2-bootstrap/select2-bootstrap.css" />
    <link rel="stylesheet" href="v4/vendor/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css" />
    <link rel="stylesheet" href="v4/vendor/bootstrap-datepicker-master/dist/css/bootstrap-datepicker3.min.css" />
    <link rel="stylesheet" href="v4/vendor/awesome-bootstrap-checkbox/awesome-bootstrap-checkbox.css" />
    <link rel="stylesheet" href="v4/vendor/clockpicker/dist/bootstrap-clockpicker.min.css" />
    <link rel="stylesheet" href="v4/vendor/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css" />
	<link rel="stylesheet" href="v4/vendor/sweetalert/lib/sweet-alert.css" />
    <link rel="stylesheet" href="v4/vendor/toastr/build/toastr.min.css" />
	<link rel="stylesheet" href="v4/top/css/style.css"> <!-- Gem style -->
	<script src="v4/top/js/modernizr.js"></script> <!-- Modernizr -->

<style type="text/css">
   body { background: #E0EAF1 !important; } 
</style>


    <!-- App styles -->
    <link rel="stylesheet" href="v4/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="v4/fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="v4/styles/style.css">

</head>
<body>

<?php

	
	$servername = "localhost";
	$username = "hufnyi_db";
	$password = "CHANGE_ME_DB_PASSWORD";
	$dbname = "hufnyi_db";

	// Create connection
	$conn = mysqli_connect($servername, $username, $password, $dbname);
//	mysqli_query("SET NAMES 'latin2'");

	// Check connection
	if (!$conn) {
		die("Connection failed: " . mysqli_connect_error());
	}
	if (ISSET($_POST['submit'])) {
			/// adatok
			$esetkezelo = $_SESSION['felhasznalonev'];

			$checkBox = implode(',', $_POST['nyujtott_szolg']);
			$azonosito = $_POST['azonosito'];
			$azonosito = strtoupper($azonosito);
			
			

			$sql = "INSERT INTO alacsonykuszob (esetkezelo, helyszin_sorszama, datum, szolg_ig_vevo_neme, szolg_ig_vevo_uj, azonosito, szolg_ig_vev_eletkor, nyujtott_szolg, egyeb_nyujtott_eszkoz, eltoltott_ido, tu_h, tu_v) VALUES ('".$esetkezelo."', '".$_POST['helyszin_sorszama']."', '".$_POST['datum']."', '".$_POST['szolg_ig_vevo_neme']."', '".$_POST['szolg_ig_vevo_uj']."', '".$azonosito."', '".$_POST['szolg_ig_vev_eletkor']."', '".$checkBox."', '".$_POST['egyeb_nyujtott_eszkoz']."', '".$_POST['eltoltott_ido']."', '".$_POST['tu_h']."', '".$_POST['tu_v']."');";

			if (mysqli_multi_query($conn, $sql)) {
				$kesz= "	
													<script>
														$(document).ready(function() {
															// show when page load
															toastr.success('Sikeres rögzítés!');
														});
													</script>
												";
			} else {
				$kesz= "	
													<script>
														$(document).ready(function() {
															// show when page load
															toastr.danger('Hiba, a rögzítés sikertelen!');
														});
													</script>
												"; 
			//	echo "Error: " . $sql . "<br>" . mysqli_error($conn);
			}
			mysqli_set_charset($conn,"latin2");
			
	}
	mysqli_close($conn);
	header('Location: '.$_SERVER['REQUEST_URI']);
?>
<div class="row">
 <!--   <div class="col-md-10 col-md-offset-1"> -->
	<div class="col-lg-12">
	<div class="color-line"></div>
        <div class="hpanel">
            <div class="panel-heading hbuilt">
			
					<div class="pull-right">
						<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">
							<i class="fa fa-upload"> </i> Új sor rögzítése
						</button>
						<a class="btn btn-warning2 btn-md" data-toggle="tooltip" href="https://hufnyi.hu" data-placement="bottom" title="Vissza a Hüfnyibe"><i class="fa fa-home"> </i></a>
						
						<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="color-line"></div>
									<div class="modal-header text-center">
										<h4 class="modal-title">ADATFELVITEL</h4>
										<small class="font-bold">A felvitt sorokat nem lehet szerkeszteni a rögzítés után. Hiba esetén törölni kell.</small>
									</div>
									<div class="modal-body">
									
										<form method="post" action="" role="form" id="form" class="form-horizontal">
											<div class="form-group"><label class="col-sm-6 control-label">Dátum</label>
													<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<input id="datapicker2" name="datum" id="datum" type="text" value="" class="form-control">
															</div>
														</div>
													</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Helyszín sorszáma</label>
												<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<select class="form-control" name="helyszin_sorszama" id="helyszin_sorszama">
																	<option value="1">1</option>
																	<option value="2">2</option>
																	<option value="3">3</option>
																	<option value="4">4</option>
																	<option value="5">5</option>
																</select>
															</div>
														</div>
												</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Szolgáltatást igénybe vevő neme</label>
												<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<select class="form-control" name="szolg_ig_vevo_neme" id="szolg_ig_vevo_neme">
																	<option value="1">Férfi</option>
																	<option value="2">Nő</option>
																</select>
															</div>
														</div>
												</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Azonosító (generált) kód vagy Partyszervíz esetén összlétszám</label>
													<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<input type="text" name="azonosito" style="text-transform: uppercase"  id="azonosito" class="form-control">

															</div>
														</div>
													</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Szolgáltatást igénybe vevő ÚJ</label>
												<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<select class="form-control" name="szolg_ig_vevo_uj" id="szolg_ig_vevo_uj">
																	<option value="igen">Igen</option>
																	<option value="nem">Nem</option>
																</select>
															</div>
														</div>
												</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Szolgáltatást igénybe vevő életkora (vélt)</label>
												<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<select class="form-control" name="szolg_ig_vev_eletkor" id="szolg_ig_vev_eletkor">
																	<option value="1">12-13 év között</option>
																	<option value="2">14-16 év között</option>
																	<option value="3">17-18 év között</option>
																	<option value="4">19-24 év között</option>
																	<option value="5">24 év felett</option>
																</select>
															</div>
														</div>
												</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Nyújtott szolgáltatások</label>

												<div class="col-sm-6">
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="1" class="i-checks"> Konzultáció, tanácsadás</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="2" class="i-checks"> Életvezetés segítése</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="3" class="i-checks"> Jogi információadás</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="4" class="i-checks"> Álláskeresési tanácsadás</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="5" class="i-checks"> Klubszerű foglalkozás</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="6" class="i-checks"> Szoc. Eü. Ellátás szervezése</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="7" class="i-checks"> Melegedő, pihenő funkció</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="8" class="i-checks"> Józanodás</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="9" class="i-checks"> Elsősegély</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="10" class="i-checks"> Krízisintervenció</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="11" class="i-checks"> Információnyújtás</label>
													<label class="checkbox"> <input type="checkbox" name="nyujtott_szolg[]" value="12" class="i-checks"> Egyéb</label>
													
													
												</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Eltöltött idő (perc) *****</label>
													<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<input type="text" name="eltoltott_ido" id="eltoltott_ido" class="form-control">
															</div>
														</div>
													</div>
											</div>
											<div class="form-group"><label class="col-sm-6 control-label">Egyéb nyújtott eszköz ****</label>
													<div class="col-md-6">
														<div class="col-md-12">
															<div class="form-group">
																<input type="text" name="egyeb_nyujtott_eszkoz" id="egyeb_nyujtott_eszkoz" class="form-control">
															</div>
														</div>
													</div>
											</div>
																		
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal">Bezár</button>
										<button type="submit" name="submit" class="btn btn-primary">Adatok rögzítése</button>
									</div>
								</form>	
								</div>
							</div>
						</div>
					</div>
		
				<h3>II/ 3. számú melléklet: Elszámolás és tevékenység dokumentációs adatlap: alacsonyküszöbű szolgáltatásoknál naponta vezetendő</h3>
            </div>
            <div class="panel-body">
                <div class="table-responsive col-lg-12">
					<table cellpadding="10" cellspacing="10" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th class="fa-rotate-90" rowspan="4">Sorsz&aacute;m</th>
								<th class="fa-rotate-90" rowspan="4">Helysz&iacute;n sorsz&aacute;ma</th>
								<th class="fa-rotate-90" colspan="1" rowspan="3">Szolg&aacute;ltat&aacute;st ig&eacute;nybe vevő neme</th>
								<th rowspan="4">Azonos&iacute;t&oacute; (gener&aacute;lt) k&oacute;d vagy Partyszerv&iacute;z eset&eacute;n &ouml;sszl&eacute;tsz&aacute;m</th>
								<th class="fa-rotate-90" colspan="1" rowspan="3">Szolg&aacute;ltat&aacute;st ig&eacute;nybe vevő</th>
								<th colspan="5" rowspan="2">Szolg&aacute;ltat&aacute;st ig&eacute;nybe vevő &eacute;letkora (v&eacute;lt)</th>
								<th colspan="7" rowspan="1">Alaptev&eacute;kenys&eacute;g**: <strong>1, 2, 3</strong></th>
								<th colspan="8" rowspan="1">Kieg&eacute;sz&iacute;tő tev&eacute;kenys&eacute;g***: <strong>5</strong></th>
								<th class="fa-rotate-90" rowspan="4">Elt&ouml;lt&ouml;tt idő (perc) *****</th>
							</tr>
							<tr>
								<th colspan="12" rowspan="1">Ny&uacute;jtott szolg&aacute;ltat&aacute;sok (X-el jel&ouml;lni)</th>
								<th colspan="2" rowspan="1">Darabsz&aacute;m</th>
								<th colspan="1" rowspan="1">Megnevez&eacute;s</th>
							</tr>
							<tr style="height: 150px;">
								<th class="fa-rotate-90" rowspan="2">12 - 13 &eacute;v k&ouml;z&ouml;tt</th>
								<th class="fa-rotate-90" rowspan="2">14 - 16 &eacute;v k&ouml;z&ouml;tt</th>
								<th class="fa-rotate-90" rowspan="2">17 - 18 &eacute;v k&ouml;z&ouml;tt</th>
								<th class="fa-rotate-90" rowspan="2">19 - 24 &eacute;v k&ouml;z&ouml;tt</th>
								<th class="fa-rotate-90" rowspan="2">24 - &eacute;v felett</th>
								<th class="fa-rotate-90" rowspan="2">&nbsp;Konzult&aacute;ci&oacute;, tan&aacute;csad&aacute;s</th>
								<th class="fa-rotate-90" rowspan="2">&Eacute;letvezet&eacute;s seg&iacute;t&eacute;se</th>
								<th class="fa-rotate-90" rowspan="2">Jogi inform&aacute;ci&oacute;ad&aacute;s</th>
								<th class="fa-rotate-90" rowspan="2">&Aacute;ll&aacute;skeres&eacute;si tan&aacute;csad&aacute;s</th>
								<th class="fa-rotate-90" rowspan="2">Klubszerű foglalkoz&aacute;s</th>
								<th class="fa-rotate-90" rowspan="2">Szoc. E&uuml;. Ell&aacute;t&aacute;s szervez&eacute;se</th>
								<th class="fa-rotate-90" rowspan="2">Melegedő, pihenő funkci&oacute;</th>
								<th class="fa-rotate-90" rowspan="2">J&oacute;zanod&aacute;s</th>
								<th class="fa-rotate-90" rowspan="2">Elsőseg&eacute;ly</th>
								<th class="fa-rotate-90" rowspan="2">kr&iacute;zisintervenci&oacute;</th>
								<th class="fa-rotate-90" rowspan="2">Inform&aacute;ci&oacute;ny&uacute;jt&aacute;s</th>
								<th class="fa-rotate-90" rowspan="2">Egy&eacute;b</th>
								<th colspan="2" rowspan="1">Tű / db</th>
								<th colspan="1" rowspan="2">Egy&eacute;b ny&uacute;jtott eszk&ouml;z****</th>
							</tr>
							<tr>
								<th>(1;2)</th>
								<th>&Uacute;j</th>
								<th>H</th>
								<th>V</th>
							</tr>
						</thead>
						<tbody>
							
							<? 		$xszam=1;
						
										if(ISSET($_POST['datum'])) {
											$dbx = "WHERE datum='".$_POST[datum]."'";
										} else {
											$dbx ="WHERE MONTH(datum)='".date('m')."'";
										}
										$db = new mysqli('localhost','hufnyi_db','CHANGE_ME_DB_PASSWORD','hufnyi_db');
									
										
									/*	
										$dpl = $db->query("SELECT SUM(`helyszin_tavolsag`) as `total` FROM alacsonykuszob ".$dbx."");
										$km = $dpl->fetch_assoc();
										$km['total'];
									*/	
										$resource = $db->query('SELECT * FROM alacsonykuszob '.$dbx.' ORDER BY datum, id ASC');
								if ($resource->num_rows == 0) {
																		print "<tr><td class='text-danger' colspan='26'>Még nincs rögzítve adat!</td></tr>";
									}	else {
													
								
											while ( $ak = $resource->fetch_assoc() ) {

											if ($ak["szallitottak_e"] != "Igen") {
												$szallitottak = $ak["szallitottak_e"];
											} else {
												$szallitottak = $ak["szallitottak_e"].", ".$ak["szallitottak_e_igen"];
											}
											
											if ($ak["kapott_e"] != "Igen") {
												$kapott_e = $ak["kapott_e"];
											} else {
												$kapott_e = $ak["kapott_e"].", ".$ak["kapott_e_igen"];
											}
											
											if ($ak["ismert"] != "Igen") {
												$ismert = $ak["ismert"];
											} else {
												$ismert = $ak["ismert"].", ".$ak["ismert_igen"];
											}
											
											if 	($ak['szolg_ig_vev_eletkor'] == 1) 	{ $ak_szolg_ig_vev_eletkor_1 = "X"; $ak_szolg_ig_vev_eletkor_2 = ""; $ak_szolg_ig_vev_eletkor_3 = ""; $ak_szolg_ig_vev_eletkor_4 = ""; $ak_szolg_ig_vev_eletkor_5 = ""; }
											if	($ak['szolg_ig_vev_eletkor'] == 2) 	{ $ak_szolg_ig_vev_eletkor_1 = ""; $ak_szolg_ig_vev_eletkor_2 = "X"; $ak_szolg_ig_vev_eletkor_3 = ""; $ak_szolg_ig_vev_eletkor_4 = ""; $ak_szolg_ig_vev_eletkor_5 = ""; }
											if	($ak['szolg_ig_vev_eletkor'] == 3) 	{ $ak_szolg_ig_vev_eletkor_1 = ""; $ak_szolg_ig_vev_eletkor_2 = ""; $ak_szolg_ig_vev_eletkor_3 = "X"; $ak_szolg_ig_vev_eletkor_4 = ""; $ak_szolg_ig_vev_eletkor_5 = ""; }
											if	($ak['szolg_ig_vev_eletkor'] == 4) 	{ $ak_szolg_ig_vev_eletkor_1 = ""; $ak_szolg_ig_vev_eletkor_2 = ""; $ak_szolg_ig_vev_eletkor_3 = ""; $ak_szolg_ig_vev_eletkor_4 = "X"; $ak_szolg_ig_vev_eletkor_5 = ""; }
											if	($ak['szolg_ig_vev_eletkor'] == 5) 	{ $ak_szolg_ig_vev_eletkor_1 = ""; $ak_szolg_ig_vev_eletkor_2 = ""; $ak_szolg_ig_vev_eletkor_3 = ""; $ak_szolg_ig_vev_eletkor_4 = ""; $ak_szolg_ig_vev_eletkor_5 = "X"; }
											
											$ak_nyujtott_szolg = explode(',',$ak['nyujtott_szolg']); 
											
										/*	
											if 	($ak['nyujtott_szolg'] == 1) 	{ $ak_nyujtott_szolg_1 = "X"; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 2) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = "X"; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 3) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = "X"; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 4) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = "X"; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 5) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = "X"; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 6) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = "X"; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 7) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = "X"; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 8) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = "X"; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 9) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = "X"; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 10) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = "X"; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 11) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = "X"; $ak_nyujtott_szolg_12 = ""; }
											if 	($ak['nyujtott_szolg'] == 12) 	{ $ak_nyujtott_szolg_1 = ""; $ak_nyujtott_szolg_2 = ""; $ak_nyujtott_szolg_3 = ""; $ak_nyujtott_szolg_4 = ""; $ak_nyujtott_szolg_5 = ""; $ak_nyujtott_szolg_6 = ""; $ak_nyujtott_szolg_7 = ""; $ak_nyujtott_szolg_8 = ""; $ak_nyujtott_szolg_9 = ""; $ak_nyujtott_szolg_10 = ""; $ak_nyujtott_szolg_11 = ""; $ak_nyujtott_szolg_12 = "X"; }
										*/
											
											$kid = md5($ak['id']);
											
											if ($_SESSION['felhasznalonev'] === $ak["esetkezelo"]) {
												$adat_torol = '<a class="demo4" data-toggle="tooltip" title="Töröl" href="ak_torol.php?id='.$kid.'" onclick="return confirm(\'Biztosan törlöd?\');"><i class="fa fa-trash-o text-danger"></i></a>';
																										} else {
												$adat_torol = '<a  data-toggle="tooltip" title="Csak saját bejegyzéseidet törölheted!" ><i class="fa fa-trash-o text-primary"></i></a>';
																										}	
										
						?>
						<tr>
							<td><?= $xszam++; ?>.</td>
							<td><?= $ak['helyszin_sorszama']; ?></td>
							<td><?= $ak['szolg_ig_vevo_neme']; ?></td>
							<td><?= $ak['azonosito']; ?></td>
							<td><?= $ak['szolg_ig_vevo_uj']; ?></td>
							
							<td><?= $ak_szolg_ig_vev_eletkor_1; ?></td>
							<td><?= $ak_szolg_ig_vev_eletkor_2; ?></td>
							<td><?= $ak_szolg_ig_vev_eletkor_3; ?></td>
							<td><?= $ak_szolg_ig_vev_eletkor_4; ?></td>
							<td><?= $ak_szolg_ig_vev_eletkor_5; ?></td>
							
							<td><?php if (in_array('1', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('2', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('3', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('4', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('5', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('6', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('7', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('8', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('9', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('10', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('11', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							<td><?php if (in_array('12', $ak_nyujtott_szolg)) echo "X"; else echo "";  ?></td>
							
							<td><?= $ak['tu_h']; ?></td>
							<td><?= $ak['tu_v']; ?></td>
							<td><?= $ak['egyeb_nyujtott_eszkoz']; ?></td>
							<td><?= $ak['eltoltott_ido']." | ".$adat_torol; ?></td>
							
						</tr>
									<? }} ?>
						<tr>
							<td><?= Össz. ?>.</td>
							<td><?= $ak['helyszin_sorszama']; ?></td>
							<td><?= $ak['szolg_ig_vevo_neme']; ?></td>
							<td><?= $ak['azonosito']; ?></td>
							<td><?= $ak['szolg_ig_vevo_uj']; ?></td>
							
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('1', szolg_ig_vev_eletkor)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('2', szolg_ig_vev_eletkor)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('3', szolg_ig_vev_eletkor)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('4', szolg_ig_vev_eletkor)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('5', szolg_ig_vev_eletkor)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
										
										
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('1', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('2', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('3', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('4', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('5 nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('6', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('7', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('8', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('9', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('10', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('11', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							<td><?php if ($results = $db->query("SELECT * FROM alacsonykuszob WHERE FIND_IN_SET('12', nyujtott_szolg)")) {
										$row_cnt = $results->num_rows;
										printf("%d", $row_cnt);
										$results->close();	}?>	</td>
							
							<td><?= $ak['tu_h']; ?></td>
							<td><?= $ak['tu_v']; ?></td>
							<td><?= $ak['egyeb_nyujtott_eszkoz']; ?></td>
							<td><?= $ak['eltoltott_ido']." | ".$adat_torol; ?></td>
						</tr>
						
						</tbody>
					</table>
                </div>
            </div>
            <div class="panel-footer">
			
            </div>
        </div>
    </div>
</div>

<a href="#0" class="cd-top">Fel</a>
<polygon class="cd-nugget-info-arrow" points="15,7 4.4,7 8.4,3 7,1.6 0.6,8 0.6,8 0.6,8 7,14.4 8.4,13 4.4,9 15,9 "/>

<!-- Vendor scripts -->
<script src="v4/vendor/jquery/dist/jquery.min.js"></script>
<script src="v4/vendor/jquery-ui/jquery-ui.min.js"></script>
<script src="v4/vendor/slimScroll/jquery.slimscroll.min.js"></script>
<script src="v4/vendor/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="v4/vendor/metisMenu/dist/metisMenu.min.js"></script>
<script src="v4/vendor/iCheck/icheck.min.js"></script>
<script src="v4/vendor/sparkline/index.js"></script>
<script src="v4/vendor/moment/moment.js"></script>
<script src="v4/vendor/xeditable/bootstrap3-editable/js/bootstrap-editable.min.js"></script>
<script src="v4/vendor/select2-3.5.2/select2.min.js"></script>
<script src="v4/vendor/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.js"></script>
<script src="v4/vendor/bootstrap-datepicker-master/dist/js/bootstrap-datepicker.js"></script>
<script src="v4/vendor/clockpicker/dist/bootstrap-clockpicker.min.js"></script>
<script src="v4/vendor/eonasdan-bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js"></script>
<script src="v4/vendor/toastr/build/toastr.min.js"></script>
<script src="v4/vendor/jquery-validation/jquery.validate.min.js"></script>





<!-- App scripts -->
<script src="v4/scripts/homer.js"></script>
<script src="v4/top/js/main.js"></script> <!-- Gem jQuery -->

<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();   
});
</script>

<script>

    $(function () {
		


        // Toastr options
        toastr.options = {
		  "closeButton": true,
		  "debug": false,
		  "newestOnTop": false,
		  "progressBar": true,
		  "positionClass": "toast-top-right",
		  "preventhuplicates": true,
		  "onclick": null,
		  "showDuration": "300",
		  "hideDuration": "1000",
		  "timeOut": "5000",
		  "extendedTimeOut": "1000",
		  "showEasing": "swing",
		  "hideEasing": "linear",
		  "showMethod": "fadeIn",
		  "hideMethod": "fadeOut"
		}

        $('.homerDemo1').click(function (){
            toastr.info('Info - This is a custom Homer info notification');
        });

        $('.homerDemo2').click(function (){
            toastr.success('Success - This is a Homer success notification');
        });

        $('.homerDemo3').click(function (){
            toastr.warning('Warning - This is a Homer warning notification');
        });

        $('.homerDemo4').click(function (){
            toastr.error('Error - This is a Homer error notification');
        });

    });

</script>

<script>

        $(function(){

            $('#datepicker').datepicker();
            $("#datepicker").on("changeDate", function(event) {
                $("#my_hidden_input").val(
                        $("#datepicker").datepicker('getFormattedDate')
                )
            });

            $('#datapicker2').datepicker();
            $('#datepicker .input-group.date').datepicker({ });
            $('#datepicker .input-daterange').datepicker({ });

            $("#demo1").TouchSpin({
                min: 0,
                max: 100,
                step: 0.1,
                decimals: 2,
                boostat: 5,
                maxboostedstep: 10,
            });

            $("#demo2").TouchSpin({
                verticalbuttons: true
            });

            $("#demo3").TouchSpin({
                postfix: '%'
            });

            $("#demo4").TouchSpin({
                postfix: "a button",
                postfix_extraclass: "btn btn-default"
            });

            $(".js-source-states").select2();
            $(".js-source-states-2").select2();

            //turn to inline mode
            $.fn.editable.defaults.mode = 'inline';

            //defaults
            $.fn.editable.defaults.url = '#';

            //editables
            $('#username').editable({
                url: '#',
                type: 'text',
                pk: 1,
                name: 'username',
                title: 'Enter username'
            });

            $('#firstname').editable({
                validate: function(value) {
                    if($.trim(value) == '') return 'This field is required';
                }
            });

            $('#sex').editable({
                prepend: "not selected",
                source: [
                    {value: 1, text: 'Male'},
                    {value: 2, text: 'Female'}
                ],
                display: function(value, sourceData) {
                    var colors = {"": "gray", 1: "green", 2: "blue"},
                            elem = $.grep(sourceData, function(o){return o.value == value;});

                    if(elem.length) {
                        $(this).text(elem[0].text).css("color", colors[value]);
                    } else {
                        $(this).empty();
                    }
                }
            });

            $('#dob').editable();

            $('#event').editable({
                placement: 'right',
                combodate: {
                    firstItem: 'name'
                }
            });

            $('#comments').editable({
                showbuttons: 'bottom'
            });

            $('#fruits').editable({
                pk: 1,
                limit: 3,
                source: [
                    {value: 1, text: 'banana'},
                    {value: 2, text: 'peach'},
                    {value: 3, text: 'apple'},
                    {value: 4, text: 'watermelon'},
                    {value: 5, text: 'orange'}
                ]
            });

            $('#user .editable').on('hidden', function(e, reason){
                if(reason === 'save' || reason === 'nochange') {
                    var $next = $(this).closest('tr').next().find('.editable');
                    if($('#autoopen').is(':checked')) {
                        setTimeout(function() {
                            $next.editable('show');
                        }, 300);
                    } else {
                        $next.focus();
                    }
                }
            });

            // ClockPicker
            $('.clockpicker').clockpicker({autoclose: true});

            // DateTimePicker
            $('#datetimepicker1').datetimepicker();

        });

    </script>
	<script>

    $(function(){

        $("#form").validate({
            rules: {
                kiszallas_datuma: {
                    required: true,
                    date:true
                },
                informaciok: {
                    required: true,
                },
                helyszin_tavolsag: {
                    required: true,
                    number: true
                },
                megtett_intezkedes: {
                    required: true,
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
    });
</script>
<?= $kesz;	?>
</body>
</html>