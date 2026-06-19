<?php
ob_start();
require('fpdf/fpdf.php');
class PDF_ADATLAP extends FPDF
{
/// CODE
function Code39($x, $y, $code, $ext = true, $cks = false, $w = 0.4, $h = 10, $wide = true) {

    //Display code
    $this->SetFont('Arial', '', 10);
    $this->Text($x, $y+$h+4, $code);

    if($ext) {
        //Extended encoding
        $code = $this->encode_code39_ext($code);
    }
    else {
        //Convert to upper case
        $code = strtoupper($code);
        //Check validity
        if(!preg_match('|^[0-9A-Z. $/+%-]*$|', $code))
            $this->Error('Invalid barcode value: '.$code);
    }

    //Compute checksum
    if ($cks)
        $code .= $this->checksum_code39($code);

    //Add start and stop characters
    $code = '*'.$code.'*';

    //Conversion tables
    $narrow_encoding = array (
        '0' => '101001101101', '1' => '110100101011', '2' => '101100101011',
        '3' => '110110010101', '4' => '101001101011', '5' => '110100110101',
        '6' => '101100110101', '7' => '101001011011', '8' => '110100101101',
        '9' => '101100101101', 'A' => '110101001011', 'B' => '101101001011',
        'C' => '110110100101', 'D' => '101011001011', 'E' => '110101100101',
        'F' => '101101100101', 'G' => '101010011011', 'H' => '110101001101',
        'I' => '101101001101', 'J' => '101011001101', 'K' => '110101010011',
        'L' => '101101010011', 'M' => '110110101001', 'N' => '101011010011',
        'O' => '110101101001', 'P' => '101101101001', 'Q' => '101010110011',
        'R' => '110101011001', 'S' => '101101011001', 'T' => '101011011001',
        'U' => '110010101011', 'V' => '100110101011', 'W' => '110011010101',
        'X' => '100101101011', 'Y' => '110010110101', 'Z' => '100110110101',
        '-' => '100101011011', '.' => '110010101101', ' ' => '100110101101',
        '*' => '100101101101', '$' => '100100100101', '/' => '100100101001',
        '+' => '100101001001', '%' => '101001001001' );

    $wide_encoding = array (
        '0' => '101000111011101', '1' => '111010001010111', '2' => '101110001010111',
        '3' => '111011100010101', '4' => '101000111010111', '5' => '111010001110101',
        '6' => '101110001110101', '7' => '101000101110111', '8' => '111010001011101',
        '9' => '101110001011101', 'A' => '111010100010111', 'B' => '101110100010111',
        'C' => '111011101000101', 'D' => '101011100010111', 'E' => '111010111000101',
        'F' => '101110111000101', 'G' => '101010001110111', 'H' => '111010100011101',
        'I' => '101110100011101', 'J' => '101011100011101', 'K' => '111010101000111',
        'L' => '101110101000111', 'M' => '111011101010001', 'N' => '101011101000111',
        'O' => '111010111010001', 'P' => '101110111010001', 'Q' => '101010111000111',
        'R' => '111010101110001', 'S' => '101110101110001', 'T' => '101011101110001',
        'U' => '111000101010111', 'V' => '100011101010111', 'W' => '111000111010101',
        'X' => '100010111010111', 'Y' => '111000101110101', 'Z' => '100011101110101',
        '-' => '100010101110111', '.' => '111000101011101', ' ' => '100011101011101',
        '*' => '100010111011101', '$' => '100010001000101', '/' => '100010001010001',
        '+' => '100010100010001', '%' => '101000100010001');

    $encoding = $wide ? $wide_encoding : $narrow_encoding;

    //Inter-character spacing
    $gap = ($w > 0.29) ? '00' : '0';

    //Convert to bars
    $encode = '';
    for ($i = 0; $i< strlen($code); $i++)
        $encode .= $encoding[$code[$i]].$gap;

    //Draw bars
    $this->draw_code39($encode, $x, $y, $w, $h);
}

function checksum_code39($code) {

    //Compute the modulo 43 checksum

    $chars = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
                            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K',
                            'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V',
                            'W', 'X', 'Y', 'Z', '-', '.', ' ', '$', '/', '+', '%');
    $sum = 0;
    for ($i=0 ; $i<strlen($code); $i++) {
        $a = array_keys($chars, $code[$i]);
        $sum += $a[0];
    }
    $r = $sum % 43;
    return $chars[$r];
}

function encode_code39_ext($code) {

    //Encode characters in extended mode

    $encode = array(
        chr(0) => '%U', chr(1) => '$A', chr(2) => '$B', chr(3) => '$C',
        chr(4) => '$D', chr(5) => '$E', chr(6) => '$F', chr(7) => '$G',
        chr(8) => '$H', chr(9) => '$I', chr(10) => '$J', chr(11) => 'LK',
        chr(12) => '$L', chr(13) => '$M', chr(14) => '$N', chr(15) => '$O',
        chr(16) => '$P', chr(17) => '$Q', chr(18) => '$R', chr(19) => '$S',
        chr(20) => '$T', chr(21) => '$U', chr(22) => '$V', chr(23) => '$W',
        chr(24) => '$X', chr(25) => '$Y', chr(26) => '$Z', chr(27) => '%A',
        chr(28) => '%B', chr(29) => '%C', chr(30) => '%D', chr(31) => '%E',
        chr(32) => ' ', chr(33) => '/A', chr(34) => '/B', chr(35) => '/C',
        chr(36) => '/D', chr(37) => '/E', chr(38) => '/F', chr(39) => '/G',
        chr(40) => '/H', chr(41) => '/I', chr(42) => '/J', chr(43) => '/K',
        chr(44) => '/L', chr(45) => '-', chr(46) => '.', chr(47) => '/O',
        chr(48) => '0', chr(49) => '1', chr(50) => '2', chr(51) => '3',
        chr(52) => '4', chr(53) => '5', chr(54) => '6', chr(55) => '7',
        chr(56) => '8', chr(57) => '9', chr(58) => '/Z', chr(59) => '%F',
        chr(60) => '%G', chr(61) => '%H', chr(62) => '%I', chr(63) => '%J',
        chr(64) => '%V', chr(65) => 'A', chr(66) => 'B', chr(67) => 'C',
        chr(68) => 'D', chr(69) => 'E', chr(70) => 'F', chr(71) => 'G',
        chr(72) => 'H', chr(73) => 'I', chr(74) => 'J', chr(75) => 'K',
        chr(76) => 'L', chr(77) => 'M', chr(78) => 'N', chr(79) => 'O',
        chr(80) => 'P', chr(81) => 'Q', chr(82) => 'R', chr(83) => 'S',
        chr(84) => 'T', chr(85) => 'U', chr(86) => 'V', chr(87) => 'W',
        chr(88) => 'X', chr(89) => 'Y', chr(90) => 'Z', chr(91) => '%K',
        chr(92) => '%L', chr(93) => '%M', chr(94) => '%N', chr(95) => '%O',
        chr(96) => '%W', chr(97) => '+A', chr(98) => '+B', chr(99) => '+C',
        chr(100) => '+D', chr(101) => '+E', chr(102) => '+F', chr(103) => '+G',
        chr(104) => '+H', chr(105) => '+I', chr(106) => '+J', chr(107) => '+K',
        chr(108) => '+L', chr(109) => '+M', chr(110) => '+N', chr(111) => '+O',
        chr(112) => '+P', chr(113) => '+Q', chr(114) => '+R', chr(115) => '+S',
        chr(116) => '+T', chr(117) => '+U', chr(118) => '+V', chr(119) => '+W',
        chr(120) => '+X', chr(121) => '+Y', chr(122) => '+Z', chr(123) => '%P',
        chr(124) => '%Q', chr(125) => '%R', chr(126) => '%S', chr(127) => '%T');

    $code_ext = '';
    for ($i = 0 ; $i<strlen($code); $i++) {
        if (ord($code[$i]) > 127)
            $this->Error('HIBA: '.$code[$i]);
        $code_ext .= $encode[$code[$i]];
    }
    return $code_ext;
}

function draw_code39($code, $x, $y, $w, $h) {

    //Draw bars

    for($i=0; $i<strlen($code); $i++) {
        if($code[$i] == '1')
            $this->Rect($x+$i*$w, $y, $w, $h, 'F');
    }
}
/// CODE VÉGE
		function Header()
		{
    // Select Arial bold 15
	$this->SetFillColor(0, 0, 0);
	$this->Image('kepek/logo.jpg',25,10,0,0);
	$this->Ln(20);
    $this->SetFont('Arial','B',13);
    // Framed title
    $this->MultiCell(0,6,"HAJLÉKTALAN ADATLAP v1.1 (USZ/".$_GET[id].")\nHÜFNYI™ RENDSZER",0,'L');
	 $this->Ln(5);
	// $this->SetFont('Arial','I',12);
	// $this->MultiCell(0,6,"Hitelesítés: ..................................................................",0,'L');
	 $this->SetFont('Arial','I',10);
	 $this->Cell(0,6,"Törzsadatlap generálásának idõpontja: ".date('Y.m.d.')."",1,0,'L');
	  $this->Cell(0,6,"Ügyfél törzsszám: USZ/".$_GET[id]."",0,0,'R');
	  $this->Code39(133,30,'USZ/'.$_GET[id].'');
    // Line break
    $this->Ln(10);
		}
				
		function Footer()
		{
    // Position at 1.5 cm from bottom
    $this->SetY(-40);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
	$this->Cell(0,10,'Utcai Szociális Segítõk Egyesülete - Alacsonyküszöbû Ellátások Integrált Intézménye | HÜFNYI Hajléktalan Ügyfélnyilvántartó Rendszer - www.hufnyi.hu','T',0,'C');
	$this->Ln(5);
	$this->SetFont('Arial','I',8);
	$this->Cell(0,10,'0000 Example City, Example street 1. | www.example.org | www.example.org | example@example.com | (00) 000-000',0,0,'C');
	$this->Ln(5);
	$this->SetFont('Arial','B',9);
	$this->Cell(0,10,$this->PageNo().'. oldal',0,0,'C');
		}
}

$connection = mysql_connect("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD");
$db = "hufnyi_db";   mysql_query("SET NAMES 'latin2'");
mysql_select_db($db, $connection)

        or die( "Could not open $db database");
///
//$sql = 'SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE hufnyi.id = '.$_GET[id].'';

$sql = 'SELECT * FROM hufnyi WHERE id = '.$_GET[id].'';
$result = mysql_query($sql, $connection);
$adatlap = mysql_fetch_array($result) or die( "Could not open 1");
///
if ($adatlap['orvosa'] == 4) { $orvosnev = "Example Doctor 4 | Tel: (00) 000 000"; $tarthely = "Oroszlány - "; }
elseif ($adatlap['orvosa'] == 3) { $orvosnev = "Example Doctor 3 | Tel: (00) 000 000"; $tarthely = "Tata - "; }
elseif ($adatlap['orvosa'] == 2) { $orvosnev = "Example Doctor 2 | Tel: (00) 000 000"; $tarthely = "Komárom - "; }
elseif ($adatlap['orvosa'] == 1) { $orvosnev = "Example Doctor 1 | Tel: (00) 000 000"; $tarthely = "Tatabánya - "; }
else { $orvosnev = "Nincs orvosa"; }
///
if ($adatlap['elhunyt'] == 'igen') {  $tartozkodasi_helye = "Elhunyt"; 
		} else {
		if (empty($adatlap['tartozkodasi_helye']) OR ($adatlap['tartozkodasi_helye']==='0')) {
} else {
			if ($adatlap['tartozkodasi_helye'] === '1') { $tartozkodasi_helye = "Átmeneti szálló"; }
			elseif ($adatlap['tartozkodasi_helye'] === '2')  { $tartozkodasi_helye = "Éjjeli menedékhely"; }
			elseif ($adatlap['tartozkodasi_helye'] === '3')  { $tartozkodasi_helye = "Kiskert"; }
			elseif ($adatlap['tartozkodasi_helye'] === '4')  { $tartozkodasi_helye = "Utca"; }
			elseif ($adatlap['tartozkodasi_helye'] === '5')  { $tartozkodasi_helye = "Lakás"; }
			elseif ($adatlap['tartozkodasi_helye'] === '99')  { $tartozkodasi_helye = "Börtön";	 }
			else { print ""; }
			
			 } }
			 
if ($adatlap['neme']==='nõ') { $szul_nev = trim($adatlap[szul_vezeteknev]).' '.trim($adatlap[szul_keresztnev]); 
} else { $szul_nev = trim($adatlap[vezeteknev])." ".trim($adatlap[keresztnev]);
}
///
$sqlx = 'SELECT * FROM wsh_co_city WHERE cit_id = '.$adatlap[szul_hely].'';
$resultx = mysql_query($sqlx, $connection);
if (mysql_num_rows($resultx) )
{
$adatlapx = mysql_fetch_array($resultx) or die( "Nincs megadva születési hely! Pótold, ha lehet.");
} else { $adatlapx['cit_name'] = "N/A"; }
///

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '3'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$nappali = $rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '4'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$idoszakos = $rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND tea = 'igen'");
$query->execute();
$query->store_result();
$tea = $query->num_rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '2'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$ugyfel = $rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '5'");
$query->execute();
$query->store_result();
$rows1 = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '6'");
$query->execute();
$query->store_result();
$rows2 = $query->num_rows;
///
$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '7'");
$query->execute();
$query->store_result();
$rows3 = $query->num_rows;

$utca = $rows1 + $rows2 + $rows3;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '10'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$krizis = $rows;

$mysqli = new mysqli("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD", "hufnyi_db");
$query = $mysqli->prepare("SELECT * FROM reszletek WHERE id = ".$adatlap[id]." AND kesz = '1' AND adatbazis = '9'");
$query->execute();
$query->store_result();
$rows = $query->num_rows;
$munka = $rows;

///
$num_rowsossz = ($tea + $ugyfel + $utca + $krizis + $munka + $nappali + $idoszakos );
///
$sqleset = 'SELECT * FROM hufnyi INNER JOIN esetkezeles ON hufnyi.id = esetkezeles.id WHERE hufnyi.id = '.$_GET[id].'';
$resulteset = mysql_query($sqleset, $connection);
///
/// nyugdíjszám

if (empty($adatlap['lakcimkartyaszam'])) { 

$nyugdij="N/A";

} else {

$nyugdij = $adatlap['lakcimkartyaszam'];
}

$kepx = mysql_fetch_array(mysql_query("SELECT * FROM upload_pic WHERE hid = $_GET[id]"));
$kepxx = mysql_query("SELECT * FROM upload_pic WHERE hid = $_GET[id]");
	if (mysql_num_rows($kepxx)) {
$kep = $kepx['file_300'];
								} else { 
			if ($adatlap['neme']=='nõ') { $kep = "kepek/no.png"; } 
			else { $kep = "kepek/ferfi.png";	} 
								}
if ($adatlap['elhunyt_mikor'] > 0) { $ev = $adatlap['elhunyt_mikor']; } else { $ev = date('Y'); }

$tavaly = ($ev-1);
$tavalyelott = ($tavaly-1);
$tavalyelottelott = ($tavalyelott-1);

$diagram_iden = "http://hufnyi.hu/lekerdezes-eloelet.php?id=".$_GET[id]."&ev=".$ev;
$diagram_tavaly = "http://hufnyi.hu/lekerdezes-eloelet.php?id=".$_GET[id]."&ev=".$tavaly;
$diagram_tavalyelott = "http://hufnyi.hu/lekerdezes-eloelet.php?id=".$_GET[id]."&ev=".$tavalyelott;
$diagram_tavalyelottelott = "http://hufnyi.hu/lekerdezes-eloelet.php?id=".$_GET[id]."&ev=".$tavalyelottelott;


$w = array(35,60);
$pdf=new PDF_ADATLAP();
$pdf->AddPage();

// diagram rajzolása

	$pdf->Image($diagram_iden, 45,55,77,40,'PNG');
	$pdf->Image($diagram_tavaly, 122,55,77,40,'PNG');

// mûködik	$pdf->Image('http://chart.googleapis.com/chart?cht=p3&chd=t:80,20&chs=250x100&chl=Hello|World',60,30,90,0,'PNG');

$pdf->Cell( 40, 40, $pdf->Image($kep, $pdf->GetX(), $pdf->GetY(), 33.78), 0, 0, 'L', false );
$pdf->Ln(40);

$pdf->SetFillColor(224,235,255);
$pdf->SetFont('Arial','BI',12);
//$pdf->WriteHTML('hgjgj '$date(Y)'');
$pdf->Cell(0,10,'SZEMÉLYES ADATOK','B',0,'C');
	$pdf->Ln(10);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Ügyfél neve:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,trim($adatlap[vezeteknev])." ".trim($adatlap[keresztnev]),'RT',0,'C');
		$pdf->SetFont('Arial','B',10);
		$pdf->Cell($w[0],6,"Születési hely, idõ:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlapx[cit_name].', '.$adatlap[szul_ido],'R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Ügyfél anyja neve:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,trim($adatlap[anyja_vezeteknev]).' '.trim($adatlap[anyja_keresztnev]),'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Ügyfél születési neve:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$szul_nev,'R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Ügyfél TAJ száma:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[tajszam],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Ügyfél regisztráció dátuma:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[regisztracio_ideje],'R','B','C');
		$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Orvos neve:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$orvosnev,'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Tartózkodási helye:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$tarthely.$tartozkodasi_helye,'R','B','C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Esetfelelõs neve:",'L',0,'L','true');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[esetkezelo],'R',0,'C','true');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Hajléktalanság kezdete:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[miota_hajlektalan],'R',0,'C');
	$pdf->Ln();
	$pdf->Cell(array_sum($w),6,'','T');
	$pdf->Cell(array_sum($w),6,'','T','R');
	$pdf->Ln(5);
	///intézményi adatok
$pdf->SetFont('Arial','BI',12);
$pdf->Cell(0,6,'IGÉNYBEVETT SZOLGÁLTATÁSOK',0,'B','C');
	$pdf->Ln(5);
	$pdf->Cell(array_sum($w),6,'','B');
	$pdf->Cell(array_sum($w),6,'','B','R');
	$pdf->Ln();
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Teajárat:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$tea.' alkalom','R',0,'C');
		$pdf->SetFont('Arial','B',10);
		$pdf->Cell($w[0],6,"Ügyfélfogadás:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$ugyfel.' alkalom','R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Idõszakos férõhely:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$idoszakos.' alkalom','R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Utcai gondozás:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$utca.' alkalom','R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Nappali melegedõ:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$nappali.' alkalom','R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Munkaügyi tanácsadás:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$munka.' alkalom','R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Krízisügyelet:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$krizis.' alkalom','R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Összes szolgáltatás:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$num_rowsossz.' alkalom','R','B','C');
	$pdf->Ln();
	$pdf->Cell(array_sum($w),6,'','T');
	$pdf->Cell(array_sum($w),6,'','T','R');
	$pdf->Ln(5);
	////// EGÉSZSÉGI ADATOK
	$pdf->SetFont('Arial','BI',12);
$pdf->Cell(0,6,'DIAGNOSZTIZÁLT BETEGSÉGEK',0,'B','C');
	$pdf->Ln(5);
	$pdf->Cell(array_sum($w),6,'','B');
	$pdf->Cell(array_sum($w),6,'','B','R');
	$pdf->Ln();
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Keringési probléma:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[keringesi],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
		$pdf->Cell($w[0],6,"Daganatos betegség:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[daganatos],'R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Cukorbetegség:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[cukorbetegseg],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Érzékelési gondok:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[erzekelesi],'R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Reumatikus panasz:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[reumatikus],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Vérnyomás probléma:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[vernyomas],'R','B','C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Immunrendszeri megbetegedés:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[immunrendszeri],'R','B','C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Funkcionális zavar:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[funkcionalis],'R','B','C');
	$pdf->Ln(5);
	$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Motoros rendellenesség:",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[motoros],'R','B','C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Pszichiátriai kezelés:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[pszichiatriai],'R','B','C');
		
	$pdf->Ln();
	$pdf->Cell(array_sum($w),6,'','T');
	$pdf->Cell(array_sum($w),6,'','T','R');
	$pdf->Ln(5);
	/// JÖVEDELMI ADATOK
	$pdf->SetFont('Arial','BI',12);
$pdf->Cell(0,6,'JÖVEDELMI ADATOK',0,'B','C');
	$pdf->Ln(5);
	$pdf->Cell(array_sum($w),6,'','B');
	$pdf->Cell(array_sum($w),6,'','B','R');
	$pdf->Ln();
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Van jövedelme?",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[van_jovedelme],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
		$pdf->Cell($w[0],6,"Guberálásból?",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[guberalasbol],'R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Alkalmi munkából?",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[alkalmi],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Fekete munkából?",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[fekete],'R',0,'C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Illegális tevékenységbõl?",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[illegalis],'R',0,'C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Bejelentett munkából?",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[bejelentett],'R','B','C');
	$pdf->Ln(5);
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Valamilyen támogatásból?",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[valamilyen],'R','B','C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Nyugdíjból?",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[nyugdijbol],'R','B','C');
	$pdf->Ln(5);
	$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Rokkant nyugdíjból?",'L',0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[rokkant],'R','B','C');
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Egyéb forrásból?",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlap[egyeb_beteg],'R','B','C');
		
	$pdf->Ln();
	$pdf->Cell(array_sum($w),6,'','T');
	$pdf->Cell(array_sum($w),6,'','T','R');
	$pdf->Ln(5);
	///// 
$pdf->AddPage();	
$pdf->SetAutoPageBreak('true',40);
$pdf->SetFont('Arial','BI',12);
$pdf->Cell(0,6,'GONDOZÁSI NAPLÓ',0,'B','C');
		//adat
		while ($adatlapeset = mysql_fetch_array($resulteset))
		{
	$pdf->Ln();
	$pdf->Cell(0,6,'','B');
	$pdf->Ln();
		$pdf->SetFont('Arial','B',10);
	 	$pdf->Cell($w[0],6,"Gondozás dátuma:",0,0,'L');
		$pdf->SetFont('Arial','',10);
	  	$pdf->Cell($w[1],6,$adatlapeset[frissites_datum],0,0,'C');
	//$pdf->Ln();
	$pdf->Ln();
		$pdf->SetFont('Arial','',10);
	 	$pdf->MultiCell(0,6,$adatlapeset[eddigi_gondozas_mi_tortent]." ".$adatlapeset[eddigi_gondozas_eredmenye]." ".$adatlapeset[jelenlegi_gondozas_terv],'TLR','J','true');
		$pdf->SetFont('Arial','I',10);
		$pdf->MultiCell(0,6,"Esetkezelõ: ".$adatlapeset[esetkezelo],'LR','R');
		
		//$pdf->Ln();
		$pdf->Cell(0,6,'','T');
		}

	$pdf->AddPage();
	$pdf->Image($diagram_iden, 10,55,170,80,'PNG');
	$pdf->Image($diagram_tavaly, 10,150,170,80,'PNG');
	$pdf->AddPage();
	$pdf->Image($diagram_tavalyelott, 10,55,170,80,'PNG');
	$pdf->Image($diagram_tavalyelottelott, 10,150,170,80,'PNG');

$pdf->Output();
ob_end_flush();
?>