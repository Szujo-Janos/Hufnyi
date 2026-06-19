<?
require("fpdf/fpdf.php");
$ma = date('Y-m-d');
//$ma = $_GET['datum'];
$adb = '7';
//$ma = '2012-04-15';
class PDF extends FPDF {

function Header()
{
    // Select Arial bold 15
	$this->Image('kepek/logo.jpg',10,10,0,0);
    $this->SetFont('Arial','B',15);
    // Framed title
    $this->MultiCell(0,6,"HÁTTÉRIRODAI NAPLÓ – UTCAI SZOCIÁLIS MUNKA GONDOZÓ SZOLGÁLAT 3",0,'R');
	 $this->Ln(7);
	 $this->SetFont('Arial','I',12);
	 $this->MultiCell(0,6,"Ügyeletes aláírása: ...................................................... | ......................................................",0,'R');
    // Line break
    $this->Ln(15);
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

        $w=array(27,36,47,45,35,35,35,35,35,35,35);

        // send the headers to the PDF document

        for($i=0;$i<count($header);$i++)
//      $this->Cell($w[$i],17,$header[$i],1,0,'C',1);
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

        //$this->Cell($w[0],16,$row[0],'LRBT',0,'C',$fill); 
		 $this->Cell($w[0],16,$row[0],'LRBT',0,'C',$fill);

        // set colors to show a URL style link

        $this->SetTextColor(0,0,0);
        $this->SetFont('Arial','',10);
        $this->Cell($w[1],16,$row[1],'LRBT',0,'C',$fill);

        // restore normal color settings

        $this->SetTextColor(0);
		$this->SetFont('Arial','',10);
        $this->Cell($w[2],16,$row[2],'LRBT',0,'C',$fill);
		$this->SetFont('Arial','',10);
        $this->Cell($w[3],16,$row[3],'LRBT',0,'C',$fill);
		$this->Cell($w[4],16,$row[4],'LRBT',0,'C',$fill);
		$this->Cell($w[5],16,$row[5],'LRBT',0,'C',$fill);
		$this->Cell($w[6],16,$row[6],'LRBT',0,'C',$fill);
		$this->Cell($w[7],16,$row[7],'LRBT',0,'C',$fill);
		$this->Cell($w[8],16,$row[8],'LRBT',0,'C',$fill);
		$this->Cell($w[9],16,$row[9],'LRBT',0,'C',$fill);
		$this->Cell($w[10],16,$row[10],'LRBT',0,'C',$fill);
		/*
		$this->Cell($w[11],6,$row[11],'LRBT',0,'C',$fill);
		$this->Cell($w[12],6,$row[12],'LRBT',0,'C',$fill);
		$this->Cell($w[13],6,$row[13],'LRBT',0,'C',$fill);
		$this->Cell($w[14],6,$row[14],'LRBT',0,'C',$fill);
		$this->Cell($w[15],6,$row[15],'LRBT',0,'C',$fill);
		$this->Cell($w[16],6,$row[16],'LRBT',0,'C',$fill);
		$this->Cell($w[17],6,$row[17],'LRBT',0,'C',$fill);
		$this->Cell($w[18],6,$row[18],'LRBT',0,'C',$fill);
		$this->Cell($w[19],6,$row[19],'LRBT',0,'C',$fill);
		$this->Cell($w[20],6,$row[20],'LRBT',0,'C',$fill);
		$this->Cell($w[21],6,$row[21],'LRBT',0,'C',$fill);
		//$this->Cell($w[22],6,$row[22],'LRBT',0,'C',$fill);
	//	$this->Cell($w[23],6,$row[23],'LRBT',0,'C',$fill);
	*/


        $this->Ln();

        // flips from true to false and vise versa

        $fill =! $fill;

        }

        $this->Cell(array_sum($w),0,'','T');

        }
/////
  function BuildTable2($header2,$data2) {

//Title

    $this->SetFont('Arial','B',15);
    $this->Ln();
    //Ensure table header is output
    parent::Header2();
	
        //Colors, line width and bold font
		$this->SetFont('Arial','B',9);
        $this->SetFillColor(0,0,0);
        $this->SetTextColor(255);
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(.3);
        $this->SetFont('','B');

        //Header

        // make an array for the column widths

        //$w2=array(30,30,30,30,30,30,30,30,30,30,30);

        // send the headers to the PDF document

        for($i=0;$i<count($header2);$i++)
        $this->Cell($w[$i],7,$header[$i],1,0,'C',1);
        $this->Ln();

        //Color and font restoration

        $this->SetFillColor(220);
        $this->SetTextColor(0);
        $this->SetFont('');



        //now spool out the data from the $data array

        $fill=true; // used to alternate row color backgrounds

        foreach($data2 as $row2)

        {

        $this->Cell($w[0],16,$row2[0],'LRBT',0,'C',$fill);

        // set colors to show a URL style link

        $this->SetTextColor(0,0,0);
        $this->SetFont('Arial','',10);
        $this->Cell($w[1],16,$row2[1],'LRBT',0,'C',$fill);

        // restore normal color settings

        $this->SetTextColor(0);
		$this->SetFont('Arial','',10);
        $this->Cell($w[2],6,$row[2],'LRBT',0,'C',$fill);
		$this->SetFont('Arial','',10);
        $this->Cell($w[3],16,$row2[3],'LRBT',0,'C',$fill);
		$this->Cell($w[4],16,$row2[4],'LRBT',0,'C',$fill);
		$this->Cell($w[5],16,$row2[5],'LRBT',0,'C',$fill);
		$this->Cell($w[6],16,$row2[6],'LRBT',0,'C',$fill);
		$this->Cell($w[7],16,$row2[7],'LRBT',0,'C',$fill);
		$this->Cell($w[8],16,$row2[8],'LRBT',0,'C',$fill);
		$this->Cell($w[9],16,$row2[9],'LRBT',0,'C',$fill);
		$this->Cell($w[10],16,$row2[10],'LRBT',0,'C',$fill);
		/* 
		$this->Cell($w2[11],6,$row2[11],'LRBT',0,'C',$fill);
		$this->Cell($w2[12],6,$row2[12],'LRBT',0,'C',$fill);
		$this->Cell($w2[13],6,$row2[13],'LRBT',0,'C',$fill);
		$this->Cell($w2[14],6,$row2[14],'LRBT',0,'C',$fill);
		$this->Cell($w2[15],6,$row2[15],'LRBT',0,'C',$fill);
		$this->Cell($w2[16],6,$row2[16],'LRBT',0,'C',$fill);
		$this->Cell($w2[17],6,$row2[17],'LRBT',0,'C',$fill);
		$this->Cell($w2[18],6,$row2[18],'LRBT',0,'C',$fill);
		$this->Cell($w2[19],6,$row2[19],'LRBT',0,'C',$fill);
		$this->Cell($w2[20],6,$row2[20],'LRBT',0,'C',$fill);
		$this->Cell($w2[21],6,$row2[21],'LRBT',0,'C',$fill);
		//$this->Cell($w[22],6,$row[22],'LRBT',0,'C',$fill);
	//	$this->Cell($w[23],6,$row[23],'LRBT',0,'C',$fill);
	*/


        $this->Ln();

        // flips from true to false and vise versa

        $fill =! $fill;

        }

        $this->Cell(array_sum($w2),0,'','T');

        }
/////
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

$sql = 'SELECT * FROM teruleti_munka WHERE frissites_datum = "'.$ma.'" AND adatbazis = "'.$adb.'" AND tipus = "0" ';
//Set maximum rows per page

$result = mysql_query($sql, $connection)

        or die( "Could not execute sql: $sql");
$szam = 0;
$szam = $szam + 1;
/// fekhely

// build the data array from the database records.
While($row = mysql_fetch_array($result)) {

////
        $data[] = array($row['adminisztracio'],trim($row['adomanyok_kezelese']), $row['telefonos_kapcsolattartas_ugyfel'], $row['telefonos_kapcsolattartas_onk'], $row['telefonos_kapcsolattartas_civil'], $row['bejelentes'], $row['informacio'], $row['szolgaltatasokhoz'], $row['munkahoz'], $row['lakhatashoz'], $row['iratpotlas']);
		
////

// build the data array from the database records.

$data2[] = array($row['fertotlenites'], $row['munkamegbeszeles'], $row['utcai_munka_elokeszites'], $row['onkentesek'], $row['posta'], $row['csoportfoglalkozas'], $row['segito_beszelgetes'], $row['elsosegely'],$row['csomagmegorzes'],$row['leltarozas'], $row['jogi_informacio']);
////
}

// start and build the PDF document

$pdf = new PDF();
//Column titles
$header=array('Adminisztráció',"Adományok kezelése","Tel. kapcs. Ügyfél érdekében",'Tel. kapcs. Önkormányzat','Tel. kapcs. Civil','Bejelentés','Információ','Szolg. hozz. segítése','Munka seg.','Lakh. seg.','Iratpótlás');

////
$header2=array("Fertõtlenítés",'Munkamegbeszélés','Utcai munka elõkészítése','Önkéntesek felkészítése','Posta átvétel','Csoportfoglalkozás','Segítõ beszélgetés','Elsõsegély nyújtás','Csomagmegõrzés','Leltár','Jogi információ');
////
$pdf->SetFont('Arial','',9);
$pdf->SetAutoPageBreak('true',25);
$pdf->AddPage('L','A3');
// call the table creation method
$pdf->BuildTable($header,$data);
$pdf->BuildTable($header2,$data2);
////
/*
$result = mysql_query("SELECT sum(teajarat) FROM teruleti_munka where frissites_datum ='".$ma."' AND adatbazis = '".$adb."' AND tipus = '1' "); 
$query_data=mysql_fetch_assoc($result);
$total_tea = (float) $query_data["sum(teajarat)"];
*/
////
////
$pdf->Ln(20);
	$pdf->SetFont('Arial','B',12);
	$pdf->MultiCell(0,7,"Kelt: Tatabánya, ".$ma."",0,'L');
	$pdf->Ln(15);
	$pdf->SetFont('Arial','B',12);
	$pdf->MultiCell(0,7,"P.H.",0,'C');
	$pdf->MultiCell(0,7,"..................................................................................\nEllenjegyezte",0,'R');
////

////
$pdf->Output();
//$pdf->Output('utca-forgalmi-naplo-3-'.$ma.'.pdf','I');
$pdf->Output('jelentesek/utca/3/'.$ma.'-utca-3-hatter-naplo.pdf','F');
//header("Location: jelentesek/utca/3/".$ma."-utca-3-hatter-naplo.pdf");
?>