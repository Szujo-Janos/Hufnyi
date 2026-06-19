<?
ob_start();
require("auth.php");
require("inc.php");
require("kapcsolat.php");
echo $header;
echo $bar;
$nap =date(d);
$ho = date(m);
$ma = date('Y-m-d');

function count_days($date1, $date2){
    $each_hours = 60 * 60 * 24;//seconds in a day
    $s_date1 = strtotime($date1);// seconds for $date1
    $s_date2 = strtotime($date2);// seconds for $date2
    $s_date_diff = abs($s_date1 - $s_date2);//different of the two dates in seconds
    $days = round($s_date_diff / $each_hours);//divided the different with second in a day
	//$days = $s_date_diff / $each_hours;//divided the different with second in a day
    return $days;
}



If(ISSET($_GET['ev'])) { $ev = $_GET['ev']; } else { $ev = date(Y); } 

if ($ho == 1) { $hon = "December"; } 
elseif ($ho == 2) { $hon = "Január"; }
elseif ($ho == 3) { $hon = "Február"; }
elseif ($ho == 4) { $hon = "Március"; }
elseif ($ho == 5) { $hon = "Április"; }
elseif ($ho == 6) { $hon = "Május"; }
elseif ($ho == 7) { $hon = "Június"; }
elseif ($ho == 8) { $hon = "Július"; }
elseif ($ho == 9) { $hon = "Augusztus"; }
elseif ($ho == 10) { $hon = "Szeptember"; }
elseif ($ho == 11) { $hon = "Október"; }
elseif ($ho == 12) { $hon = "November"; }
$hob = $ho-1;
if ($hob == 0) $hob = 12;
$hobs = $ev."-".$hob.date('-d');
//$elozo_honap;

//print $ho.$hon.$hob;
?>
<?
//Teajárat results

$adat_teajarat_elozo_honap_query = mysql_query("SELECT * FROM teajarat WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_teajarat_elozo_honap = mysql_num_rows($adat_teajarat_elozo_honap_query);

$adat_teajarat_iden_query = mysql_query("SELECT * FROM teajarat WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_teajarat_iden = mysql_num_rows($adat_teajarat_iden_query);

$adat_teajarat_iden_ferfi_query = mysql_query("SELECT * FROM teajarat INNER JOIN hufnyi ON hufnyi.id = teajarat.id WHERE year(teajarat.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());

//$adat_teajarat_iden_ferfi_queryx = mysql_query("SELECT * FROM teajarat INNER JOIN ugyfelfogadas ON ugyfelfogadas.id = teajarat.id WHERE teajarat.frissites_datum > (DATE_SUB('2012-03-31', INTERVAL 90 DAY)) GROUP BY ugyfelfogadas.id") or die(mysql_error());

//$adat_teajarat_iden_ossz = mysql_num_rows($adat_teajarat_iden_ferfi_queryx);

$adat_teajarat_iden_ferfi = mysql_num_rows($adat_teajarat_iden_ferfi_query);

$adat_teajarat_7_query = mysql_query("SELECT * FROM teajarat WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_teajarat_7 = mysql_num_rows($adat_teajarat_7_query);

$adat_teajarat_7_ferfi_query = mysql_query("SELECT * FROM teajarat INNER JOIN hufnyi ON hufnyi.id = teajarat.id WHERE teajarat.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_7_ferfi = mysql_num_rows($adat_teajarat_7_ferfi_query);


$adat_teajarat_30_query = mysql_query("SELECT * FROM teajarat WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_teajarat_30 = mysql_num_rows($adat_teajarat_30_query);

$adat_teajarat_30_ferfi_query = mysql_query("SELECT * FROM teajarat INNER JOIN hufnyi ON hufnyi.id = teajarat.id WHERE teajarat.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_30_ferfi = mysql_num_rows($adat_teajarat_30_ferfi_query);

$adat_teajarat_120_query = mysql_query("SELECT * FROM teajarat WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());

// NRSZH
// $adat_teajarat_120_query = mysql_query("SELECT * FROM teajarat WHERE frissites_datum > (DATE_SUB('2012-03-31', INTERVAL 90 DAY)) GROUP BY id") or die(mysql_error());
$adat_teajarat_120 = mysql_num_rows($adat_teajarat_120_query);

$adat_teajarat_120_ferfi_query = mysql_query("SELECT * FROM teajarat INNER JOIN hufnyi ON hufnyi.id = teajarat.id WHERE teajarat.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_120_ferfi = mysql_num_rows($adat_teajarat_120_ferfi_query);

$adat_teajarat_365_query = mysql_query("SELECT * FROM teajarat WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_teajarat_365 = mysql_num_rows($adat_teajarat_365_query);

$adat_teajarat_365_ferfi_query = mysql_query("SELECT * FROM teajarat INNER JOIN hufnyi ON hufnyi.id = teajarat.id WHERE teajarat.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_365_ferfi = mysql_num_rows($adat_teajarat_365_ferfi_query);

//Teajárat 2 results

$adat_teajarat_2_elozo_honap_query = mysql_query("SELECT * FROM teajarat_2 WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_teajarat_2_elozo_honap = mysql_num_rows($adat_teajarat_2_elozo_honap_query);

$adat_teajarat_2_iden_query = mysql_query("SELECT * FROM teajarat_2 WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_teajarat_2_iden = mysql_num_rows($adat_teajarat_2_iden_query);

$adat_teajarat_2_iden_ferfi_query = mysql_query("SELECT * FROM teajarat_2 INNER JOIN hufnyi ON hufnyi.id = teajarat_2.id WHERE year(teajarat_2.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_2_iden_ferfi = mysql_num_rows($adat_teajarat_2_iden_ferfi_query);

$adat_teajarat_2_7_query = mysql_query("SELECT * FROM teajarat_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());

// NRSZH
//$adat_teajarat_2_7_query = mysql_query("SELECT * FROM teajarat_2 WHERE frissites_datum > (DATE_SUB('2012-03-31', INTERVAL 90 DAY)) GROUP BY id") or die(mysql_error());
$adat_teajarat_2_7 = mysql_num_rows($adat_teajarat_2_7_query);

$adat_teajarat_2_7_ferfi_query = mysql_query("SELECT * FROM teajarat_2 INNER JOIN hufnyi ON hufnyi.id = teajarat_2.id WHERE teajarat_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_2_7_ferfi = mysql_num_rows($adat_teajarat_2_7_ferfi_query);


$adat_teajarat_2_30_query = mysql_query("SELECT * FROM teajarat_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_teajarat_2_30 = mysql_num_rows($adat_teajarat_2_30_query);

$adat_teajarat_2_30_ferfi_query = mysql_query("SELECT * FROM teajarat_2 INNER JOIN hufnyi ON hufnyi.id = teajarat_2.id WHERE teajarat_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_2_30_ferfi = mysql_num_rows($adat_teajarat_2_30_ferfi_query);

$adat_teajarat_2_120_query = mysql_query("SELECT * FROM teajarat_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_teajarat_2_120 = mysql_num_rows($adat_teajarat_2_120_query);

$adat_teajarat_2_120_ferfi_query = mysql_query("SELECT * FROM teajarat_2 INNER JOIN hufnyi ON hufnyi.id = teajarat_2.id WHERE teajarat_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_2_120_ferfi = mysql_num_rows($adat_teajarat_2_120_ferfi_query);

$adat_teajarat_2_365_query = mysql_query("SELECT * FROM teajarat_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_teajarat_2_365 = mysql_num_rows($adat_teajarat_2_365_query);

$adat_teajarat_2_365_ferfi_query = mysql_query("SELECT * FROM teajarat_2 INNER JOIN hufnyi ON hufnyi.id = teajarat_2.id WHERE teajarat_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_teajarat_2_365_ferfi = mysql_num_rows($adat_teajarat_2_365_ferfi_query);

//Gondozó 1 results

$adat_gondozo_1_elozo_honap_query = mysql_query("SELECT * FROM reszletek WHERE adatbazis = 5 AND month(frissites_datum)='$hob'") or die(mysql_error());
$adat_gondozo_1_elozo_honap = mysql_num_rows($adat_gondozo_1_elozo_honap_query);

$adat_gondozo_1_iden_query = mysql_query("SELECT * FROM reszletek WHERE adatbazis = 5 AND year(frissites_datum)='$ev'") or die(mysql_error());
$adat_gondozo_1_iden = mysql_num_rows($adat_gondozo_1_iden_query);

$adat_gondozo_1_iden_ferfi_query = mysql_query("SELECT * FROM gondozo_1 INNER JOIN hufnyi ON hufnyi.id = gondozo_1.id WHERE year(gondozo_1.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_1_iden_ferfi = mysql_num_rows($adat_gondozo_1_iden_ferfi_query);

$adat_gondozo_1_7_query = mysql_query("SELECT * FROM reszletek WHERE adatbazis = 5 AND frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_gondozo_1_7 = mysql_num_rows($adat_gondozo_1_7_query);

$adat_gondozo_1_7_ferfi_query = mysql_query("SELECT * FROM gondozo_1 INNER JOIN hufnyi ON hufnyi.id = gondozo_1.id WHERE gondozo_1.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_1_7_ferfi = mysql_num_rows($adat_gondozo_1_7_ferfi_query);


$adat_gondozo_1_30_query = mysql_query("SELECT * FROM reszletek WHERE adatbazis = 5 AND frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_gondozo_1_30 = mysql_num_rows($adat_gondozo_1_30_query);

$adat_gondozo_1_30_ferfi_query = mysql_query("SELECT * FROM gondozo_1 INNER JOIN hufnyi ON hufnyi.id = gondozo_1.id WHERE gondozo_1.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_1_30_ferfi = mysql_num_rows($adat_gondozo_1_30_ferfi_query);

$adat_gondozo_1_120_query = mysql_query("SELECT * FROM reszletek WHERE adatbazis = 5 AND frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_gondozo_1_120 = mysql_num_rows($adat_gondozo_1_120_query);

$adat_gondozo_1_120_ferfi_query = mysql_query("SELECT * FROM gondozo_1 INNER JOIN hufnyi ON hufnyi.id = gondozo_1.id WHERE gondozo_1.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_1_120_ferfi = mysql_num_rows($adat_gondozo_1_120_ferfi_query);

$adat_gondozo_1_365_query = mysql_query("SELECT * FROM reszletek WHERE adatbazis = 5 AND frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_gondozo_1_365 = mysql_num_rows($adat_gondozo_1_365_query);

$adat_gondozo_1_365_ferfi_query = mysql_query("SELECT * FROM gondozo_1 INNER JOIN hufnyi ON hufnyi.id = gondozo_1.id WHERE gondozo_1.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_1_365_ferfi = mysql_num_rows($adat_gondozo_1_365_ferfi_query);

//Esetkezelés 1 results

$eset_elozo_honap_query = mysql_query("SELECT * FROM esetkezeles WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$eset_elozo_honap = mysql_num_rows($eset_elozo_honap_query);

$eset_iden_query = mysql_query("SELECT * FROM esetkezeles WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$eset_iden = mysql_num_rows($eset_iden_query);

$eset_iden_ferfi_query = mysql_query("SELECT * FROM esetkezeles INNER JOIN hufnyi ON hufnyi.id = esetkezeles.id WHERE year(esetkezeles.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$eset_iden_ferfi = mysql_num_rows($eset_iden_ferfi_query);

$eset_7_query = mysql_query("SELECT * FROM esetkezeles WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$eset_7 = mysql_num_rows($eset_7_query);

$eset_7_ferfi_query = mysql_query("SELECT * FROM esetkezeles INNER JOIN hufnyi ON hufnyi.id = esetkezeles.id WHERE esetkezeles.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$eset_7_ferfi = mysql_num_rows($eset_7_ferfi_query);


$eset_30_query = mysql_query("SELECT * FROM esetkezeles WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$eset_30 = mysql_num_rows($eset_30_query);

$eset_30_ferfi_query = mysql_query("SELECT * FROM esetkezeles INNER JOIN hufnyi ON hufnyi.id = esetkezeles.id WHERE esetkezeles.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$eset_30_ferfi = mysql_num_rows($eset_30_ferfi_query);

$eset_120_query = mysql_query("SELECT * FROM esetkezeles WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$eset_120 = mysql_num_rows($eset_120_query);

$eset_120_ferfi_query = mysql_query("SELECT * FROM esetkezeles INNER JOIN hufnyi ON hufnyi.id = esetkezeles.id WHERE esetkezeles.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$eset_120_ferfi = mysql_num_rows($eset_120_ferfi_query);

$eset_365_query = mysql_query("SELECT * FROM esetkezeles WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$eset_365 = mysql_num_rows($eset_365_query);

$eset_365_ferfi_query = mysql_query("SELECT * FROM esetkezeles INNER JOIN hufnyi ON hufnyi.id = esetkezeles.id WHERE esetkezeles.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$eset_365_ferfi = mysql_num_rows($eset_365_ferfi_query);


//Gondozo 2 results

$adat_gondozo_2_elozo_honap_query = mysql_query("SELECT * FROM gondozo_2 WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_gondozo_2_elozo_honap = mysql_num_rows($adat_gondozo_2_elozo_honap_query);

$adat_gondozo_2_iden_query = mysql_query("SELECT * FROM gondozo_2 WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_gondozo_2_iden = mysql_num_rows($adat_gondozo_2_iden_query);

$adat_gondozo_2_iden_ferfi_query = mysql_query("SELECT * FROM gondozo_2 INNER JOIN hufnyi ON hufnyi.id = gondozo_2.id WHERE year(gondozo_2.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_2_iden_ferfi = mysql_num_rows($adat_gondozo_2_iden_ferfi_query);

$adat_gondozo_2_7_query = mysql_query("SELECT * FROM gondozo_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_gondozo_2_7 = mysql_num_rows($adat_gondozo_2_7_query);

$adat_gondozo_2_7_ferfi_query = mysql_query("SELECT * FROM gondozo_2 INNER JOIN hufnyi ON hufnyi.id = gondozo_2.id WHERE gondozo_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_2_7_ferfi = mysql_num_rows($adat_gondozo_2_7_ferfi_query);


$adat_gondozo_2_30_query = mysql_query("SELECT * FROM gondozo_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_gondozo_2_30 = mysql_num_rows($adat_gondozo_2_30_query);

$adat_gondozo_2_30_ferfi_query = mysql_query("SELECT * FROM gondozo_2 INNER JOIN hufnyi ON hufnyi.id = gondozo_2.id WHERE gondozo_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_2_30_ferfi = mysql_num_rows($adat_gondozo_2_30_ferfi_query);

$adat_gondozo_2_120_query = mysql_query("SELECT * FROM gondozo_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_gondozo_2_120 = mysql_num_rows($adat_gondozo_2_120_query);

$adat_gondozo_2_120_ferfi_query = mysql_query("SELECT * FROM gondozo_2 INNER JOIN hufnyi ON hufnyi.id = gondozo_2.id WHERE gondozo_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_2_120_ferfi = mysql_num_rows($adat_gondozo_2_120_ferfi_query);

$adat_gondozo_2_365_query = mysql_query("SELECT * FROM gondozo_2 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_gondozo_2_365 = mysql_num_rows($adat_gondozo_2_365_query);

$adat_gondozo_2_365_ferfi_query = mysql_query("SELECT * FROM gondozo_2 INNER JOIN hufnyi ON hufnyi.id = gondozo_2.id WHERE gondozo_2.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_2_365_ferfi = mysql_num_rows($adat_gondozo_2_365_ferfi_query);

//Gondozo 3 results

$adat_gondozo_3_elozo_honap_query = mysql_query("SELECT * FROM gondozo_3 WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_gondozo_3_elozo_honap = mysql_num_rows($adat_gondozo_3_elozo_honap_query);

$adat_gondozo_3_iden_query = mysql_query("SELECT * FROM gondozo_3 WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_gondozo_3_iden = mysql_num_rows($adat_gondozo_3_iden_query);

$adat_gondozo_3_iden_ferfi_query = mysql_query("SELECT * FROM gondozo_3 INNER JOIN hufnyi ON hufnyi.id = gondozo_3.id WHERE year(gondozo_3.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_3_iden_ferfi = mysql_num_rows($adat_gondozo_3_iden_ferfi_query);

$adat_gondozo_3_7_query = mysql_query("SELECT * FROM gondozo_3 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_gondozo_3_7 = mysql_num_rows($adat_gondozo_3_7_query);

$adat_gondozo_3_7_ferfi_query = mysql_query("SELECT * FROM gondozo_3 INNER JOIN hufnyi ON hufnyi.id = gondozo_3.id WHERE gondozo_3.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_3_7_ferfi = mysql_num_rows($adat_gondozo_3_7_ferfi_query);


$adat_gondozo_3_30_query = mysql_query("SELECT * FROM gondozo_3 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_gondozo_3_30 = mysql_num_rows($adat_gondozo_3_30_query);

$adat_gondozo_3_30_ferfi_query = mysql_query("SELECT * FROM gondozo_3 INNER JOIN hufnyi ON hufnyi.id = gondozo_3.id WHERE gondozo_3.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_3_30_ferfi = mysql_num_rows($adat_gondozo_3_30_ferfi_query);

$adat_gondozo_3_120_query = mysql_query("SELECT * FROM gondozo_3 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_gondozo_3_120 = mysql_num_rows($adat_gondozo_3_120_query);

$adat_gondozo_3_120_ferfi_query = mysql_query("SELECT * FROM gondozo_3 INNER JOIN hufnyi ON hufnyi.id = gondozo_3.id WHERE gondozo_3.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_3_120_ferfi = mysql_num_rows($adat_gondozo_3_120_ferfi_query);

$adat_gondozo_3_365_query = mysql_query("SELECT * FROM gondozo_3 WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_gondozo_3_365 = mysql_num_rows($adat_gondozo_3_365_query);

$adat_gondozo_3_365_ferfi_query = mysql_query("SELECT * FROM gondozo_3 INNER JOIN hufnyi ON hufnyi.id = gondozo_3.id WHERE gondozo_3.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_gondozo_3_365_ferfi = mysql_num_rows($adat_gondozo_3_365_ferfi_query);

//Nappali melegedõ results

$adat_nappali_elozo_honap_query = mysql_query("SELECT * FROM nappali_melegedo WHERE month(frissites_datum)='$hob'") or die(mysql_error());

// $adat_nappali_elozo_honap_query = mysql_query("SELECT * FROM nappali_melegedo WHERE year(frissites_datum)='$ev' AND month(frissites_datum) between month (now()-1) and month (now())") or die(mysql_error());

$adat_nappali_elozo_honap = mysql_num_rows($adat_nappali_elozo_honap_query);

$adat_nappali_iden_query = mysql_query("SELECT * FROM nappali_melegedo WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_nappali_iden = mysql_num_rows($adat_nappali_iden_query);

$adat_nappali_iden_ferfi_query = mysql_query("SELECT * FROM nappali_melegedo INNER JOIN hufnyi ON hufnyi.id = nappali_melegedo.id WHERE year(nappali_melegedo.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_nappali_iden_ferfi = mysql_num_rows($adat_nappali_iden_ferfi_query);

$adat_nappali_7_query = mysql_query("SELECT * FROM nappali_melegedo WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_nappali_7 = mysql_num_rows($adat_nappali_7_query);

$adat_nappali_7_ferfi_query = mysql_query("SELECT * FROM nappali_melegedo INNER JOIN hufnyi ON hufnyi.id = nappali_melegedo.id WHERE nappali_melegedo.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_nappali_7_ferfi = mysql_num_rows($adat_nappali_7_ferfi_query);

$adat_nappali_30_query = mysql_query("SELECT * FROM nappali_melegedo WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_nappali_30 = mysql_num_rows($adat_nappali_30_query);

$adat_nappali_30_ferfi_query = mysql_query("SELECT * FROM nappali_melegedo INNER JOIN hufnyi ON hufnyi.id = nappali_melegedo.id WHERE nappali_melegedo.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_nappali_30_ferfi = mysql_num_rows($adat_nappali_30_ferfi_query);

$adat_nappali_120_query = mysql_query("SELECT * FROM nappali_melegedo WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_nappali_120 = mysql_num_rows($adat_nappali_120_query);

$adat_nappali_120_ferfi_query = mysql_query("SELECT * FROM nappali_melegedo INNER JOIN hufnyi ON hufnyi.id = nappali_melegedo.id WHERE nappali_melegedo.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_nappali_120_ferfi = mysql_num_rows($adat_nappali_120_ferfi_query);

$adat_nappali_365_query = mysql_query("SELECT * FROM nappali_melegedo WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_nappali_365 = mysql_num_rows($adat_nappali_365_query);

$adat_nappali_365_ferfi_query = mysql_query("SELECT * FROM nappali_melegedo INNER JOIN hufnyi ON hufnyi.id = nappali_melegedo.id WHERE nappali_melegedo.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_nappali_365_ferfi = mysql_num_rows($adat_nappali_365_ferfi_query);

//Zsilipszoba melegedõ results

$adat_zsilipszoba_elozo_honap_query = mysql_query("SELECT * FROM idoszakos WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_zsilipszoba_elozo_honap = mysql_num_rows($adat_zsilipszoba_elozo_honap_query);

$adat_zsilipszoba_iden_query = mysql_query("SELECT * FROM idoszakos WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_zsilipszoba_iden = mysql_num_rows($adat_zsilipszoba_iden_query);

$adat_zsilipszoba_iden_ferfi_query = mysql_query("SELECT * FROM idoszakos INNER JOIN hufnyi ON hufnyi.id = idoszakos.id WHERE year(idoszakos.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_zsilipszoba_iden_ferfi = mysql_num_rows($adat_zsilipszoba_iden_ferfi_query);

$adat_zsilipszoba_7_query = mysql_query("SELECT * FROM idoszakos WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_zsilipszoba_7 = mysql_num_rows($adat_zsilipszoba_7_query);

$adat_zsilipszoba_7_ferfi_query = mysql_query("SELECT * FROM idoszakos INNER JOIN hufnyi ON hufnyi.id = idoszakos.id WHERE idoszakos.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_zsilipszoba_7_ferfi = mysql_num_rows($adat_zsilipszoba_7_ferfi_query);

$adat_zsilipszoba_30_query = mysql_query("SELECT * FROM idoszakos WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_zsilipszoba_30 = mysql_num_rows($adat_zsilipszoba_30_query);

$adat_zsilipszoba_30_ferfi_query = mysql_query("SELECT * FROM idoszakos INNER JOIN hufnyi ON hufnyi.id = idoszakos.id WHERE idoszakos.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_zsilipszoba_30_ferfi = mysql_num_rows($adat_zsilipszoba_30_ferfi_query);

$adat_zsilipszoba_120_query = mysql_query("SELECT * FROM idoszakos WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_zsilipszoba_120 = mysql_num_rows($adat_zsilipszoba_120_query);

$adat_zsilipszoba_120_ferfi_query = mysql_query("SELECT * FROM idoszakos INNER JOIN hufnyi ON hufnyi.id = idoszakos.id WHERE idoszakos.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_zsilipszoba_120_ferfi = mysql_num_rows($adat_zsilipszoba_120_ferfi_query);

$adat_zsilipszoba_365_query = mysql_query("SELECT * FROM idoszakos WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_zsilipszoba_365 = mysql_num_rows($adat_zsilipszoba_365_query);

$adat_zsilipszoba_365_ferfi_query = mysql_query("SELECT * FROM idoszakos INNER JOIN hufnyi ON hufnyi.id = idoszakos.id WHERE idoszakos.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_zsilipszoba_365_ferfi = mysql_num_rows($adat_zsilipszoba_365_ferfi_query);

//munkaugy results

$adat_munkaugy_elozo_honap_query = mysql_query("SELECT * FROM munkaugy WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_munkaugy_elozo_honap = mysql_num_rows($adat_munkaugy_elozo_honap_query);

$adat_munkaugy_iden_query = mysql_query("SELECT * FROM munkaugy WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_munkaugy_iden = mysql_num_rows($adat_munkaugy_iden_query);

$adat_munkaugy_iden_ferfi_query = mysql_query("SELECT * FROM munkaugy INNER JOIN hufnyi ON hufnyi.id = munkaugy.id WHERE year(munkaugy.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_munkaugy_iden_ferfi = mysql_num_rows($adat_munkaugy_iden_ferfi_query);

$adat_munkaugy_7_query = mysql_query("SELECT * FROM munkaugy WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_munkaugy_7 = mysql_num_rows($adat_munkaugy_7_query);

$adat_munkaugy_7_ferfi_query = mysql_query("SELECT * FROM munkaugy INNER JOIN hufnyi ON hufnyi.id = munkaugy.id WHERE munkaugy.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_munkaugy_7_ferfi = mysql_num_rows($adat_munkaugy_7_ferfi_query);

$adat_munkaugy_30_query = mysql_query("SELECT * FROM munkaugy WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_munkaugy_30 = mysql_num_rows($adat_munkaugy_30_query);

$adat_munkaugy_30_ferfi_query = mysql_query("SELECT * FROM munkaugy INNER JOIN hufnyi ON hufnyi.id = munkaugy.id WHERE munkaugy.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_munkaugy_30_ferfi = mysql_num_rows($adat_munkaugy_30_ferfi_query);

$adat_munkaugy_120_query = mysql_query("SELECT * FROM munkaugy WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());
$adat_munkaugy_120 = mysql_num_rows($adat_munkaugy_120_query);

$adat_munkaugy_120_ferfi_query = mysql_query("SELECT * FROM munkaugy INNER JOIN hufnyi ON hufnyi.id = munkaugy.id WHERE munkaugy.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_munkaugy_120_ferfi = mysql_num_rows($adat_munkaugy_120_ferfi_query);

$adat_munkaugy_365_query = mysql_query("SELECT * FROM munkaugy WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_munkaugy_365 = mysql_num_rows($adat_munkaugy_365_query);

$adat_munkaugy_365_ferfi_query = mysql_query("SELECT * FROM munkaugy INNER JOIN hufnyi ON hufnyi.id = munkaugy.id WHERE munkaugy.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_munkaugy_365_ferfi = mysql_num_rows($adat_munkaugy_365_ferfi_query);

//Ügyfelfogadas melegedõ results

$adat_ugyfelfogadas_elozo_honap_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE month(frissites_datum)='$hob'") or die(mysql_error());
$adat_ugyfelfogadas_elozo_honap = mysql_num_rows($adat_ugyfelfogadas_elozo_honap_query);

$adat_ugyfelfogadas_iden_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE year(frissites_datum)='$ev'") or die(mysql_error());
$adat_ugyfelfogadas_iden = mysql_num_rows($adat_ugyfelfogadas_iden_query);

$adat_ugyfelfogadas_iden_ferfi_query = mysql_query("SELECT * FROM ugyfelfogadas INNER JOIN hufnyi ON hufnyi.id = ugyfelfogadas.id WHERE year(ugyfelfogadas.frissites_datum)='$ev' AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_ugyfelfogadas_iden_ferfi = mysql_num_rows($adat_ugyfelfogadas_iden_ferfi_query);

$adat_ugyfelfogadas_7_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY))") or die(mysql_error());
$adat_ugyfelfogadas_7 = mysql_num_rows($adat_ugyfelfogadas_7_query);

$adat_ugyfelfogadas_7_ferfi_query = mysql_query("SELECT * FROM ugyfelfogadas INNER JOIN hufnyi ON hufnyi.id = ugyfelfogadas.id WHERE ugyfelfogadas.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 6 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_ugyfelfogadas_7_ferfi = mysql_num_rows($adat_ugyfelfogadas_7_ferfi_query);

$adat_ugyfelfogadas_30_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY))") or die(mysql_error());
$adat_ugyfelfogadas_30 = mysql_num_rows($adat_ugyfelfogadas_30_query);

$adat_ugyfelfogadas_30_ferfi_query = mysql_query("SELECT * FROM ugyfelfogadas INNER JOIN hufnyi ON hufnyi.id = ugyfelfogadas.id WHERE ugyfelfogadas.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 29 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_ugyfelfogadas_30_ferfi = mysql_num_rows($adat_ugyfelfogadas_30_ferfi_query);

$adat_ugyfelfogadas_120_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY))") or die(mysql_error());

// NRSZH
//$adat_ugyfelfogadas_120_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE frissites_datum > (DATE_SUB('2012-03-31', INTERVAL 90 DAY)) GROUP BY id") or die(mysql_error());

$adat_ugyfelfogadas_120 = mysql_num_rows($adat_ugyfelfogadas_120_query);

$adat_ugyfelfogadas_120_ferfi_query = mysql_query("SELECT * FROM ugyfelfogadas INNER JOIN hufnyi ON hufnyi.id = ugyfelfogadas.id WHERE ugyfelfogadas.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 119 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_ugyfelfogadas_120_ferfi = mysql_num_rows($adat_ugyfelfogadas_120_ferfi_query);

$adat_ugyfelfogadas_365_query = mysql_query("SELECT * FROM ugyfelfogadas WHERE frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY))") or die(mysql_error());
$adat_ugyfelfogadas_365 = mysql_num_rows($adat_ugyfelfogadas_365_query);

$adat_ugyfelfogadas_365_ferfi_query = mysql_query("SELECT * FROM ugyfelfogadas INNER JOIN hufnyi ON hufnyi.id = ugyfelfogadas.id WHERE ugyfelfogadas.frissites_datum > (DATE_SUB(CURDATE(), INTERVAL 364 DAY)) AND hufnyi.neme='férfi'") or die(mysql_error());
$adat_ugyfelfogadas_365_ferfi = mysql_num_rows($adat_ugyfelfogadas_365_ferfi_query);

//Összesen

$osszesen_teajarat_query = mysql_query("SELECT frissites_datum  FROM teajarat")or die(mysql_error());
$osszesen_teajarat = mysql_num_rows($osszesen_teajarat_query);

$osszesen_teajarat_2_query = mysql_query("SELECT frissites_datum  FROM teajarat_2")or die(mysql_error());
$osszesen_teajarat_2 = mysql_num_rows($osszesen_teajarat_2_query);

$osszesen_nappali_query = mysql_query("SELECT frissites_datum  FROM nappali_melegedo")or die(mysql_error());
$osszesen_nappali = mysql_num_rows($osszesen_nappali_query);

$osszesen_zsilipszoba_query = mysql_query("SELECT frissites_datum  FROM idoszakos")or die(mysql_error());
$osszesen_zsilipszoba = mysql_num_rows($osszesen_zsilipszoba_query);

$osszesen_ugyfelfogadas_query = mysql_query("SELECT frissites_datum  FROM ugyfelfogadas")or die(mysql_error());
$osszesen_ugyfelfogadas = mysql_num_rows($osszesen_ugyfelfogadas_query);

$osszesen_gondozo_1_query = mysql_query("SELECT frissites_datum  FROM gondozo_1")or die(mysql_error());
$osszesen_gondozo_1 = mysql_num_rows($osszesen_gondozo_1_query);

$osszesen_gondozo_2_query = mysql_query("SELECT frissites_datum  FROM gondozo_2")or die(mysql_error());
$osszesen_gondozo_2 = mysql_num_rows($osszesen_gondozo_2_query);

$osszesen_gondozo_3_query = mysql_query("SELECT frissites_datum  FROM gondozo_3")or die(mysql_error());
$osszesen_gondozo_3 = mysql_num_rows($osszesen_gondozo_3_query);

$osszesen_eset_query = mysql_query("SELECT frissites_datum  FROM esetkezeles")or die(mysql_error());
$osszesen_eset = mysql_num_rows($osszesen_eset_query);

$osszesen_munkaugy_query = mysql_query("SELECT frissites_datum  FROM munkaugy")or die(mysql_error());
$osszesen_munkaugy = mysql_num_rows($osszesen_munkaugy_query);

// Szolgáltatások összesen

$szolgaltatasok_osszesen = ($osszesen_teajarat + $osszesen_teajarat_2 + $osszesen_gondozo_1 + $osszesen_gondozo_2 + $osszesen_gondozo_3 + $osszesen_zsilipszoba + $osszesen_nappali + $osszesen_ugyfelfogadas);

//Ügyfelek száma

$ugyfelek_szama_query = mysql_query("SELECT id  FROM hufnyi")or die(mysql_error());
$ugyfelek_szama = mysql_num_rows($ugyfelek_szama_query);

//Diagram fgv
//Teajárat

$diagramteajarathet = $adat_teajarat_7_ferfi.$ferfi." | ".($adat_teajarat_7-$adat_teajarat_7_ferfi).$no."<br><strong>".$adat_teajarat_7."</strong>";
$diagramteajaratharminc = $adat_teajarat_30_ferfi.$ferfi." | ".($adat_teajarat_30-$adat_teajarat_30_ferfi).$no."<br><strong>".$adat_teajarat_30."</strong>";
$diagramteajaratszazhusz = $adat_teajarat_120_ferfi.$ferfi." | ".($adat_teajarat_120-$adat_teajarat_120_ferfi).$no."<br><strong>".$adat_teajarat_120."</strong>";
$diagramteajaratharomhatvanot = $adat_teajarat_365_ferfi.$ferfi." | ".($adat_teajarat_365-$adat_teajarat_365_ferfi).$no."<br><strong>".$adat_teajarat_365."</strong>";
//// teajárat összevonása a gondozóval
$ossz_adat_gondozo_1_7_ferfi = ($adat_gondozo_1_7_ferfi+$adat_teajarat_7_ferfi);
$ossz_adat_gondozo_2_7_ferfi = ($adat_gondozo_2_7_ferfi+$adat_teajarat_2_7_ferfi);
///

?>
<p></p>
<table id="pattern-style-a" border="0" width="100%">
    <thead>    <tr>
        <th colspan="10" >
            <h1>Szolgáltatás statisztika (<?= $ev; ?>)</h1>
        </th>
    </tr>
<tr>
        <th>
            <p align="center">                                                <h2><?= $ev; ?></h2>
        </th>
        <td >
            <p align="center">Elm&uacute;lt 7 nap<br>
<font size="1"><?$lasthet = date("M.d.", $_SERVER['REQUEST_TIME'] - 518400);
print $lasthet." - ".date('M.d.');?></font></p>
        </td>
        <td >
            <p align="center">Elm&uacute;lt 30 nap<br>
<font size="1"><?$lastMonth = date("M.d.", $_SERVER['REQUEST_TIME'] - 2505600);
print $lastMonth." - ".date('M.d.');?></font></p>
        </th>
        <td >
            <p align="center">Elm&uacute;lt 120 nap<br>
<font size="1"><?$last2Month = date("M.d.", $_SERVER['REQUEST_TIME'] - 10281600);
print $last2Month." - ".date('M.d.');?></font></p>
        </th>
        <td >
            <p align="center">Elm&uacute;lt 365 nap<br>
<font size="1"><?$lastev = date("Y.m.d.", $_SERVER['REQUEST_TIME'] - 31449600);
print $lastev." - ".date('Y.m.d.');?></font></p>
        </th>
        <td >
            <p align="center">Idén</p>
        </th>
        <td>
            <p align="center">Elõzõ hónapban<br>
<font size="1">( <?  if ($hon === 'December') {
					print (date('Y') -1)." December";
					} else { print $hon;  } ?> )</font></p>
        </th>
        <td >
            <p align="center">Naponta</p>
        </th>
        <td >
            <p align="center">Havonta</p>
        </th>
        <td >
            <p align="center">Mindösszesen</p>
        </th>
    </tr></thead><tbody>
 <!--   <tr>
	<? /// sorkivágás 
		 ?>
        <th width="127">
            <p align="center">Teajárat</p>
        </th>
        <td width="103">
            <p align="center"><?= "<font size=1>".$adat_teajarat_7_ferfi." ".$ferfi." | ".($adat_teajarat_7-$adat_teajarat_7_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_7."</strong>";?></p>
        </td>
        <td width="114">
            <p align="center"><?= "<font size=1>".$adat_teajarat_30_ferfi." ".$ferfi." | ".($adat_teajarat_30-$adat_teajarat_30_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_30."</strong>";?></p>
        </td>
        <td width="114">
            <p align="center"><?= "<font size=1>".$adat_teajarat_120_ferfi." ".$ferfi." | ".($adat_teajarat_120-$adat_teajarat_120_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_120."</strong>";?></p>
        </td>
        <td width="114">
            <p align="center"><?= "<font size=1>".$adat_teajarat_365_ferfi." ".$ferfi." | ".($adat_teajarat_365-$adat_teajarat_365_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_365."</strong>";?></p>
        </td>
        <td width="114">
            <p align="center"><?= "<font size=1>".$adat_teajarat_iden_ferfi." ".$ferfi." | ".($adat_teajarat_iden-$adat_teajarat_iden_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_iden."</strong>";?></p>
        </td>
        <td width="114">
            <p align="center"><b><? if ($ho = 1) {
print $adat_teajarat_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
        </td>
        <td >
            <p align="center"><b><?=  round(($adat_teajarat_30/30),0);?></b></p>
        </td>
        <td >
            <p align="center"><b><?=  round(($adat_teajarat_30),0);?></b></p>
        </td>
        <td >
            <p align="center"><b><?= $osszesen_teajarat;?></b></p>
        </td>
    </tr>
    <tr>
        <th >            <p align="center">Teajárat 2</p>
</th>
        <td >            <p align="center"><?= "<font size=1>".$adat_teajarat_2_7_ferfi." ".$ferfi." | ".($adat_teajarat_2_7-$adat_teajarat_2_7_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_2_7."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_teajarat_2_30_ferfi." ".$ferfi." | ".($adat_teajarat_2_30-$adat_teajarat_2_30_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_2_30."</strong>";?></p>
</td>
        <td>            <p align="center"><?= "<font size=1>".$adat_teajarat_2_120_ferfi." ".$ferfi." | ".($adat_teajarat_2_120-$adat_teajarat_2_120_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_2_120."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_teajarat_2_365_ferfi." ".$ferfi." | ".($adat_teajarat_2_365-$adat_teajarat_2_365_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_2_365."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_teajarat_2_iden_ferfi." ".$ferfi." | ".($adat_teajarat_2_iden-$adat_teajarat_2_iden_ferfi)." ".$no."</font><br><strong>".$adat_teajarat_2_iden."</strong>";?></p>
</td>
        <td >            <p align="center"><b><? if ($ho = 1) {
print $adat_teajarat_2_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</td>
        <td>            <p align="center"><b><?=  round(($adat_teajarat_2_30/30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_teajarat_2_30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?= $osszesen_teajarat_2;?></b></p>
</td>
    </tr>-->
	<? /// sorkivágás eddig
		 ?>
    <tr>
        <th >
            <p align="center">Nappali melegedõ</p>
        </th>
        <td >
            <p align="center"><?= "<font size=1>".$adat_nappali_7_ferfi." ".$ferfi." | ".($adat_nappali_7-$adat_nappali_7_ferfi)." ".$no."</font><br><strong>".$adat_nappali_7."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_nappali_30_ferfi." ".$ferfi." | ".($adat_nappali_30-$adat_nappali_30_ferfi)." ".$no."</font><br><strong>".$adat_nappali_30."</strong>";?></p>
        </td>
        <td>
            <p align="center"><?= "<font size=1>".$adat_nappali_120_ferfi." ".$ferfi." | ".($adat_nappali_120-$adat_nappali_120_ferfi)." ".$no."</font><br><strong>".$adat_nappali_120."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_nappali_365_ferfi." ".$ferfi." | ".($adat_nappali_365-$adat_nappali_365_ferfi)." ".$no."</font><br><strong>".$adat_nappali_365."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_nappali_iden_ferfi." ".$ferfi." | ".($adat_nappali_iden-$adat_nappali_iden_ferfi)." ".$no."</font><br><strong>".$adat_nappali_iden."</strong>";?></p>
        </td>
        <td >
            <p align="center"><b><? if ($ho = 1) {
print $adat_nappali_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
        </td>
        <td >
            <p align="center"><b><?=  round(($adat_nappali_30/30),0);?></b></p>
        </td>
        <td >
            <p align="center"><b><?=  round(($adat_nappali_30),0);?></b></p>
        </td>
        <td >
            <p align="center"><b><?= $osszesen_nappali;?></b></p>
        </td>
    </tr>
    <tr>
        <th>
            <p align="center">Zsilipszoba</p>
        </th>
        <td >
            <p align="center"><?= "<font size=1>".$adat_zsilipszoba_7_ferfi." ".$ferfi." | ".($adat_zsilipszoba_7-$adat_zsilipszoba_7_ferfi)." ".$no."</font><br><strong>".$adat_zsilipszoba_7."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_zsilipszoba_30_ferfi." ".$ferfi." | ".($adat_zsilipszoba_30-$adat_zsilipszoba_30_ferfi)." ".$no."</font><br><strong>".$adat_zsilipszoba_30."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_zsilipszoba_120_ferfi." ".$ferfi." | ".($adat_zsilipszoba_120-$adat_zsilipszoba_120_ferfi)." ".$no."</font><br><strong>".$adat_zsilipszoba_120."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_zsilipszoba_365_ferfi." ".$ferfi." | ".($adat_zsilipszoba_365-$adat_zsilipszoba_365_ferfi)." ".$no."</font><br><strong>".$adat_zsilipszoba_365."</strong>";?></p>
        </td>
        <td >
            <p align="center"><?= "<font size=1>".$adat_zsilipszoba_iden_ferfi." ".$ferfi." | ".($adat_zsilipszoba_iden-$adat_zsilipszoba_iden_ferfi)." ".$no."</font><br><strong>".$adat_zsilipszoba_iden."</strong>";?></p>
        </td>
        <td >
            <p align="center"><b><? if ($ho = 1) {
print $adat_zsilipszoba_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
        </td>
        <td >
            <p align="center"><b><?=  round(($adat_zsilipszoba_30/30),0);?></b></p>
        </td>
        <td >
            <p align="center"><b><?=  round(($adat_zsilipszoba_30),0);?></b></p>
        </td>
        <td >
            <p align="center"><b><?= $osszesen_zsilipszoba;?></b></p>
        </td>
    </tr>
    <tr>
        <th >            <p align="center">Ügyfélfogadás</p>
</th>
        <td >            <p align="center"><?= "<font size=1>".$adat_ugyfelfogadas_7_ferfi." ".$ferfi." | ".($adat_ugyfelfogadas_7-$adat_ugyfelfogadas_7_ferfi)." ".$no."</font><br><strong>".$adat_ugyfelfogadas_7."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_ugyfelfogadas_30_ferfi." ".$ferfi." | ".($adat_ugyfelfogadas_30-$adat_ugyfelfogadas_30_ferfi)." ".$no."</font><br><strong>".$adat_ugyfelfogadas_30."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_ugyfelfogadas_120_ferfi." ".$ferfi." | ".($adat_ugyfelfogadas_120-$adat_ugyfelfogadas_120_ferfi)." ".$no."</font><br><strong>".$adat_ugyfelfogadas_120."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_ugyfelfogadas_365_ferfi." ".$ferfi." | ".($adat_ugyfelfogadas_365-$adat_ugyfelfogadas_365_ferfi)." ".$no."</font><br><strong>".$adat_ugyfelfogadas_365."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_ugyfelfogadas_iden_ferfi." ".$ferfi." | ".($adat_ugyfelfogadas_iden-$adat_ugyfelfogadas_iden_ferfi)." ".$no."</font><br><strong>".$adat_ugyfelfogadas_iden."</strong>";?></p>
</td>
        <td >            <p align="center"><b><? if ($ho = 1) {
print $adat_ugyfelfogadas_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_ugyfelfogadas_30/30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_ugyfelfogadas_30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?= $osszesen_ugyfelfogadas;?></b></p>
</td>
    </tr>
    <tr>
        <th >Utcai szolgálat 1</th>
        <td>            <p align="center"><?= "<font size=1>".$adat_gondozo_1_7_ferfi." ".$ferfi." | ".($adat_gondozo_1_7-$adat_gondozo_1_7_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_1_7."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_1_30_ferfi." ".$ferfi." | ".($adat_gondozo_1_30-$adat_gondozo_1_30_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_1_30."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_1_120_ferfi." ".$ferfi." | ".($adat_gondozo_1_120-$adat_gondozo_1_120_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_1_120."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_1_365_ferfi." ".$ferfi." | ".($adat_gondozo_1_365-$adat_gondozo_1_365_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_1_365."</strong>";?></p>
</td>
        <td>            <p align="center"><?= "<font size=1>".$adat_gondozo_1_iden_ferfi." ".$ferfi." | ".($adat_gondozo_1_iden-$adat_gondozo_1_iden_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_1_iden."</strong>";?></p>
</td>
        <td >            <p align="center"><b><? if ($ho = 1) {
print $adat_gondozo_1_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_gondozo_1_30/30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_gondozo_1_30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?= $osszesen_gondozo_1;?></b></p>
    </tr>
    <tr>
        <th >Utcai szolgálat 2</th>
        <td>            <p align="center"><?= "<font size=1>".$adat_gondozo_2_7_ferfi." ".$ferfi." | ".($adat_gondozo_2_7-$adat_gondozo_2_7_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_2_7."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_2_30_ferfi." ".$ferfi." | ".($adat_gondozo_2_30-$adat_gondozo_2_30_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_2_30."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_2_120_ferfi." ".$ferfi." | ".($adat_gondozo_2_120-$adat_gondozo_2_120_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_2_120."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_2_365_ferfi." ".$ferfi." | ".($adat_gondozo_2_365-$adat_gondozo_2_365_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_2_365."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_2_iden_ferfi." ".$ferfi." | ".($adat_gondozo_2_iden-$adat_gondozo_2_iden_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_2_iden."</strong>";?></p>
</td>
        <td >            <p align="center"><b><? if ($ho = 1) {
print $adat_gondozo_2_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_gondozo_2_30/30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_gondozo_2_30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?= $osszesen_gondozo_2;?></b></p>
</td>
</td>
    </tr>
    <tr>
        <th>
Utcai szolgálat 3</th>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_3_7_ferfi." ".$ferfi." | ".($adat_gondozo_3_7-$adat_gondozo_3_7_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_3_7."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_3_30_ferfi." ".$ferfi." | ".($adat_gondozo_3_30-$adat_gondozo_3_30_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_3_30."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_3_120_ferfi." ".$ferfi." | ".($adat_gondozo_3_120-$adat_gondozo_3_120_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_3_120."</strong>";?></p>
</td>
        <td >            <p align="center"><?= "<font size=1>".$adat_gondozo_3_365_ferfi." ".$ferfi." | ".($adat_gondozo_3_365-$adat_gondozo_3_365_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_3_365."</strong>";?></p>
</td>
        <td ">            <p align="center"><?= "<font size=1>".$adat_gondozo_3_iden_ferfi." ".$ferfi." | ".($adat_gondozo_3_iden-$adat_gondozo_3_iden_ferfi)." ".$no."</font><br><strong>".$adat_gondozo_3_iden."</strong>";?></p>
</td>
        <td >            <p align="center"><b><? if ($ho = 1) {
print $adat_gondozo_3_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_gondozo_3_30/30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?=  round(($adat_gondozo_3_30),0);?></b></p>
</td>
        <td >            <p align="center"><b><?= $osszesen_gondozo_3;?></b></p>
</td>
</td>
    </tr>
   <tr>
        <th >Munkaügyi tanácsadás</th>
        <td ><p align="center"><?= "<font size=1>".$adat_munkaugy_7_ferfi." ".$ferfi." | ".($adat_munkaugy_7-$adat_munkaugy_7_ferfi)." ".$no."</font><br><strong>".$adat_munkaugy_7."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$adat_munkaugy_30_ferfi." ".$ferfi." | ".($adat_munkaugy_30-$adat_munkaugy_30_ferfi)." ".$no."</font><br><strong>".$adat_munkaugy_30."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$adat_munkaugy_120_ferfi." ".$ferfi." | ".($adat_munkaugy_120-$adat_munkaugy_120_ferfi)." ".$no."</font><br><strong>".$adat_munkaugy_120."</strong>";?></p>
</th>
        <td><p align="center"><?= "<font size=1>".$adat_munkaugy_365_ferfi." ".$ferfi." | ".($adat_munkaugy_365-$adat_munkaugy_365_ferfi)." ".$no."</font><br><strong>".$adat_munkaugy_365."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$adat_munkaugy_iden_ferfi." ".$ferfi." | ".($adat_munkaugy_iden-$adat_munkaugy_iden_ferfi)." ".$no."</font><br><strong>".$adat_munkaugy_iden."</strong>";?></p>
</th>
        <td ><p align="center"><b><? if ($ho = 1) {
print $adat_munkaugy_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</th>
        <td ><p align="center"><b><?=  round(($adat_munkaugy_30/30),0);?></b></p>
</th>
        <td ><p align="center"><b><?=  round(($adat_munkaugy_30),0);?></b></p>
</th>
        <td ><p align="center"><b><?= $osszesen_munkaugy;?></b></p>
</th>
    </tr>
    <tr>
        <th >Esetkezelés</th>
        <td ><p align="center"><?= "<font size=1>".$eset_7_ferfi." ".$ferfi." | ".($eset_7-$eset_7_ferfi)." ".$no."</font><br><strong>".$eset_7."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$eset_30_ferfi." ".$ferfi." | ".($eset_30-$eset_30_ferfi)." ".$no."</font><br><strong>".$eset_30."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$eset_120_ferfi." ".$ferfi." | ".($eset_120-$eset_120_ferfi)." ".$no."</font><br><strong>".$eset_120."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$eset_365_ferfi." ".$ferfi." | ".($eset_365-$eset_365_ferfi)." ".$no."</font><br><strong>".$eset_365."</strong>";?></p>
</th>
        <td ><p align="center"><?= "<font size=1>".$eset_iden_ferfi." ".$ferfi." | ".($eset_iden-$eset_iden_ferfi)." ".$no."</font><br><strong>".$eset_iden."</strong>";?></p>
</th>
        <td ><p align="center"><b><? if ($ho = 1) {
print $eset_elozo_honap;
}else{
print "Még nincs elõzõ hónap<br>idén!!";
} ?></b></p>
</th>
        <td ><p align="center"><b><?=  round(($eset_30/30),0);?></b></p>
</th>
        <td ><p align="center"><b><?=  round(($eset_30),0);?></b></p>
</th>
        <td ><p align="center"><b><?= $osszesen_eset;?></b></p>
</th>
    </tr></tbody>
    <tr>
        <th colspan="10" >
            <p align="center"><b><?= $idoszak;?>  </b>között az adatbázisban szereplõ <b><?=  $ugyfelek_szama;?></b> ( <?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM hufnyi WHERE neme ='férfi'");
$query->execute();
$query->store_result();
$rowsf = $query->num_rows;
echo $rowsf;
?> férfi és <?=  ($ugyfelek_szama - $rowsf); ?> nõ ) regisztrált ügyfélbõl <b><?php
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek GROUP BY id");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
echo $rows;
$napok_szama = count_days($hufnyi_start,$ma);

?> fõ</b> vett igénybe legalább egy szolgáltatást <? echo '( '.$napok_szama.' nap alatt )';?>, összesen <b> <?=  $szolgaltatasok_osszesen;?> </b>alkalommal.<br>Ez egy fõre vetítve átlagosan <b> <?=  round(($szolgaltatasok_osszesen/$rows),0);?></b> alkalom a teljes idõszakra értve, ami átlagosan <b><?=  round(($szolgaltatasok_osszesen/$napok_szama),0);?></b> szolgáltatás naponta.</p>
        </th>
    </tr>
    <tr>
        <th colspan="10" >
        </th>
    </tr>
</table>
<? include("footer.php"); ?><? mysql_close(); ?><? ob_end_flush();?>