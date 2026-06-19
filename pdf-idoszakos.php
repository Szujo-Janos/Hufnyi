<?
ob_start();
if (!ISSET($_GET['melyiknap'])) {
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
print "<p align='center'><div class='kimutatas'>";
print "<h1>Manuális pdf generálás</h1>";
print "<p>A megadott dátum napjáról készíti el a forgalmi naplót!</p>";
print"<form name='melyiknap'><p><input type='text' name='melyiknap' value='".date('Y-m-d')."'><input type='submit' name='elkeszit' value='Ok'></p></form>";
} else {
require("fpdf/fpdf.php");

$ma = $_GET['melyiknap'];
//$ma = date('Y-m-d');
//$ma = '2012-03-07';
class PDF extends FPDF {

function Header()
{
    // Select Arial bold 15
	$this->Image('kepek/logo.jpg',10,10,0,0);
    $this->SetFont('Arial','B',15);
    // Framed title
    $this->MultiCell(0,6,"FORGALMI NAPLÓ – SPECIÁLIS ZSILIP SZOBA",0,'R');
	 $this->Ln(5);
	 $this->SetFont('Arial','I',12);
	 $this->MultiCell(0,6,"Ügyeletes aláírása: ......................................................",0,'R');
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

        $w=array(7,25,60,25,25,60,20,25,20,25,30,20,20,19,19);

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
        $this->SetFont('');
        $this->Cell($w[1],5,$row[1],'LRBT',0,'C',$fill);

        // restore normal color settings

        $this->SetTextColor(0);
		$this->SetFont('Arial','B',10);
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

$sql = 'SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE reszletek.frissites_datum = "'.$_GET['melyiknap'].'" AND adatbazis = "4" ORDER BY vezeteknev';
//Set maximum rows per page

$result = mysql_query($sql, $connection)

        or die( "Could not execute sql: $sql");
$szam = 0;
$szam = $szam + 1;
/// fekhely

// build the data array from the database records.
While($row = mysql_fetch_array($result)) {
/// ágyak
if ($row['agyi'] == 0) { $agyi = "";  } elseif ($row['agyi'] == 1) { $agyi = "1-es konténerben";  } elseif ($row['agyi'] == 2) { $agyi = "2-es konténerben"; } elseif ($row['agyi'] == 4) { $agyi = "3-as konténerben"; } else { $agyi = "krízis konténerben"; }
if ($row['agyii'] == 0) { $agyii = "";  } elseif ($row['agyii'] == 1) { $agyii = "a felsõ";  } else { $agyii = "az alsó"; }
if ($row['agyiii'] == 0) { $row['agyiii'] = "Nem aludt a zsilipszobában";  }
if ($row['agyiv'] == 0) { $agyiv = "";  } elseif ($row['agyiv'] == 1) { $agyiv = "ágy";  } elseif ($row['agyiv'] == 2) { $agyiv = "matrac"; } elseif ($row['agyiv'] == 3) { $agyiv = "föld"; } else { $agyiv = "szék"; }
$agy = $agyi.' '.$agyii.' '.$row["agyiii"].'. '.$agyiv;
/// adomány
/* if ($row['adomany'] == 0) { $adomany = "nem";  } elseif ($row['adomany'] == 1) { $adomany = "nem";  } elseif ($row['adomany'] == 2) { $adomany = "vitamin"; } elseif ($row['adomany'] == 3) { $adomany = "gyógyszer"; } elseif ($row['adomany'] == 4) { $adomany = "ruha"; } else { $adomany = "élelmiszer"; }
*/
/// Adomány
if (($row['gyogyszer'] == 'igen') OR ($row['ruhapotlas'] == 'igen') OR ($row['etel'] == 'igen')) {
$adomany = "igen";
} else {
$adomany = "nem";
}
////
        $data[] = array($szam++,$row['frissites_datum'],trim($row['vezeteknev']).' '.trim($row['keresztnev']), $row['szul_ido'], $row['tajszam'], $agy, $adomany, $row['mosas'], $row['tisztalkodas'], $row['melegites'], $row['csomagmegorzes'], $row['gyogyszer'], $row['ruhapotlas'], $row['etel'], $row['egyeb']);

}

// start and build the PDF document

$pdf = new PDF();

//Column titles
$header=array('Ssz','Dátum',"Ügyfél neve",'Születési év','TAJ-szám','Elfoglalt ágy','Adomány','Mosás','Tisztálkodás','Ételmelegítés','Csomagmegõrzés','Gyógyszer','Ruhapótlás','Élelmiszer','Egyéb');
$pdf->SetFont('Arial','',9);
$pdf->SetAutoPageBreak('true',25);
$pdf->AddPage('L','A3');
// call the table creation method
$pdf->BuildTable($header,$data);
////
$pdf->Ln(15);
	$pdf->SetFont('Arial','B',12);
	$pdf->MultiCell(0,7,"Kelt: Tatabánya, ".$ma."",0,'L');
	//$pdf->Ln(10);
	$pdf->SetFont('Arial','B',12);
	$pdf->MultiCell(0,7,"P.H.",0,'C');
	$pdf->MultiCell(0,7,"..................................................................................\nEllenjegyezte",0,'R');
////
//$pdf->Output('nappali-melegedo-forgalmi-naplo-'.$ma.'.pdf','I');
$pdf->Output('jelentesek/idoszakos/idoszakos-forgalmi-naplo-'.$ma.'.pdf','F');
header("Location: jelentesek/idoszakos/idoszakos-forgalmi-naplo-".$ma.".pdf");
}
ob_end_flush();
?>