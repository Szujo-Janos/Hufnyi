<?
function printQRCode($u, $alt, $size = 64 ) {
    return '<img alt="' . $alt . '" title="' . $alt . '" src="http://chart.apis.google.com/chart?chs=' . $size . 'x' . $size . '&cht=qr&chl=' . $u . '&choe=ISO-8859-2" />';
} 
?>