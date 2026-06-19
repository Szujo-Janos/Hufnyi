<? 
	require("../kapcsolat.php");
	require("auth.php");
	include_once "nyelv.php";
	$ver = "v1.021";
?>
<!DOCTYPE html>
<html lang="hu">
	<head>
		<title>HÜFNYI Krízis</title>

		<!-- BEGIN META -->
		<meta charset=iso-8859-2">
		<meta name="author" content="Szujó János | example@example.com">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="apple-touch-icon" sizes="57x57" href="icon/apple-icon-57x57.png">
		<link rel="apple-touch-icon" sizes="60x60" href="icon/apple-icon-60x60.png">
		<link rel="apple-touch-icon" sizes="72x72" href="icon/apple-icon-72x72.png">
		<link rel="apple-touch-icon" sizes="76x76" href="icon/apple-icon-76x76.png">
		<link rel="apple-touch-icon" sizes="114x114" href="icon/apple-icon-114x114.png">
		<link rel="apple-touch-icon" sizes="120x120" href="icon/apple-icon-120x120.png">
		<link rel="apple-touch-icon" sizes="144x144" href="icon/apple-icon-144x144.png">
		<link rel="apple-touch-icon" sizes="152x152" href="icon/apple-icon-152x152.png">
		<link rel="apple-touch-icon" sizes="180x180" href="icon/apple-icon-180x180.png">
		<link rel="icon" type="image/png" sizes="192x192"  href="icon/android-icon-192x192.png">
		<link rel="icon" type="image/png" sizes="32x32" href="icon/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="96x96" href="icon/favicon-96x96.png">
		<link rel="icon" type="image/png" sizes="16x16" href="icon/favicon-16x16.png">
		<link rel="manifest" href="icon/manifest.json">
		<meta name="msapplication-TileColor" content="#ffffff">
		<meta name="msapplication-TileImage" content="icon/ms-icon-144x144.png">
		<meta name="theme-color" content="#ffffff">
		<!-- END META -->
		
		<link href="idojaras/css/flatWeatherPlugin.css" rel="stylesheet">
		<script src="idojaras/js/jquery-2.1.1.min.js"></script>
		<script src="idojaras/js/jquery.flatWeatherPlugin.min.js"></script>  

		<!-- BEGIN STYLESHEETS -->
		<link href='https://fonts.googleapis.com/css?family=Play' rel='stylesheet' type='text/css'>
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/bootstrap.css?1400695306" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/boostbox.css?1401297311" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/boostbox_responsive.css?1400695309" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/font-awesome.min.css?1400333030" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/libs/toastr/toastr.css?1401216363" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/libs/select2/select2.css?1403937881" />

		<!-- END STYLESHEETS -->

		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
		<script type="text/javascript" src="assets/js/libs/utils/html5shiv.js?1400333019"></script>
		<script type="text/javascript" src="assets/js/libs/utils/respond.min.js?1400333017"></script>
		

		<![endif]-->
<style>
      			body 	{
        		font-family: 'Play', sans-serif; -webkit-font-smoothing:subpixel-antialiased
      				}
    </style>

			<script type="text/javascript">
		$(document).ready(function() {

			//Setup the plugin, see readme for more examples
			var example = $("#example").flatWeatherPlugin({
			  location: "Tatabanya, HU", //city and region *required 
			  country: "HUNGARY",         //country *required 
			  //optional:
			  api: "yahoo", //default: openweathermap (openweathermap or yahoo)
			  language: "hu-HU",
			  //apikey: "620ed4326331df36591f3dfbdebff754",   //optional api key for openweather
			  view : "full", //default: full (partial, full, simple, today or forecast)
			  displayCityNameOnly : true, //default: false (true/false) if you want to display only city name
			  forecast: 4, //default: 5 (0 -5) how many days you want forecast
			  render: true, //default: true (true/false) if you want plugin to generate markup
			  loadingAnimation: true //default: true (true/false) if you want plugin to show loading animation
			  //units : "metric" or "imperial" default: "auto"
			});

		});
		</script>
			
		
<script type='text/javascript'>//<![CDATA[

$(function () {
    $('#container').highcharts({
        chart: {
            type: 'line'
        },
        title: {
            text: 'Összesítő diagram'
        },
        subtitle: {
            text: 'Ellátott ügyfelek helyszín alapján'
        },
        xAxis: {
            categories: [
        
'Ond vezér és Kós Károly út',
'Tas vezér út 2 mögött',
'1-es út melletti garázssor mögött',
'Vasútállomás',
'EON kerítés melletti csövek',
'Tesco mögötti csövek',
'APEH mellett',
'Május 1 park pince',
'Lukoil-lal szembeni csövek',
'Ady Endre és a patak között',
'Erdész úti garázssor',
'InterSpar mögötti csövek',
'Materiál területe',
'M1 felhajtó mellett',
'Gál István ltp. garázssor',
'M1 híd alatt',
'Erdész út 7',
'Posta út pince',
'Táncsics út PV épületei',
'Alsógallai vasútállomás',
'MÁV szálló mögötti terület',
'Teajárat',
'Bárdos gimnázium mellett',
'Helyszínhez nem köthető'


            ],
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Ellátott (fő)'
            }
        },
        tooltip: {
            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                '<td style="padding:0"><b>{point.y:.0f} fő</b></td></tr>',
            footerFormat: '</table>',
            shared: true,
            useHTML: true
        },
        plotOptions: {
            line: {
                dataLabels: {
                    enabled: true
                },
                enableMouseTracking: false
            }
        },
        series: [{
            name: 'Rendőrkapitányság',
            data: [12,1,1,47,0,12,5,0,5,0,1,3,2,3,0,2,11,0,2,1,1,0,0,9]

        }, {
            name: 'Közterület-felügyelet',
            data: [8,2,1,19,2,14,7,0,8,3,3,4,0,2,3,3,11,3,12,7,9,0,2,2]

        }, {
            name: 'USZSE',
            data: [2,16,27,43,14,13,5,21,13,14,7,10,13,5,10,4,25,6,6,3,0,36,0,86]

        }]
    });
});
//]]> 

</script>
		<script type="text/javascript">
    			$(window).load(function(){
        			$('#textModal').modal({
  				backdrop: 'static',
  				keyboard: false
				})
				});
		</script>

  </head> 

<body >


		<div class="box box-tiles">
		
			<div class="row">
				<div class="col-lg-12">
					<div class="box-body box-underline">
						<div class="box-head">
							<h1 class="text-standard"><i class="fa fa-fw fa-h-square text-support2 fa-spin"></i> Krízis <small>nyilvántartás <small><?= $ver; ?></small></small></h1>
								<div class="tools stick-top-right">
											<div class="btn-group btn-group-transparent">
												<div class="btn-group">
													<strong class="pull-right"><a class="btn btn-rounded btn-white" href="kilepes.php"><i class="fa fa-fw fa-sign-out text-info"></i> Kilépés</a></strong>
												</div>
											</div>
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-3">
					<div class="box-body">
						<div class="section-header">
							<div id="example">
							</div>
						</div>
						
					</div>
				</div>
				<div class="col-lg-9">
					<div class="box-body">
						<div class="section-header"><? include("hirfolyam.php"); ?></div>
					</div>
				</div>
			</div>



			<div class="row style-info text-center"><form method="post">
				<div class="col-lg-12">
					<div class="box-body"><? include ("body.php"); ?></div>
					<div class="box-head text-center">
						<header><button input type="submit" type="button" name="egy" formaction="adatbevitel.php" class="btn btn-lg btn-rounded btn-outline btn-success btn-loading-state" data-loading-text="<i class='fa fa-spinner fa-spin'></i> feldolgozás..."><i class="fa fa-check-square-o">		</i> <?= $nyelv['ZOLD_GOMB']; ?></button></header>	
						<header><button input type="submit" type="button" name="ketto" formaction="adatbevitel.php" class="btn btn-lg btn-rounded btn-outline btn-warning btn-loading-state" data-loading-text="<i class='fa fa-spinner fa-spin'></i> feldolgozás..."><i class="fa fa-exclamation-circle">	</i> <?= $nyelv['NARANCS_GOMB']; ?></button></header>
						<header><button input type="submit" type="button" name="harom" formaction="adatbevitel.php" class="btn btn-lg btn-rounded btn-outline btn-danger btn-loading-state" data-loading-text="<i class='fa fa-spinner fa-spin'></i> feldolgozás..."><i class="fa fa-exclamation-triangle">	</i> <?= $nyelv['PIROS_GOMB']; ?></button></header>
					</div>
				</div></form>
			</div>

			<div class="row style">
				<div class="col-lg-12">
					<div class="box-body"><? include ("footer-tab.php"); ?></div>
						
				</div>
			</div>
			<div class="row style text-center">
				<div class="col-lg-12">
					<div class="box-body"><span class="label label-success"><li class="fa fa-check"> </li></span> <?= $nyelv['ZOLD_GOMB']; ?> |  
					<span class="label label-warning"><li class="fa fa-exclamation-circle"> </li></span> <?= $nyelv['NARANCS_GOMB']; ?> | 
					<span class="label label-danger"><li class="fa fa-exclamation-triangle"> </li></span> <?= $nyelv['PIROS_GOMB']; ?></div>

			<div class="box-footer force-padding">
					<p class="text-gray"><i class="fa fa-lock"> </i> &copy; 2011 - 2016 HÜFNYI&trade; Krízis <small><?= $ver; ?></small></p>
					<p class="text-gray"><i class="fa fa-shield"> </i> Comodo <strong>PositiveSSL</strong> Certificate <small>A kapcsolat (hufnyi.hu) 128-bites titkosítást használ</small></p>
				</div>
						
				</div>
			</div>



		</div>
<? //include("krizis-modal.php"); ?>

	<!-- BEGIN JAVASCRIPT -->
		<script src="assets/js/libs/jquery/jquery-migrate-1.2.1.min.js"></script>
		<script src="assets/js/core/BootstrapFixed.js"></script>
		<script src="assets/js/libs/bootstrap/bootstrap.min.js"></script>
		<script src="assets/js/libs/spin.js/spin.min.js"></script>
		<script src="assets/js/libs/slimscroll/jquery.slimscroll.min.js"></script>
		<script src="assets/js/core/App.js"></script>
		<script src="assets/js/core/demo/Demo.js"></script>
		<script src="assets/js/core/demo/DemoUIMessages.js"></script>
		<script src="assets/js/libs/toastr/toastr.min.js"></script>
		<script src="assets/js/libs/multi-select/jquery.multi-select.js"></script>
		<script src="assets/js/libs/select2/select2.min.js"></script>
		<script src="assets/js/libs/inputmask/jquery.inputmask.bundle.min.js"></script>
		<script src="assets/js/core/demo/DemoFormComponents.js"></script>
	<!-- END JAVASCRIPT -->

<script>
      $(function() { 
    //    $("#example").popover('show');
	window.setTimeout("$('#example').popover('show')",2000);
	window.setTimeout("$('#example').popover('hide')",10000);
      });
</script>


<? 	
	include("uzenetek.php");
	unset($_SESSION["uzenet"]);
	unset($_SESSION["hirfolyam"]);
	unset($_SESSION["nincs_uzenet"]);
	unset($_SESSION["torolve"]);
?>
	</body>
</html>
<? mysql_close(); ?>