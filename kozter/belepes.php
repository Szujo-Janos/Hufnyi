<!DOCTYPE html>
<html lang="hu">
	<head>
		<title>HÜFNYI Krízis</title>

		<!-- BEGIN META -->
		<meta charset=iso-8859-2">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="keywords" content="HÜFNYI Krízis">
		<meta name="author" content="Szujó János | example@example.com">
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

		<!-- BEGIN STYLESHEETS -->
		<link href='https://fonts.googleapis.com/css?family=Play' rel='stylesheet' type='text/css'>
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/bootstrap.css?1400695306" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/boostbox.css?1401297311" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/boostbox_responsive.css?1400695309" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/font-awesome.min.css?1400333030" />
		<link type="text/css" rel="stylesheet" href="assets/css/theme-default/libs/toastr/toastr.css?1401216363" />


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
	</head>
<body class="body-dark">
		<!-- START LOGIN BOX -->
		<div class="box-type-login">
			<div class="box text-center">
				<div class="box-head">
					<h2 class="text-light text-white"><i class="fa fa-fw fa-h-square text-support2 fa-spin"></i> Krízis <small>nyilvántartás</small></h2>
					<h4 class="text-light text-inverse-alt">Adminisztrációs felület</h4>
				</div>
				<div class="box-body box-centered style-inverse">
					<h2 class="text-light">Szervezet autorizáció</h2>
					<br/>
					<form action="checklogin.php" method="post">
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-user"></i></span>
								<input type="text" class="form-control" name="myusername" placeholder="Azonosító">
							</div>
						</div>
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-lock"></i></span>
								<input type="password" class="form-control" name="mypassword" placeholder="Kulcs">
							</div>
						</div>
						<div class="row">
							<div class="col-xs-12 text-right">
								<button class="btn btn-primary" type="submit"><i class="fa fa-key"></i> Bejelentkezés</button>
								<input type="hidden" name="intezmeny_id" value="1366354430">
							</div>
						</div>
					</form>
				</div><!--end .box-body -->
				<div class="box-footer force-padding text-white">
					<p class="text-primary-alt"><i class="fa fa-lock"> </i> &copy; 2011 - 2016 HÜFNYI&trade; Krízis</p>
					<p class="text-primary-alt"><i class="fa fa-shield"> </i> Comodo <strong>PositiveSSL</strong> Certificate <small>A kapcsolat (hufnyi.hu) 128-bites titkosítást használ</small></p>
				</div>
			</div>
		</div>
		<!-- END LOGIN BOX -->

		<!-- BEGIN JAVASCRIPT -->
		<script src="assets/js/libs/jquery/jquery-1.11.0.min.js"></script>
		<script src="assets/js/libs/jquery/jquery-migrate-1.2.1.min.js"></script>
		<script src="assets/js/core/BootstrapFixed.js"></script>
		<script src="assets/js/libs/bootstrap/bootstrap.min.js"></script>
		<script src="assets/js/libs/spin.js/spin.min.js"></script>
		<script src="assets/js/libs/slimscroll/jquery.slimscroll.min.js"></script>
		<script src="assets/js/core/App.js"></script>
		<script src="assets/js/core/demo/Demo.js"></script>
		<!-- END JAVASCRIPT -->

</body>
</html>