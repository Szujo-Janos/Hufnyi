<?
require("pdf/fpdf.php");
class PDF extends FPDF {

function Header()
{
    // Select Arial bold 15
    $this->SetFont('Arial','B',15);
    // Framed title
    $this->MultiCell(0,6,"Forgalmi Napló – Speciális Zsilip Szoba Nappali Melegedõ  |  Ügyeletes aláírása: ………….........................",0,'C');  
    // Line break
    $this->Ln(5);
}
        function BuildTable($header,$data) {

//Title

    $this->SetFont('Arial','B',15);
    //$this->Cell(0,6,'Forgalmi Napló – Speciális Zsilip Szoba Nappali Melegedõ  |  Ügyeletes aláírása: ………….........................',0,1,'C');
    $this->Ln(5);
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

        $w=array(7,20,50,20,20,20,20,20,20,20,20,20,20);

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

        $this->Cell($w[0],6,$row[0],'LR',0,'C',$fill);

        // set colors to show a URL style link

        $this->SetTextColor(0,0,0);
        $this->SetFont('');
        $this->Cell($w[1],6,$row[1],'LR',0,'L',$fill);

        // restore normal color settings

        $this->SetTextColor(0);
		$this->SetFont('Arial','B',9);
        $this->Cell($w[2],6,$row[2],'LR',0,'C',$fill);
		$this->SetFont('Arial','',9);
        $this->Cell($w[3],6,$row[3],'LR',0,'C',$fill);
		$this->Cell($w[4],6,$row[4],'LR',0,'C',$fill);
		$this->Cell($w[5],6,$row[5],'LR',0,'C',$fill);
		$this->Cell($w[6],6,$row[6],'LR',0,'C',$fill);
		$this->Cell($w[7],6,$row[7],'LR',0,'C',$fill);
		$this->Cell($w[8],6,$row[8],'LR',0,'C',$fill);
		$this->Cell($w[9],6,$row[9],'LR',0,'C',$fill);
		$this->Cell($w[10],6,$row[10],'LR',0,'C',$fill);
		$this->Cell($w[11],6,$row[11],'LR',0,'C',$fill);
		$this->Cell($w[12],6,$row[12],'LR',0,'C',$fill);
		$this->Cell($w[13],6,$row[13],'LR',0,'C',$fill);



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
    $this->Cell(0,10,'Készült az Utcai Szociális Segítõk Egyesülete - Alacsonyküszöbû Ellátások Inegrált Intézménye Hajléktalan Ügyfélnyilvántartó Rendszerével',0,0,'C');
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

$sql = 'SELECT * FROM hufnyi INNER JOIN reszletek ON hufnyi.id = reszletek.id WHERE  reszletek.frissites_datum AND adatbazis = "3" ORDER BY vezeteknev AND frissites_datum';
//Set maximum rows per page
$max = 25;
$result = mysql_query($sql, $connection)

        or die( "Could not execute sql: $sql");
$szam = 0;
$szam = $szam + 1;
// build the data array from the database records.

While($row = mysql_fetch_array($result)) {

        $data[] = array($szam++,$row['frissites_datum'],$row['vezeteknev'].$row['keresztnev'], $row['szul_ido'], $row['tisztalkodas'], $row['mosas'], $row['melegites'], $row['ugyintezes'], $row['szocialis'], $row['ruhapotlas'], $row['postacim'], $row['csomagmegorzes'], $row['egyeb']);

}

// start and build the PDF document

$pdf = new PDF();

//Column titles
$header=array('Ssz','Dátum',"Ügyfél neve",'Születési év','Tisztálkodás','Mosás szárítás','Ételmelegítés','Szociális ügyintézés','Szociális, mentális','Ruhapótlás','Postacím','Csomagmegõrzés','Egyéb');

$pdf->SetFont('Arial','',9);
$pdf->AddPage('L');

// call the table creation method

$pdf->BuildTable($header,$data);

$pdf->Output();
?>