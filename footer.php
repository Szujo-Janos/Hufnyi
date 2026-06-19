<? 
if (date('Y')!='2011') $credit_ev = "2011 - ".date('Y');
else $credit_ev = "2011";
$time = microtime(); 
$time = explode(" ", $time); 
$time = $time[1] + $time[0]; 
$finish = $time; 
$totaltime = ($finish - $start);

///////// rendszer futás

$startDate = "2012-02-15";
$endDate   = date("Y-m-d"); 

$o_month = substr($startDate,5,2); 
$o_day = substr($startDate,8,2); 
$o_year = substr($startDate,0,4); 
$n_month = substr($endDate,5,2); 
$n_day = substr($endDate,8,2); 
$n_year = substr($endDate,0,4); 

if ($o_day > $n_day) 
			{ 
     				$r_days = 30 + ($n_day - $o_day); 
     				$o_month++; 
			}  
else 
     		$r_days = $n_day  - $o_day; 

	if ($o_month > $n_month) 
     				{ 
        				$r_month = 12 + ($n_month - $o_month); 
        				$o_year++; 
				} 
else

$r_month = $n_month - $o_month; 
$r_year = $n_year - $o_year; 
                 
$numDays  = $r_year . " év "; 
$numDays .= $r_month . " hónap "; 
$numDays .= $r_days . " nap ";
 
////////  vége

if(session_is_registered(myusername)){
print '<br><p align="center" class="noPrint"><a href="javascript:scroll(0,0)"><i class="icon-up-small"></i> Fel a lap tetejére</a><br>';
$contact = '';
/// url
function curPageURL() {
 $pageURL = 'http';
 if ($_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
 $pageURL .= "://";
 if ($_SERVER["SERVER_PORT"] != "80") {
  $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
 } else {
  $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
 }
 return $pageURL;
}


/// url vége
$url = curPageURL();
$log_modosit= "INSERT INTO `log` (`esetkezelo`,`url`) VALUES ('$_SESSION[felhasznalonev]', '$url');"; 
$data_log = mysql_query($log_modosit);
}
if(!session_is_registered(myusername)){ $contact = '<p align="center"><a href="contact.php"><i class="icon-mail-alt" title="Kapcsolat a fejlesztõvel"></i></a></p>'; $lakat = 'icon-lock-filled'; } else { $lakat = 'icon-lock-open-filled'; }
print '<strong><div class="kimutatas_footer"><p align="center"><i class="icon-lock-filled"></i>&copy; ' . $credit_ev . '  HÜFNYI&trade; ' . $verzio . '</strong><br>';
print $credit;
print '<br>Megfelel a hatályos 1/2000 SzCsM rendeletben foglalt adattartalomnak<br />Megfelel a hatályos 2011. évi CXII. törvény adatbiztonsági követelményeinek';
print '<p align="center"><i class="icon-shield"></i> Comodo <strong>PositiveSSL</strong> Certificate <small>A kapcsolat (hufnyi.hu) 128-bites titkosítást használ</small>';
//print '<p align="center"><i class="icon-shield"></i> RAPID<strong>SSL</strong> <small>A kapcsolat (hufnyi.hu) 128-bites titkosítást használ</small>';
print '<br><i class="icon-bat2"></i> <strong>Rendszer</strong> indítása óta eltelt idõ:<small> '.$numDays.' </small>';
include("update.php");
print '</p>';
print $contact;


//print "<p class='noPrint'>";
//printf ("<br>Az oldal %f másodperc alatt töltõdött be.", $totaltime);
//print '<br>Optimalizálva 1280x720 pixelnél magasabb felbontásra.</p>';

print'</div>';
print'</body></html>';
ob_end_flush();
?>