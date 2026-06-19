<?php
require('fpdf/fpdf.php');
//connect to database

class PDF_ADATLAP extends FPDF
{
/// HTML
  var $B=0;
    var $I=0;
    var $U=0;
    var $HREF='';
    var $ALIGN='';

    function WriteHTML($html)
    {
        //HTML parser
        $html=str_replace("\n",' ',$html);
        $a=preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
        foreach($a as $i=>$e)
        {
            if($i%2==0)
            {
                //Text
                if($this->HREF)
                    $this->PutLink($this->HREF,$e);
                elseif($this->ALIGN=='center')
                    $this->Cell(0,5,$e,0,1,'C');
                else
                    $this->Write(5,$e);
            }
            else
            {
                //Tag
                if($e[0]=='/')
                    $this->CloseTag(strtoupper(substr($e,1)));
                else
                {
                    //Extract properties
                    $a2=explode(' ',$e);
                    $tag=strtoupper(array_shift($a2));
                    $prop=array();
                    foreach($a2 as $v)
                    {
                        if(preg_match('/([^=]*)=["\']?([^"\']*)/',$v,$a3))
                            $prop[strtoupper($a3[1])]=$a3[2];
                    }
                    $this->OpenTag($tag,$prop);
                }
            }
        }
    }

    function OpenTag($tag,$prop)
    {
        //Opening tag
        if($tag=='B' || $tag=='I' || $tag=='U')
            $this->SetStyle($tag,true);
        if($tag=='A')
            $this->HREF=$prop['HREF'];
        if($tag=='BR')
            $this->Ln(5);
        if($tag=='P')
            $this->ALIGN=$prop['ALIGN'];
        if($tag=='HR')
        {
            if( !empty($prop['WIDTH']) )
                $Width = $prop['WIDTH'];
            else
                $Width = $this->w - $this->lMargin-$this->rMargin;
            $this->Ln(2);
            $x = $this->GetX();
            $y = $this->GetY();
            $this->SetLineWidth(0.4);
            $this->Line($x,$y,$x+$Width,$y);
            $this->SetLineWidth(0.2);
            $this->Ln(2);
        }
    }

    function CloseTag($tag)
    {
        //Closing tag
        if($tag=='B' || $tag=='I' || $tag=='U')
            $this->SetStyle($tag,false);
        if($tag=='A')
            $this->HREF='';
        if($tag=='P')
            $this->ALIGN='';
    }

    function SetStyle($tag,$enable)
    {
        //Modify style and select corresponding font
        $this->$tag+=($enable ? 1 : -1);
        $style='';
        foreach(array('B','I','U') as $s)
            if($this->$s>0)
                $style.=$s;
        $this->SetFont('',$style);
    }

    function PutLink($URL,$txt)
    {
        //Put a hyperlink
        $this->SetTextColor(0,0,255);
        $this->SetStyle('U',true);
        $this->Write(5,$txt,$URL);
        $this->SetStyle('U',false);
        $this->SetTextColor(0);
    }
/// CODE
function Code39($x, $y, $code, $ext = true, $cks = false, $w = 0.15, $h = 4, $wide = true) {

    //Display code
    //$this->SetFont('Arial', '',6);
  //  $this->Text($x, $y+$h+4, $code);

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
//	$this->Image('kepek/logo.jpg',5,5,70,0);
//	$this->Ln(0);
 //   $this->SetFont('Arial','BU',13);
    // Framed title
//    $this->MultiCell(0,6,"HAJLÉKTALAN IGAZOLVÁNY",0,'C');
//	 $this->Ln(5);
	// $this->SetFont('Arial','I',12);
	// $this->MultiCell(0,6,"Hitelesítés: ..................................................................",0,'L');
//	 $this->SetFont('Arial','I',7);
//	 $this->Cell(0,6,"Hatályos: ".date('Y.m.d.')."",1,0,'L');
//	  $this->Cell(0,5,"",0,0,'R');	  
//	  $this->Code39(11,11,"HI".date(y).$_GET[id].'');
    // Line break
  //  $this->Ln(10);
		}
				
		function Footer()
		{

    // Position at 1.5 cm from bottom
    $this->SetY(-20);
    // Arial italic 8
//	$this->Ln(1);
   $this->SetFont('Arial','B',12);
    // Page number
//	$this->MultiCell(0,5,"HAJLÉKTALAN IGAZOLVÁNY",'T','C');
	$this->Cell(0,7,'HAJLÉKTALAN IGAZOLVÁNY',1,1,'C');
	$this->Ln(2);
	
//	$this->SetFont('Arial','B',10);
//	$this->Cell(0,3,'(34) 511-028',0,1,'C');
//	$this->Ln(2);
	$this->SetFont('Arial','B',5);
	$this->Cell(0,3,'UTCAI SZOCIÁLIS SEGÍTÕK EGYESÜLETE | ALACSONYKÜSZÖBÛ ELLÁTÁSOK INTEGRÁLT INTÉZMÉNYE',0,1,'C');
//	$this->Ln(1); (34) 511-028
	$this->Cell(0,3,'0000 EXAMPLE CITY, EXAMPLE ST. 1. | www.example.org | www.example.org | example@example.com',0,1,'C');
//	$this->MultiCell(0,5,"0000 Example City, Example street 1. | www.example.org | www.example.org | example@example.com | (00) 000-000",0,'C');
	//$this->MultiCell(0,6,"Készült az Utcai Szociális Segítõk Egyesülete\nAlacsonyküszöbû Ellátások Integrált Intézménye Hajléktalan Ügyfélnyilvántartó Rendszerével",'T','C');
	//$this->Ln(5);
//	$this->SetFont('Arial','I',9);
	//$this->Cell(0,6,'0000 Example City, Example street 1. | www.example.org | www.example.org | example@example.com | (00) 000-000',0,0,'C');
//	$this->Ln(5);
//	$this->SetFont('Arial','B',9);
//	$this->Cell(0,10,$this->PageNo().'. oldal',0,0,'C');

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

$sqlx = 'SELECT * FROM wsh_co_city WHERE cit_id = '.$adatlap[szul_hely].'';
$resultx = mysql_query($sqlx, $connection);
if (mysql_num_rows($resultx) )
{
$adatlapx = mysql_fetch_array($resultx) or die( "Nincs megadva születési hely! Pótold, ha lehet.");
} else { $adatlapx['cit_name'] = "N/A"; }
///
/*
$sqltea = 'SELECT * FROM teajarat WHERE id = '.$_GET[id].'';
$resulttea = mysql_query($sqltea, $connection);
$num_rowstea = mysql_num_rows($resulttea);
///
$sqlugy = 'SELECT * FROM ugyfelfogadas WHERE id = '.$_GET[id].'';
$resultugy = mysql_query($sqlugy, $connection);
$num_rowsugy = mysql_num_rows($resultugy);
///
$sqlido = 'SELECT * FROM idoszakos WHERE id = '.$_GET[id].'';
$resultido = mysql_query($sqlido, $connection);
$num_rowsido = mysql_num_rows($resultido);
///
$sqlnap = 'SELECT * FROM nappali_melegedo WHERE id = '.$_GET[id].'';
$resultnap = mysql_query($sqlnap, $connection);
$num_rowsnap = mysql_num_rows($resultnap);
///
$sqlutc = 'SELECT * FROM gondozo_1 WHERE id = '.$_GET[id].'';
$sqlutc = 'SELECT * FROM gondozo_2 WHERE id = '.$_GET[id].'';
$sqlutc = 'SELECT * FROM gondozo_3 WHERE id = '.$_GET[id].'';
$resultutc = mysql_query($sqlutc, $connection);
$num_rowsutc = mysql_num_rows($resultutc);
///
$num_rowsossz = ($num_rowsutc + $num_rowsnap + $num_rowsido + $num_rowsugy + $num_rowstea);
///
*/
$todayDate = date("Y-m-d");// current date

$date = strtotime(date("Y-m-d", strtotime($todayDate)) . " +1 year");

$sqleset = 'SELECT * FROM hufnyi INNER JOIN esetkezeles ON hufnyi.id = esetkezeles.id WHERE hufnyi.id = '.$_GET[id].'';
$resulteset = mysql_query($sqleset, $connection);
//

///
///
///
///
//$w = array(35,60);

if (!empty($adatlap['szul_vezeteknev'])) { $s = mb_strtoupper($adatlap['szul_vezeteknev']); }
if (!empty($adatlap['szul_keresztnev'])) { $sz = mb_strtoupper($adatlap['szul_keresztnev']); }

if ($adatlap['neme']!='férfi') { $szulnev = "Születési név: ".$s." ".$sz; }
elseif (empty($adatlap['szul_vezeteknev'])) { $szulnev = "Születési név: U.A."; }
else { $szulnev = "Születési név: U.A."; }

$igszam = "HI".date('y').$adatlap['id'];

$kepx = mysql_fetch_array(mysql_query("SELECT * FROM upload_pic WHERE hid = $_GET[id]"));
$kepxx = mysql_query("SELECT * FROM upload_pic WHERE hid = $_GET[id]");
	if (mysql_num_rows($kepxx)) {
$kep = $kepx['file_300'];
								} else { 
			if ($adatlap['neme']=='nõ') { $kep = "kepek/no.png"; } 
			else { $kep = "kepek/ferfi.png";	} 
								}
$nev = mb_strtoupper($adatlap[vezeteknev])." ".mb_strtoupper($adatlap[keresztnev]);
$szul_hely = mb_strtoupper($adatlapx[cit_name]).", ".$adatlap[szul_ido];
$anyjaneve =  mb_strtoupper($adatlap[anyja_vezeteknev])." ".mb_strtoupper($adatlap[anyja_keresztnev]);
$ervenyes = date('Y.m.d')." - ".date('Y.m.d', $date);

$pdf=new PDF_ADATLAP('L','mm',array(100,70));
//$pdf=new PDF_ADATLAP('P','mm',array(103,140));
$pdf->SetMargins(6,5);
$pdf->SetFillColor(0, 0, 0);
$pdf->AddPage();
//$pdf->SetFont('Arial','BI',12);
//$pdf->WriteHTML('hgjgj '$date(Y)'');
//$pdf->Cell(0,10,'KÉRELEM KÖLTSÉGMENTESSÉGHEZ','B',0,'C');
//$pdf->Cell( 0, 5, $pdf->Image('kepek/logo.jpg',3,3,50,0), 0, 0, 'C', false );


///// ***** GUILLOCHE
//$pdf->Image('kepek/guilloche.jpg'.$image, 0, 0, 100, 70);
$pdf->Image('kepek/logo.jpg',6,5.5,50,0);
$pdf->SetFont('Arial','',8);
$pdf->Cell(0,6,$igszam,1,1,'R');
$pdf->Code39(60,6,date(y).$_GET[id].'');
	$pdf->Ln(2);
//		$pdf->Cell( 0, 5, $pdf->Image($kep, 3,3,13.13), 0, 0, 'L', false );
//		$pdf->Image($kep,3,8,-350);
//		$pdf->Cell( 0,5, $pdf->Image($kep, $pdf->GetX(), $pdf->GetY(), 13.13), 0, 0, 'L', false );
//		$pdf->Ln(5);
//		$pdf->SetFont('Arial','',6);
//		$pdf->Cell(20,10,$pdf->Image($kep,3,8,-350),1,1,'C');
//		$pdf->Ln(0);
		$pdf->SetFont('Arial','BI',7);
		$pdf->Cell(63,3,"$nev",0,0,'R');
		$pdf->Ln(3);
		$pdf->SetFont('Arial','',6);
		$pdf->Cell(63,3,$szulnev,0,0,'R');
		$pdf->Ln(3);
		$pdf->SetFont('Arial','',4);
		$pdf->Cell(63,3,"Születési hely, idõ: $szul_hely",0,0,'R');
		$pdf->Ln(3);
		$pdf->SetFont('Arial','',6);
		$pdf->Cell(63,3,"Anyja neve: $anyjaneve",0,0,'R');
		$pdf->Ln(3);
		$pdf->SetFont('Arial','B',7);
		$pdf->Cell(63,3,"TAJ száma: $adatlap[tajszam]",0,0,'R');
		$pdf->Ln(3);
		$pdf->SetFont('Arial','I',6);
		$pdf->Cell(63,3,"Felhasználható: $ervenyes",0,0,'R');
		$pdf->Ln(5);
		$pdf->SetFont('Arial','BU',6);
//		$pdf->Cell(66,3,"Érvényes negyedévente megújítva egy évig",0,0,'R');
		$pdf->Cell(63,3,"ÉRVÉNYES NEGYEDÉVENTE MEGÚJÍTVA",0,0,'R');

$pdf->MultiCell(0,0,$pdf->Image($kep,6,12,-320),1,'L');
$pdf->MultiCell(0,0,$pdf->Image("kepek/ervenyes.jpg",69,12,25),0,'L');
//$pdf->MultiCell(0,0,$pdf->Image("kepek/ervenyes.jpg",72.1,12,25),0,'L');

$pdf->Ln(0);
$pdf->SetY(38);
$pdf->SetFont('Arial','',5);
$pdf->MultiCell(0,3,"Ezt az igazolványt az Utcai Szociális Segítõk Egyesülete állította ki és ezzel igazolja ".$adatlap[vezeteknev]." ".$adatlap[keresztnev]." hajléktalan személy regisztrációját (".$adatlap[regisztracio_ideje].") és folyamatos gondozását.",0,'C');
$pdf->Ln(0);
$pdf->SetFont('Arial','B',6);
$pdf->MultiCell(0,3,"Kérjük, ha megtalálta, vagy szükség esetén hívja a 34/511-028-as diszpécserszámot.",0,'C');
$pdf->Ln(1);
$pdf->AddPage();


///// ***** GUILLOCHE
$pdf->Image('kepek/guilloche.jpg'.$image, 0, 0, 100, 70);
$pdf->Image('kepek/logo.jpg',6,5.5,50,0);
$pdf->SetFont('Arial','',8);
$pdf->Cell(0,6,$igszam,1,1,'R');
$pdf->Code39(60,6,date(y).$_GET[id].'');
$pdf->MultiCell(0,0,$pdf->Image("kepek/ervenyes-vissz.jpg",5.9,12,25),0,'L');
$pdf->Ln(1);
$pdf->SetY(20);
$pdf->SetX(70);
$pdf->MultiCell(0,6, 'P.H.', 30 );
$pdf->SetY(38);
$pdf->SetFont('Arial','',5);
$pdf->MultiCell(0,3,"Ezt az igazolványt az Utcai Szociális Segítõk Egyesülete állította ki és ezzel igazolja ".$adatlap[vezeteknev]." ".$adatlap[keresztnev]." hajléktalan személy regisztrációját (".$adatlap[regisztracio_ideje].") és folyamatos gondozását.",0,'C');
$pdf->Ln(0);
$pdf->SetFont('Arial','B',6);
$pdf->MultiCell(0,3,"Kérjük, ha megtalálta, vagy szükség esetén hívja a 34/511-028-as diszpécserszámot.",0,'C');

//		$pdf->WriteHTML('Név: <b>'.mb_strtoupper($adatlap[vezeteknev]).' '.mb_strtoupper($adatlap[keresztnev]).'</b><br>Születési név: <b>'.mb_strtoupper($adatlap[szul_vezeteknev]).' '.mb_strtoupper($adatlap[szul_keresztnev]).'</b><br>Születési hely, idõ: <b>'.mb_strtoupper($adatlapx[cit_name]).', '.$adatlap[szul_ido].'</b><br>Anyja neve: <b>'.mb_strtoupper($adatlap[anyja_vezeteknev]).' '.mb_strtoupper($adatlap[anyja_keresztnev]).'</b><br>TAJ száma: <b>'.mb_strtoupper($adatlap[tajszam]).'');
//		$pdf->Ln(0);
	///// 
$pdf->Output();
?>