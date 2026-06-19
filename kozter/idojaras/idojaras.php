<!DOCTYPE html>
<html>
	<head>
		<title>Weather Plugin Example</title>

		<head>
		<link href="../idojaras/css/flatWeatherPlugin.css" rel="stylesheet">
		
		<script src="../idojaras/js/jquery-2.1.1.min.js"></script>
		
		<script src="../idojaras/js/jquery.flatWeatherPlugin.min.js"></script>  

		<script type="text/javascript">
		$(document).ready(function() {

			//Setup the plugin, see readme for more examples
			var example = $("#example").flatWeatherPlugin({
			  location: "Tatabánya", //city and region *required 
			  country: "HUNGARY",         //country *required 
			  //optional:
			//  api: "yahoo", //default: openweathermap (openweathermap or yahoo)
			api: "openweathermap", //default: openweathermap (openweathermap or yahoo)
			  apikey: "620ed4326331df36591f3dfbdebff754",   //optional api key for openweather
			  view : "full", //default: full (partial, full, simple, today or forecast)
			  displayCityNameOnly : true, //default: false (true/false) if you want to display only city name
			  forecast: 4, //default: 5 (0 -5) how many days you want forecast
			  render: true, //default: true (true/false) if you want plugin to generate markup
			  loadingAnimation: true //default: true (true/false) if you want plugin to show loading animation
			  //units : "metric" or "imperial" default: "auto"
			});

		});
		</script>
		<style>
			
			/* style the container however you please */
			#example {
				color:#000; 
			//	background: #e74c3c;
				padding: 10px;
				margin: 30px auto;
				width: 100%;
				border-radius: 1px;
			}

			/* styling for this page only, ignore */
			

		</style>


	</head>
	<body>
	
	</body>
</html>
