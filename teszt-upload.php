<? 
	ob_start();
	require("auth.php");
	require("inc.php");
	include("kapcsolat.php");
	echo $header;
	echo $bar;
?>

<?php

if ($HTTP_POST_FILES['ufile']['size'] > 400000) {

		print "A fájl mérete nem haladhatja meg a 400.000 bájtot!";
		exit;
		} else {


// Your file name you are uploading 
$file_name = $HTTP_POST_FILES['ufile']['name'];
$extension = end(explode(".", $file_name));


// random 4 digit to add to our file name 
// some people use date and time in stead of random digit 
//$random_digit=rand(0000,9999);
$random_digit=time();

//combine random digit to you file name to create new file name
//use dot (.) to combile these two variables

$new_file_name=$random_digit.".".$extension;

//set where you want to store files
//in this example we keep file in folder upload 
//$new_file_name = new upload file name
//for example upload file name cartoon.gif . $path will be upload/cartoon.gif
$path= "upload/".$new_file_name;
if($ufile !=none)
{
if(copy($HTTP_POST_FILES['ufile']['tmp_name'], $path))
{
echo "Sikeres feltöltés<BR/>";

//$new_file_name = new file name
//$HTTP_POST_FILES['ufile']['size'] = file size
//$HTTP_POST_FILES['ufile']['type'] = type of file
echo "File név :".$new_file_name."<BR/>"; 
echo "File méret :".$HTTP_POST_FILES['ufile']['size']."<BR/>"; 
echo "File típus :".$HTTP_POST_FILES['ufile']['type']."<BR/>"; 

$feltolt = "INSERT INTO `feltoltes`(`id`, `file`, `alias`,  `feltoltesmint`, `frissites_datum`,`esetkezelo`) VALUES ('$_SESSION['ember']', '$thumb_image_name', '$_POST[alias]', '$_POST[feltoltesmint]', CURRENT_TIMESTAMP, '$esetkezelo');"; 
	$data = mysql_query($feltolt);
	echo $header . "<div class='centered' id='my-timer'>Köszönöm, az adatok feldolgozása <b id='show-time'>4</b> másodpercen belül megtörténik</div>";
	header("refresh: 2; crop.php?nfn=".$new_file_name."");
}
else
{
echo "HIBA";
}
}
}
?>
<? include("footer.php"); 
ob_end_flush(); ?>