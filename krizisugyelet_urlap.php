<?	 require("auth.php"); ?>
<!DOCTYPE html>
<html>
<head>

    <meta charset="iso-8859-2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Page title -->
    <title>ADATKÖZLÉS A MEGYEI HATÁSKÖRŰ KRÍZISAUTÓK MŰKÖDÉSÉHEZ</title>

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


	<style type="text/css">
   body { 	background-color: #E0EAF1 !important;
}
</style>

    <!-- App styles -->
    <link rel="stylesheet" href="v4/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="v4/fonts/pe-icon-7-stroke/css/helper.css" />
    <link rel="stylesheet" href="v4/styles/style.css">

</head>
<body>
<div class="row"></div>
		<div class="row">
			<div class="col-md-6 col-md-offset-3">
			<div class="color-line"></div>
				<div class="hpanel">
					<div class="panel-body text-justify">
						<h3>ADATKÖZLÉS A MEGYEI HATÁSKÖRŰ KRÍZISAUTÓK MŰKÖDÉSÉHEZ</h3>
						<p>	Az adatközlést a megyei hatáskörű krízisautót működtető szervezeteknek kell havonta teljesíteni a Hajléktalanokért Közalapítvány felé. A táblázatban időrendben, egymás alatt kell feltüntetni a krízisautó egyes kivonulásait, és minden hónap 10-ig továbbítani a example@example.com címre! A táblázat további sorokkal bővíthető, így az összes hónap kivonulásai egy táblázatban vezethetők.</p>
						<small>Figyelem! Az utcai szociális szolgálat által szokásosan megtett látogatások, útvonalak, teajáratok stb. nem számítanak a krízisautó kivonulásai közé, így azokat nem kell regisztrálni a táblázatban!</small>
					</div>
				</div>
			</div>
		</div>
	<div class="row">
        <div class="col-md-6 col-md-offset-3 text-center">
            <div class="hpanel">
                <div class="panel-body">
					<form method="post" action="krizisugyelet.php" role="form" id="form" class="form-horizontal">
						<div class="form-group"><label class="col-md-4 control-label">Szervezet neve</label>
							<div class="col-md-8"><input type="text" name="szervezet_neve" disabled="" placeholder="Utcai Szociális Segítők Egyesülete" class="form-control"></div>
						</div>
						<div class="form-group"><label class="col-md-4 control-label">A krízisautó által ellátott megye</label>
							<div class="col-md-8"><input type="text" name="ellatott_megye" disabled="" placeholder="Komárom-Esztergom Megye" class="form-control"></div>
						</div>
						<div class="hr-line-dashed"></div>
						<div class="form-group"><label class="col-sm-4 control-label">Kiszállás időpontja (tól- ig)</label>
							<div class="col-md-8">
									<div class="col-md-4">
										<div class="form-group">
											<input id="datapicker2" name="kiszallas_datuma" id="kiszallas_datuma" type="text" value="" class="form-control">
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<div class="input-group clockpicker" data-autoclose="true">
												<input type="text" name="kiszallas_idopontja_tol" class="form-control" value="" >
														<span class="input-group-addon">
															<span class="fa fa-clock-o"></span>
														</span>
											</div>
										</div>
									</div>
								   <div class="col-md-4">
										<div class="form-group">
											<div class="input-group clockpicker" data-autoclose="true">
												<input type="text" name="kiszallas_idopontja_ig" class="form-control" value="" >
														<span class="input-group-addon">
															<span class="fa fa-clock-o"></span>
														</span>
											</div>
										</div>
									</div>
							</div>
						</div>
						<div class="form-group">
						<label class="col-sm-4 control-label">A kiszállás helyszíne (honnan-hova)</label>
							<div class="col-md-4"><select class="form-control" name="kiszallas_helyszine_honnan" style="width: 100%">
									
										<option value="Tatabánya">Tatabánya</option>
										<option value="Tata">Tata</option>
										<option value="Oroszlány">Oroszlány</option>

										<option value="Ács">Ács</option>
										<option value="Ácsteszér">Ácsteszér</option>
										<option value="Ászár">Ászár</option>
										<option value="Aka">Aka</option>
										<option value="Almásfüzitő">Almásfüzitő</option>
										<option value="Annavölgy">Annavölgy</option>
										<option value="Bábolna">Bábolna</option>
										<option value="Baj">Baj</option>
										<option value="Bajna">Bajna</option>
										<option value="Bajót">Bajót</option>
										<option value="Bakonybánk">Bakonybánk</option>
										<option value="Bakonysárkány">Bakonysárkány</option>
										<option value="Bakonyszombathely">Bakonyszombathely</option>
										<option value="Bana">Bana</option>
										<option value="Bársonyos">Bársonyos</option>
										<option value="Bokod">Bokod</option>
										<option value="Császár">Császár</option>
										<option value="Csatka">Csatka</option>
										<option value="Csém">Csém</option>
										<option value="Csép">Csép</option>
										<option value="Csolnok">Csolnok</option>
										<option value="Dad">Dad</option>
										<option value="Dág">Dág</option>
										<option value="Dömös">Dömös</option>
										<option value="Dorog">Dorog</option>
										<option value="Dunaalmás">Dunaalmás</option>
										<option value="Dunaszentmiklós">Dunaszentmiklós</option>
										<option value="Epöl">Epöl</option>
										<option value="Esztergom">Esztergom</option>
										<option value="Ete">Ete</option>
										<option value="Gyermely">Gyermely</option>
										<option value="Héreg">Héreg</option>
										<option value="Kecskéd">Kecskéd</option>
										<option value="Kerékteleki">Kerékteleki</option>
										<option value="Kesztölc">Kesztölc</option>
										<option value="Kisbér">Kisbér</option>
										<option value="Kisigmánd">Kisigmánd</option>
										<option value="Kocs">Kocs</option>
										<option value="Komárom">Komárom</option>
										<option value="Kömlőd">Kömlőd</option>
										<option value="Környe">Környe</option>
										<option value="Lábatlan">Lábatlan</option>
										<option value="Leányvár">Leányvár</option>
										<option value="Máriahalom">Máriahalom</option>
										<option value="Mocsa">Mocsa</option>
										<option value="Mogyorósbánya">Mogyorósbánya</option>
										<option value="Nagyigmánd">Nagyigmánd</option>
										<option value="Nagysáp">Nagysáp</option>
										<option value="Naszály">Naszály</option>
										<option value="Neszmély">Neszmély</option>
										<option value="Nyergesújfalu">Nyergesújfalu</option>
										<option value="Piliscsév">Piliscsév</option>
										<option value="Pilismarót">Pilismarót</option>
										<option value="Réde">Réde</option>
										<option value="Sárisáp">Sárisáp</option>
										<option value="Súr">Súr</option>
										<option value="Süttő">Süttő</option>
										<option value="Szákszend">Szákszend</option>
										<option value="Szomód">Szomód</option>
										<option value="Szomor">Szomor</option>
										<option value="Tardos">Tardos</option>
										<option value="Tarján">Tarján</option>
										<option value="Tárkány">Tárkány</option>
										<option value="Tát">Tát</option>
										<option value="Tokod">Tokod</option>
										<option value="Úny">Úny</option>
										<option value="Várgesztes">Várgesztes</option>
										<option value="Vérteskethely">Vérteskethely</option>
										<option value="Vértessomló">Vértessomló</option>
										<option value="Vértesszőlős">Vértesszőlős</option>
										<option value="Vértestolna">Vértestolna</option>
								</select>
							</div>
							<div class="col-md-4"><select class="form-control" name="kiszallas_helyszine_hova" style="width: 100%">
									<option value="Tatabánya">Tatabánya</option>
										<option value="Tata">Tata</option>
										<option value="Oroszlány">Oroszlány</option>

										<option value="Ács">Ács</option>
										<option value="Ácsteszér">Ácsteszér</option>
										<option value="Ászár">Ászár</option>
										<option value="Aka">Aka</option>
										<option value="Almásfüzitő">Almásfüzitő</option>
										<option value="Annavölgy">Annavölgy</option>
										<option value="Bábolna">Bábolna</option>
										<option value="Baj">Baj</option>
										<option value="Bajna">Bajna</option>
										<option value="Bajót">Bajót</option>
										<option value="Bakonybánk">Bakonybánk</option>
										<option value="Bakonysárkány">Bakonysárkány</option>
										<option value="Bakonyszombathely">Bakonyszombathely</option>
										<option value="Bana">Bana</option>
										<option value="Bársonyos">Bársonyos</option>
										<option value="Bokod">Bokod</option>
										<option value="Császár">Császár</option>
										<option value="Csatka">Csatka</option>
										<option value="Csém">Csém</option>
										<option value="Csép">Csép</option>
										<option value="Csolnok">Csolnok</option>
										<option value="Dad">Dad</option>
										<option value="Dág">Dág</option>
										<option value="Dömös">Dömös</option>
										<option value="Dorog">Dorog</option>
										<option value="Dunaalmás">Dunaalmás</option>
										<option value="Dunaszentmiklós">Dunaszentmiklós</option>
										<option value="Epöl">Epöl</option>
										<option value="Esztergom">Esztergom</option>
										<option value="Ete">Ete</option>
										<option value="Gyermely">Gyermely</option>
										<option value="Héreg">Héreg</option>
										<option value="Kecskéd">Kecskéd</option>
										<option value="Kerékteleki">Kerékteleki</option>
										<option value="Kesztölc">Kesztölc</option>
										<option value="Kisbér">Kisbér</option>
										<option value="Kisigmánd">Kisigmánd</option>
										<option value="Kocs">Kocs</option>
										<option value="Komárom">Komárom</option>
										<option value="Kömlőd">Kömlőd</option>
										<option value="Környe">Környe</option>
										<option value="Lábatlan">Lábatlan</option>
										<option value="Leányvár">Leányvár</option>
										<option value="Máriahalom">Máriahalom</option>
										<option value="Mocsa">Mocsa</option>
										<option value="Mogyorósbánya">Mogyorósbánya</option>
										<option value="Nagyigmánd">Nagyigmánd</option>
										<option value="Nagysáp">Nagysáp</option>
										<option value="Naszály">Naszály</option>
										<option value="Neszmély">Neszmély</option>
										<option value="Nyergesújfalu">Nyergesújfalu</option>
										<option value="Piliscsév">Piliscsév</option>
										<option value="Pilismarót">Pilismarót</option>
										<option value="Réde">Réde</option>
										<option value="Sárisáp">Sárisáp</option>
										<option value="Súr">Súr</option>
										<option value="Süttő">Süttő</option>
										<option value="Szákszend">Szákszend</option>
										<option value="Szomód">Szomód</option>
										<option value="Szomor">Szomor</option>
										<option value="Tardos">Tardos</option>
										<option value="Tarján">Tarján</option>
										<option value="Tárkány">Tárkány</option>
										<option value="Tát">Tát</option>
										<option value="Tokod">Tokod</option>
										<option value="Úny">Úny</option>
										<option value="Várgesztes">Várgesztes</option>
										<option value="Vérteskethely">Vérteskethely</option>
										<option value="Vértessomló">Vértessomló</option>
										<option value="Vértesszőlős">Vértesszőlős</option>
										<option value="Vértestolna">Vértestolna</option>
										
								</select>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">Honnan értesült a krízisautó a krízishelyzetről?</label>
							<div class="col-md-8">
									<div class="col-md-4">
										<div class="form-group">
											<select class="form-control" name="honnan_ertesult" id="honnan_ertesult">
												<option value="Diszpécserszolgálat">Diszpécserszolgálat</option>
												<option value="Rendőrség">Rendőrség</option>
												<option value="Mentőszolgálat">Mentőszolgálat</option>
												<option value="Lakossági">Lakossági</option>
												<option value="">Egyéb</option>
											</select>
										</div>
									</div>
									<div class="col-md-8">
										<div class="form-group">
											<input type="text" name="honnan_ertesult_egyeb" id="honnan_ertesult_egyeb" placeholder="Egyéb, éspedig:" class="form-control" disabled>
										</div>
									</div>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">A helyszín távolsága a krízisautó telephelyétől </label>
							<div class="col-md-8">
								<div class="col-md-3">
									<div class="form-group">
										<div class="input-group m-b"><input type="text" name="helyszin_tavolsag" id="helyszin_tavolsag" class="form-control"> <span class="input-group-addon">km</span>
										</div>
									</div>
								</div>
								<div class="col-md-9">
									<div class="form-group">
										<small>A megtett összes kilométert kell beírni.<br>Pl: egy <strong>Gál -> Vasútállomás -> ÉMH -> Gál</strong> kör 15 km alatt ne legyen.</small>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">Információk a rászorulóról (életkora, neme, állapota stb.)</label>
							<div class="col-md-8">
								<div class="col-md-12">
									<div class="form-group">
										<textarea class="form-control" name="informaciok" id="informaciok" rows="5" id="comment"></textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">Ismert volt-e a kliens a krízisautó szolgálat vagy diszpécserszolgálat számára?</label>
							<div class="col-md-8">
								<div class="col-md-6">
									<div class="form-group">
										<div class="radio radio-success">
                                            <input type="radio" name="ismert" id="ismert1" value="Igen"><label for="ismert1">Igen</label>
                                        </div>
										<div class="radio radio-danger">
                                            <input type="radio" name="ismert" id="ismert2" value="Nem" checked=""><label for="ismert2">Nem</label>
                                        </div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
                                        <input type="text" name="ismert_igen" id="ismert_igen" class="form-control" placeholder="Ha igen, ki volt?" disabled><span class="help-block m-b-none font-trans small">Csak a nevet írd ide: Pl: <strong>Kovács István</strong></span>

									</div>
								</div>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">A krízisautó szolgálat által megtett intézkedések röviden</label>
							<div class="col-md-8">
								<div class="col-md-12">
									<div class="form-group">
										<input type="text" name="megtett_intezkedes" id="megtett_intezkedes" class="form-control" placeholder="Szállítás, Terepbejárás, Nem történt intézkedés...">
									</div>
								</div>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">Kapott-e a kliens a krízisautótól ételt vagy bármilyen felszerelést? Ha igen, mit?</label>
							<div class="col-md-8">
								<div class="col-md-6">
									<div class="form-group">
										<div class="radio radio-success">
                                            <input type="radio" name="kapott_e" id="kapott_e1" value="Igen"><label for="kapott_e1">Igen</label>
                                        </div>
										<div class="radio radio-danger">
                                            <input type="radio" name="kapott_e" id="kapott_e2" value="Nem" checked=""><label for="kapott_e2">Nem</label>
                                        </div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
                                        <input type="text" name="kapott_e_igen" id="kapott_e_igen" class="form-control" placeholder="Ha igen, mit?" disabled><span class="help-block m-b-none font-trans small">Csak felsorolás szinen: Pl: <strong>teát, takarót kapott.</strong></span>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group"><label class="col-sm-4 control-label">Szállították-e a klienst bármilyen intézménybe? Ha igen, hová?</label>
							<div class="col-md-8">
								<div class="col-md-6">
									<div class="form-group">
										<div class="radio radio-success">
                                            <input type="radio" name="szallitottak_e" id="szallitottak_e1" value="Igen"><label for="szallitottak_e1">Igen</label>
                                        </div>
										<div class="radio radio-danger">
                                            <input type="radio" name="szallitottak_e" id="szallitottak_e2" value="Nem" checked=""><label for="szallitottak_e2">Nem</label>
                                        </div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
                                        <input type="text" name="szallitottak_e_igen" id="szallitottak_e_igen" class="form-control" placeholder="Ha igen, hová?" disabled><span class="help-block m-b-none font-trans small">Pl: <strong>a tatabányai ÉMH-ra szállítva.</strong></span>
									</div>
								</div>
							</div>
						</div>

						<div class="hr-line-dashed"></div>
						<div class="form-group">
							<div class="col-sm-8 col-sm-offset-4">
								<a class="btn btn-default" href="krizisugyelet.php">Mégse</a>
								<button class="btn btn-success" type="submit"><i class="fa fa-sign-in fa-lg"></i>  Kiszállás rögzítése</button>
							</div>
						</div>
					</form>
                </div>
            </div>
        </div>
	</div>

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

<script>
        $(document).on('change', '#honnan_ertesult', changetext)

function changetext() {
  if (document.getElementById("honnan_ertesult").value === '') {
    document.getElementById("honnan_ertesult_egyeb").disabled = false;
  } else {
    document.getElementById("honnan_ertesult_egyeb").disabled = true;
  }
}
</script>

<script type='text/javascript'>//<![CDATA[
$(window).load(function(){
$("input[name='kapott_e']").change(function(e){
    if($(this).val() == 'Nem') {
        $("#kapott_e_igen").prop('disabled', true);
    } else if($(this).val() == 'Igen') {
        $("#kapott_e_igen").prop('disabled', false);
    }
});
});//]]> 

</script>

<script type='text/javascript'>//<![CDATA[
$(window).load(function(){
$("input[name='szallitottak_e']").change(function(e){
    if($(this).val() == 'Nem') {
        $("#szallitottak_e_igen").prop('disabled', true);
    } else if($(this).val() == 'Igen') {
        $("#szallitottak_e_igen").prop('disabled', false);
    }
});
});//]]> 

</script>

<script type='text/javascript'>//<![CDATA[
$(window).load(function(){
$("input[name='ismert']").change(function(e){
    if($(this).val() == 'Nem') {
        $("#ismert_igen").prop('disabled', true);
    } else if($(this).val() == 'Igen') {
        $("#ismert_igen").prop('disabled', false);
    }
});
});//]]> 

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
				kiszallas_idopontja_tol: {
                    required: true,
                },
				kiszallas_idopontja_ig: {
                    required: true,
                },
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
    });
</script>


<? if (ISSET($_POST['informaciok'])) { print "	
													<script>
														$(document).ready(function() {
															// show when page load
															toastr.success('Sikeres rögzítés!');
														});
													</script>
												"; 
										}	else {}
?>

</body>
</html>