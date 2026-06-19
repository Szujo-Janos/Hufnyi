<?
require("fpdf/fpdf.php");
//$ma = date('Y-m-d');
$adb = '6';
$ma = '2012-04-12';
class PDF extends FPDF {

function Header()
{
    // Select Arial bold 15
	$this->Image('kepek/logo.jpg',10,10,0,0);
    $this->SetFont('Arial','B',15);
    // Framed title
    $this->MultiCell(0,6,"FORGALMI NAPLÓ – UTCAI SZOCIÁLIS MUNKA 2-ES GONDOZÓ SZOLGÁLAT",0,'R');
	 $this->Ln(7);
	 $this->SetFont('Arial','I',12);
	 $this->MultiCell(0,6,"Ügyeletes aláírása: ...................................................... | ......................................................",0,'R');
    // Line break
    $this->Ln(5);
}
        function BuildTable($header,$data) {

//Title

    $this->SetFont('Arial','B',15);
    $this->Ln();
    //Ensure table header is output
    parent::Header();
	
        //Colors, line width and bold font
		$this->SetFont('Arial','B',9);
        $this->SetFillColor(0,0,0);
        $this->SetTextColor(255);
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(.3);
        $this->SetFont('','B');

        //Header

        // make an array for the column widths

        //$w=array(10,80,80,25,25,25,25,25,25,25,25,25);
		$w=array(8,60,60,15,15,20,20,15,20,20,20,20,20,20,20,20,15);

        // send the headers to the PDF document

        for($i=0;$i<count($header);$i++)
        $this->Cell($w[$i],7,$header[$i],1,0,'C',1);
        $this->Ln();

        //Color and font restoration

        $this->SetFillColor(220);
        $this->SetTextColor(0);
        $this->SetFont('');



        //now spool out the data from the $data array

        $fill=true; // used to alternate row color backgrounds

        foreach($data as $row)

        {

        $this->Cell($w[0],5,$row[0],'LRBT',0,'C',$fill);

        // set colors to show a URL style link

        $this->SetTextColor(0,0,0);
        $this->SetFont('Arial','B',10);
        $this->Cell($w[1],5,$row[1],'LRBT',0,'C',$fill);

        // restore normal color settings

        $this->SetTextColor(0);
		$this->SetFont('Arial','',10);
        $this->Cell($w[2],5,$row[2],'LRBT',0,'C',$fill);
		$this->SetFont('Arial','',10);
        $this->Cell($w[3],5,$row[3],'LRBT',0,'C',$fill);
		$this->Cell($w[4],5,$row[4],'LRBT',0,'C',$fill);
		$this->Cell($w[5],5,$row[5],'LRBT',0,'C',$fill);
		$this->Cell($w[6],5,$row[6],'LRBT',0,'C',$fill);
		$this->Cell($w[7],5,$row[7],'LRBT',0,'C',$fill);
		$this->Cell($w[8],5,$row[8],'LRBT',0,'C',$fill);
		$this->Cell($w[9],5,$row[9],'LRBT',0,'C',$fill);
		$this->Cell($w[10],5,$row[10],'LRBT',0,'C',$fill);
		$this->Cell($w[11],5,$row[11],'LRBT',0,'C',$fill);
		$this->Cell($w[12],5,$row[12],'LRBT',0,'C',$fill);
		$this->Cell($w[13],5,$row[13],'LRBT',0,'C',$fill);
		$this->Cell($w[14],5,$row[14],'LRBT',0,'C',$fill);
		$this->Cell($w[15],5,$row[15],'LRBT',0,'C',$fill);
		$this->Cell($w[16],5,$row[16],'LRBT',0,'C',$fill);
		//$this->Cell($w[17],5,$row[17],'LRBT',0,'C',$fill);
		//$this->Cell($w[18],5,$row[18],'LRBT',0,'C',$fill);
		//$this->Cell($w[19],5,$row[19],'LRBT',0,'C',$fill);


        $this->Ln();

        // flips from true to false and vise versa

        $fill =! $fill;

        }

        $this->Cell(array_sum($w),0,'','T');

        }
		// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-25);
    // Arial italic 8
    $this->SetFont('Arial','BI',9);
    // Page number
    $this->Cell(0,10,'Utcai Szociális Segítõk Egyesülete - Alacsonyküszöbû Ellátások Integrált Intézménye | HÜFNYI Hajléktalan Ügyfélnyilvántartó Rendszer - www.hufnyi.hu','T',0,'C');
	$this->Ln(5);
	$this->SetFont('Arial','I',9);
	$this->Cell(0,10,'0000 Example City, Example street 1. | www.example.org | www.example.org | example@example.com | (00) 000-000',0,0,'C');
	$this->Ln(5);
	$this->SetFont('Arial','B',9);
	$this->Cell(0,10,$this->PageNo().'. oldal',0,0,'C');
}
}

//connect to database

$connection = mysql_connect("localhost", "hufnyi_db", "CHANGE_ME_DB_PASSWORD");

$db = "hufnyi_db";   mysql_query("SET NAMES 'latin2'");

mysql_select_db($db, $connection)

        or die( "Could not open $db database");

$sql = 'SELECT * FROM reszletek INNER JOIN helyszin ON reszletek.helyszin = helyszin.hid WHERE reszletek.frissites_datum = "'.$ma.'" AND reszletek.adatbazis = "'.$adb.'" ORDER BY reszletek.helyszin';

//$sql = 'SELECT * FROM reszletek WHERE frissites_datum = "'.$ma.'" AND adatbazis = "'.$adb.'" ORDER BY hid';

//Set maximum rows per page

$result = mysql_query($sql, $connection)

        or die( "Could not execute sql: $sql");
$szam = 0;
$szam = $szam + 1;
/// fekhely

// build the data array from the database records.
While($row = mysql_fetch_array($result)) {

$dataxxx = mysql_query("SELECT * FROM wsh_co_city WHERE cit_id ='".$row['cit_id']."'", $connection);
$varosx = mysql_fetch_array( $dataxxx );
$dxxx = mysql_query("SELECT * FROM hufnyi WHERE id ='".$row['id']."'", $connection);
$hufnyi = mysql_fetch_array( $dxxx );
			
////
        $data[] = array($szam++.".", trim($hufnyi['vezeteknev'])." ".trim($hufnyi['keresztnev']), trim($row['helyszin']." (".$varosx['cit_name']).")", $row['tea'], $row['etel'], $row['vitamin'], $row['gyertya'], $row['takaro'], $row['alafekvo'], $row['ruhapotlas'], $row['gyogyszer'], $row['krizisintervencio'], $row['segito_kapcsolat'], $row['elsosegely'], $row['informacio'], $row['esetkezeles'], $row['egyeb']);

}

// start and build the PDF document

$pdf = new PDF();
$wy=array(132,20,20,24,24,20,20,20,20,20,20,20,20,20);
//Column titles
$header=array('Ssz',"Név", "Helyszín",'Tea','Étel','Vitamin','Gyertya','Takaró','Aláfekvõ','Ruhapótlás','Gyógyszer','Krizis','Seg.kapcs','Elsõsegély','Információ','Esetkez.','Egyéb');
$pdf->SetFont('Arial','',9);
$pdf->SetAutoPageBreak('true',25);
$pdf->AddPage('L','A3');
// call the table creation method
$pdf->BuildTable($header,$data);
////
$result = mysql_query("SELECT sum(teajarat) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_tea = (float) $query_data["sum(teajarat)"];
////
$result = mysql_query("SELECT sum(szocterkep) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1'"); 
$query_data=mysql_fetch_assoc($result);
$total_szoc = (float) $query_data["sum(szocterkep)"];
////
$result = mysql_query("SELECT sum(terepfelmeres) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_terep = (float) $query_data["sum(terepfelmeres)"];
////
$result = mysql_query("SELECT sum(bejaras) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_bejar = (float) $query_data["sum(bejaras)"];
////
$result = mysql_query("SELECT sum(krizisintervencio) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_krizis = (float) $query_data["sum(krizisintervencio)"];
////
$result = mysql_query("SELECT sum(terv_szallitas) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_tszall = (float) $query_data["sum(terv_szallitas)"];
////
$result = mysql_query("SELECT sum(nterv_szallitas) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_ntszall = (float) $query_data["sum(nterv_szallitas)"];
////
$result = mysql_query("SELECT sum(vitamin) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_vit = (float) $query_data["sum(vitamin)"];
////
$result = mysql_query("SELECT sum(takaro) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_tak = (float) $query_data["sum(takaro)"];
////
$result = mysql_query("SELECT sum(gyogyszer) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_gyogy = (float) $query_data["sum(gyogyszer)"];
////
$result = mysql_query("SELECT sum(alafekvo) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_alafekvo = (float) $query_data["sum(alafekvo)"];
////
$result = mysql_query("SELECT sum(ruhapotlas) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_ruha = (float) $query_data["sum(ruhapotlas)"];
////
$result = mysql_query("SELECT sum(informacio) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_info = (float) $query_data["sum(informacio)"];
////
$result = mysql_query("SELECT sum(esetkezeles) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_eset = (float) $query_data["sum(esetkezeles)"];
////
$result = mysql_query("SELECT sum(segito_kapcsolat) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_seg = (float) $query_data["sum(segito_kapcsolat)"];
////
$result = mysql_query("SELECT sum(elsosegely) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_elso = (float) $query_data["sum(elsosegely)"];
////
////
$pdf->Ln();
////
/*
$pdf->SetFont('Arial','B',10);
        $pdf->Cell($wy[0],7,'UTCAI SZOCIÁLIS MUNKA NAPI ÖSSZESÍTÉSE','LRBT',0,'C',$fill);
		$pdf->Cell($wy[1],7,$total_tea,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[2],7,$total_krizis,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[3],7,$total_tszall,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[4],7,$total_ntszall,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[5],7,$total_vit,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[6],7,$total_gyogy,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[7],7,$total_tak,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[8],7,$total_alafekvo,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[9],7,$total_ruha,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[10],7,$total_info,'LRBT',0,'C',$fill);
		$pdf->Cell($wy[11],7,$total_eset,'LRBT',0,'C',$fill);
		//$pdf->Cell($wy[12],7,$total_seg,'LRBT',0,'C',$fill);
		//$pdf->Cell($wy[13],7,$total_elso,'LRBT',0,'C',$fill);
		*/
$pdf->Ln(15);
	$pdf->SetFont('Arial','B',12);
	$pdf->MultiCell(0,7,"Kelt: Tatabánya, ".$ma."",0,'L');
	//$pdf->Ln(10);
	$pdf->SetFont('Arial','B',12);
	$pdf->MultiCell(0,7,"P.H.",0,'C');
	$pdf->MultiCell(0,7,"..................................................................................\nEllenjegyezte",0,'R');
////
$pdf->Output('teruleten-vegzett-munka'.$ma.'.pdf','I');
//$pdf->Output('jelentesek/idoszakos/idoszakos-forgalmi-naplo-'.$ma.'.pdf','F');
//header("Location: jelentesek/idoszakos/idoszakos-forgalmi-naplo-".$ma.".pdf");
?>