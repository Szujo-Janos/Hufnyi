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
    <title>Adatközlés a megyei hatáskörű krízisautók működéséhez</title>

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
	if (ISSET($_POST['informaciok'])) {
			/// adatok
			$esetkezelo = $_SESSION['felhasznalonev'];
			$kiszallas_datuma = mysqli_real_escape_string($conn, $_POST['kiszallas_datuma']);
			$kiszallas_idopontja_tol = mysqli_real_escape_string($conn, $_POST['kiszallas_idopontja_tol']);
			$kiszallas_idopontja_ig = mysqli_real_escape_string($conn, $_POST['kiszallas_idopontja_ig']);
			$kiszallas_idopontja = $kiszallas_idopontja_tol." - ".$kiszallas_idopontja_ig;
			$kiszallas_helyszine_honnan = mysqli_real_escape_string($conn, $_POST['kiszallas_helyszine_honnan']);
			$kiszallas_helyszine_hova = mysqli_real_escape_string($conn, $_POST['kiszallas_helyszine_hova']);
			$kiszallas_helyszine = $kiszallas_helyszine_honnan." - ".$kiszallas_helyszine_hova;
			$honnan_ertesult = mysqli_real_escape_string($conn, $_POST['honnan_ertesult']);
			$honnan_ertesult_egyeb = mysqli_real_escape_string($conn, $_POST['honnan_ertesult_egyeb']);
			$helyszin_tavolsag = mysqli_real_escape_string($conn, $_POST['helyszin_tavolsag']);
			$informaciok = mysqli_real_escape_string($conn, $_POST['informaciok']);
			$ismert = mysqli_real_escape_string($conn, $_POST['ismert']);
			$ismert_igen = mysqli_real_escape_string($conn, $_POST['ismert_igen']);
			$megtett_intezkedes = mysqli_real_escape_string($conn, $_POST['megtett_intezkedes']);
			$kapott_e = mysqli_real_escape_string($conn, $_POST['kapott_e']);
			$kapott_e_igen = mysqli_real_escape_string($conn, $_POST['kapott_e_igen']);
			$szallitottak_e = mysqli_real_escape_string($conn, $_POST['szallitottak_e']);
			$szallitottak_e_igen = mysqli_real_escape_string($conn, $_POST['szallitottak_e_igen']);
		
			
			

			$sql = "INSERT INTO krizisugyelet_tabla (esetkezelo, kiszallas_datuma, kiszallas_idopontja, kiszallas_helyszine, honnan_ertesult, honnan_ertesult_egyeb, helyszin_tavolsag, informaciok, ismert, ismert_igen, megtett_intezkedes, kapott_e, kapott_e_igen, szallitottak_e, szallitottak_e_igen) VALUES ('".$esetkezelo."', '".$kiszallas_datuma."', '".$kiszallas_idopontja."', '".$kiszallas_helyszine."', '".$honnan_ertesult."', '".$honnan_ertesult_egyeb."', '".$helyszin_tavolsag."', '".$informaciok."', '".$ismert."', '".$ismert_igen."', '".$megtett_intezkedes."', '".$kapott_e."', '".$kapott_e_igen."', '".$szallitottak_e."', '".$szallitottak_e_igen."');";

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
?>
<div class="row">
    <div class="col-md-10 col-md-offset-1">
	<div class="color-line"></div>
        <div class="hpanel">
            <div class="panel-heading hbuilt">
                <div class="pull-right">
                    <a class="btn btn-success  btn-md" type="button" href="https://hufnyi.hu/krizisugyelet_urlap.php"><i class="fa fa-upload"> </i> Új kiszállás rögzítése</a>
					<a class="btn btn-default btn-md" data-toggle="tooltip" href="https://hufnyi.hu/phpexcel/krizisauto-excel.php" data-placement="bottom" title="Üres dokumentum letöltése"><i class="fa fa-floppy-o"> </i> Letöltés</a>
					<a class="btn btn-warning2 btn-md" data-toggle="tooltip" href="https://hufnyi.hu" data-placement="bottom" title="Vissza a Hüfnyibe"><i class="fa fa-home"> </i></a>
				</div>
						<form method="post" action="krizisugyelet.php" role="datum" id="datum" class="form-horizontal">
							<button id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="01" type="submit">Január</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="02" type="submit">Február</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="03" type="submit">Március</button>
							<!--
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="04" type="submit">Április</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="05" type="submit">Május</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="06" type="submit">Június</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="07" type="submit">Július</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="08" type="submit">Augusztus</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="09" type="submit">Szeptember</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="10" type="submit">Október</button>
							-->
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="11" type="submit">November</button>
							<button  id="datum" name="datum" class="btn btn-sm btn-outline btn-primary" value="12" type="submit">December</button>

						</form>
                <h3>ADATKÖZLÉS A MEGYEI HATÁSKÖRŰ KRÍZISAUTÓK MŰKÖDÉSÉHEZ</h3>
				<p>	Az adatközlést a megyei hatáskörű krízisautót működtető szervezeteknek kell havonta teljesíteni a Hajléktalanokért Közalapítvány felé. A táblázatban időrendben, egymás alatt kell feltüntetni a krízisautó egyes kivonulásait, és minden hónap 10-ig továbbítani a example@example.com címre! A táblázat további sorokkal bővíthető, így az összes hónap kivonulásai egy táblázatban vezethetők.</p>
				<small>Figyelem! Az utcai szociális szolgálat által szokásosan megtett látogatások, útvonalak, teajáratok stb. nem számítanak a krízisautó kivonulásai közé, így azokat nem kell regisztrálni a táblázatban!</small>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
					<table cellpadding="1" cellspacing="1" class="table table-bordered table-hover table-striped">
						<thead>
						<tr>
							<th>Ssz.</th>
							<th>A kiszállás dátuma</th>
							<th>A kiszállás időpontja</th>
							<th>A kiszállás helyszíne</th>
							<th>Honnan értesült a krízisautó a krízishelyzetről?</th>
							<th>A helyszín távolsága a krízisautó telephelyétől (km)</th>
							<th>Információk a rászorulóról</th>
							<th>Ismert volt-e a kliens a krízisautó szolgálat vagy diszpécserszolgálat számára?</th>
							<th>A krízisautó szolgálat által megtett intézkedések röviden</th>
							<th>Kapott-e a kliens a krízisautótól ételt vagy bármilyen felszerelést? Ha igen, mit?</th>
							<th>Szállították-e a klienst bármilyen intézménybe? Ha igen, hová?</th>
							<th></th>
							
						</tr>
						</thead>
						<tbody>
						<? 		$xszam=1;
						
										if(ISSET($_POST['datum'])) {
											$dbx = "WHERE MONTH(kiszallas_datuma)='".$_POST[datum]."'";
										} else {
											$dbx ="WHERE MONTH(kiszallas_datuma)='".date('m')."'";
										}
										$db = new mysqli('localhost','hufnyi_db','CHANGE_ME_DB_PASSWORD','hufnyi_db');
										
										$dpl = $db->query("SELECT SUM(`helyszin_tavolsag`) as `total` FROM krizisugyelet_tabla ".$dbx."");
										$km = $dpl->fetch_assoc();
										$km['total'];
										
										$resource = $db->query('SELECT * FROM krizisugyelet_tabla '.$dbx.' ORDER BY kiszallas_datuma ASC');
								if ($resource->num_rows == 0) {
																		print "<tr><td colspan='12'>Még nincs rögzítve adat!</td></tr>";
									}	else {
													
								
											while ( $krizis = $resource->fetch_assoc() ) {

											if ($krizis["szallitottak_e"] != "Igen") {
												$szallitottak = $krizis["szallitottak_e"];
											} else {
												$szallitottak = $krizis["szallitottak_e"].", ".$krizis["szallitottak_e_igen"];
											}
											
											if ($krizis["kapott_e"] != "Igen") {
												$kapott_e = $krizis["kapott_e"];
											} else {
												$kapott_e = $krizis["kapott_e"].", ".$krizis["kapott_e_igen"];
											}
											
											if ($krizis["ismert"] != "Igen") {
												$ismert = $krizis["ismert"];
											} else {
												$ismert = $krizis["ismert"].", ".$krizis["ismert_igen"];
											}
											
											$kid = md5($krizis['id']);
											
											if ($_SESSION['felhasznalonev'] === $krizis["esetkezelo"]) {
												$adat_torol = '<a class="demo4" data-toggle="tooltip" title="Töröl" href="krizisugyelet_torol.php?id='.$kid.'" onclick="return confirm(\'Biztosan törlöd?\');"><i class="fa fa-trash-o text-danger"></i></a>';
																										} else {
												$adat_torol = '<a  data-toggle="tooltip" title="Csak saját bejegyzéseidet törölheted!" ><i class="fa fa-trash-o text-primary"></i></a>';
																										}	
										
						?>
						<tr>
							<td><?= $xszam++; ?>.</td>
							<td class="col-md-2"><?= $krizis["kiszallas_datuma"]; ?></td>
							<td class="col-md-2"><?= $krizis["kiszallas_idopontja"]; ?></td>
							<td class="col-md-4"><?= $krizis["kiszallas_helyszine"]; ?></td>
							<td><?= $krizis["honnan_ertesult"].$krizis["honnan_ertesult_egyeb"]; ?></td>
							<td><?= $krizis["helyszin_tavolsag"]; ?></td>
							<td class="col-md-4"><?= $krizis["informaciok"]; ?></td>
							<td class="col-md-1"><?= $ismert; ?></td>
							<td class="col-md-1"><?= $krizis["megtett_intezkedes"]; ?></td>
							<td class="col-sm-1"><?= $kapott_e; ?></td>
							<td class="col-sm-1"><?= $szallitottak; ?></td>
							<td><?= $adat_torol; ?></td>
							
						</tr>
									<? 	} }
												?>

						</tbody>
					</table>
                </div>
            </div>
            <div class="panel-footer">
			Összes megtett távolság: <b><?= $km['total'];?></b> km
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
		  "preventDuplicates": true,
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
<?= $kesz;?>
</body>
</html>