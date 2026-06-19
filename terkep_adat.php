<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <style type="text/css">
      html { height: 100% }
      body { height: 100%; margin: 0; padding: 0 }
      #map-canvas { height: 100% }
    </style>
    <script type="text/javascript"
      src="https://maps.googleapis.com/maps/api/js?key=GOOGLE_MAPS_API_KEY_PLACEHOLDER">
    </script>
    <script type="text/javascript">
      function initialize() {
        var mapOptions = {
          center: new google.maps.LatLng(-34.397, 150.644),
          zoom: 8
        };
        var map = new google.maps.Map(document.getElementById("map-canvas"),
            mapOptions);
      }
      google.maps.event.addDomListener(window, 'load', initialize);
    </script>
  </head>
   <script type="text/javascript">  
    //<![CDATA[  
      
    if (GBrowserIsCompatible()) {  
   
      var lastmarker;  
      var iwform = 'Enter details:<br>'  
                 + '<form action="#" onsubmit="process(this); return false" action="#">'  
                 + '  <textarea name="data" rows="5" cols="40"><\/textarea><br>'  
                 + '  <input type="submit" value="Submit" />'  
                 + '<\/form>';  
   
      // == creates a draggable marker with an input form ==  
      function createInputMarker(point) {  
        var marker = new GMarker(point,{draggable:true, icon:G_START_ICON});  
        GEvent.addListener(marker, "click", function() {  
          lastmarker = marker;  
          marker.openInfoWindowHtml(iwform);  
        });  
        map.addOverlay(marker);  
        marker.openInfoWindowHtml(iwform);  
        lastmarker=marker;  
        return marker;  
      }  
   
      // == creates a "normal" marker  
      function createMarker(point,text) {   
        var marker = new GMarker(point);  
        GEvent.addListener(marker,"click", function() {  
          marker.openInfoWindow(document.createTextNode(text));  
        });  
        map.addOverlay(marker);  
        return marker;  
      }  
   
      // == Display the map, with some controls and set the initial location   
      var map = new GMap2(document.getElementById("map"),{draggableCursor:"default"});  
      map.addControl(new GLargeMapControl());  
      map.addControl(new GMapTypeControl());  
      map.setCenter(new GLatLng(47.475, 19.062),6);         /* Induló koordináta + nagyítás*/  
   
      // == Listen for map click and add an input marker  
      GEvent.addListener(map,"click",function(overlay,point){  
        if (!overlay) {  
          createInputMarker(point);  
        }  
      });  
   
      function process(form) {  
        // == obtain the data  
        var details = form.data.value;  
        var lat = lastmarker.getPoint().lat();  
        var lng = lastmarker.getPoint().lng();  
        var url = "myserver.php?lat=" +lat+ "&lng=" +lng+ "&details="+details;  
   
        // ===== send the data to the server  
        GDownloadUrl(url, function(doc) {    });    
   
        // == remove the input marker and replace it with a completed marker  
        map.closeInfoWindow();  
        var marker = createMarker(lastmarker.getPoint(),details);  
        GEvent.trigger(marker,"click");  
   
      }  
        
    }  
      
    // display a warning if the browser was not compatible  
    else {  
      alert("Sorry, the Google Maps API is not compatible with this browser");  
    }  
   
    // This Javascript is based on code provided by the  
    // Community Church Javascript Team  
    // http://www.bisphamchurch.org.uk/     
    // http://econym.org.uk/gmap/  
   
    //]]>  
    </script>  
  <body>
    <div id="map-canvas"/>
  </body>
</html>