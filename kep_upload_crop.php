<?php
require("auth.php");
include("inc.php");
print $header;
if (!ISSET($_POST['id'])) {
die("Nana!");
}
$intezmeny_id = $_SESSION['intezmeny_id'];
$nevx = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = $_POST[id] AND intezmeny_id = '$intezmeny_id'"));
$nev = $nevx['vezeteknev']."_".$nevx['keresztnev'];
$nev = str_replace(array("Á","É","Ö","Ó","Õ","Ü","Ú","Û","Í","ö","ó","õ","ü","ú","é","á","û","í"," "),array("a","e","o","o","o","u","u","u","i","o","o","o","u","u","e","a","u","i",""),$nev);
$nev = strtolower($nev);
// Access the $_FILES global variable for this specific file being uploaded
// and create local PHP variables from the $_FILES array of information
$fileName = $_FILES["uploaded_file"]["name"];
//$fileName = time()."_".$_FILES["uploaded_file"]["name"]; // The file name
$fileTmpLoc = $_FILES["uploaded_file"]["tmp_name"]; // File in the PHP tmp folder
$fileType = $_FILES["uploaded_file"]["type"]; // The type of file it is
$fileSize = $_FILES["uploaded_file"]["size"]; // File size in bytes
$fileErrorMsg = $_FILES["uploaded_file"]["error"]; // 0 for false... and 1 for true
$kaboom = explode(".", $fileName); // Split file name into an array using the dot
$fileExt = end($kaboom); // Now target the last array element to get the file extension
// változtatás
$fileName = time()."-".$nev.".".$fileExt;
// START PHP Image Upload Error Handling --------------------------------------------------
if (!$fileTmpLoc) { // if file not chosen
    echo "ERROR: Please browse for a file before clicking the upload button.";
    exit();
} else if($fileSize > 5242880) { // if file size is larger than 5 Megabytes
    echo "ERROR: Your file was larger than 5 Megabytes in size.";
    unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
    exit();
} else if (!preg_match("/.(gif|jpg|png)$/i", $fileName) ) {
     // This condition is only if you wish to allow uploading of specific file types    
     echo "ERROR: Your image was not .gif, .jpg, or .png.";
     unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
     exit();
} else if ($fileErrorMsg == 1) { // if file upload error key is equal to 1
    echo "ERROR: An error occured while processing the file. Try again.";
    exit();
}
// END PHP Image Upload Error Handling ---------------------------------

// Place it into your "uploads" folder mow using the move_uploaded_file() function
$moveResult = move_uploaded_file($fileTmpLoc, "upload_pic/$fileName");
// Check to make sure the move result is true before continuing
if ($moveResult != true) {
    echo "ERROR: File not uploaded. Try again.";
    unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
    exit();
}
//unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder

// ---------- Include Adams Universal Image Resizing Function --------
include_once("kep_ak_php_img_lib_1.0.php");
$target_file = "upload_pic/$fileName";
$file_300 = "upload_pic/300_$fileName";
$wmax = 300;
$hmax = 300;
ak_img_resize($target_file, $file_300, $wmax, $hmax, $fileExt);
// ----------- End Adams Universal Image Resizing Function ----------
// ------ Start Adams Universal Image Thumbnail(Crop) Function ------
//$target_file = "upload_pic/resized_$fileName";
$target_file = "upload_pic/$fileName";
$file_150 = "upload_pic/150_$fileName";
$wmax = 150;
$hmax = 150;
//$wthumb = 150;
//$hthumb = 150;
ak_img_resize($target_file, $file_150, $wmax, $hmax, $fileExt);
//ak_img_thumb($target_file, $thumbnail, $wthumb, $hthumb, $fileExt);
// ------- End Adams Universal Image Thumbnail(Crop) Function -------
// Display things to the page so you can see what is happening for testing purposes
unlink("upload_pic/$fileName");

$ellenorzes = mysql_query("SELECT * FROM upload_pic WHERE hid = $_POST[id] AND intezmeny_id = '$intezmeny_id'");
$kep_torol = mysql_fetch_array($ellenorzes);

$regi_300 = $kep_torol['file_300'];
$regi_150 = $kep_torol['file_150'];

if (!mysql_num_rows($ellenorzes))
{
	$sql="INSERT INTO upload_pic (`hid`, `file_300`, `file_150`, `esetkezelo`, `intezmeny_id`) VALUES ('$_POST[id]','$file_300','$file_150','$esetkezelo', '$intezmeny_id')";

		if (!mysql_query($sql))
  			{
  			die('HIBA: ' . mysql_error());
  			}
} else {

		unlink("$regi_300");
		unlink("$regi_150");
		
	$sql="UPDATE upload_pic SET file_300 = '$file_300', file_150 = '$file_150', esetkezelo = '$esetkezelo' WHERE hid='$_POST[id]' AND intezmeny_id = '$intezmeny_id'";

		if (!mysql_query($sql))
  			{
  			die('HIBA: ' . mysql_error());
  			}
	
}
echo $header . "<div class='centered' id='my-timer'>Betöltés...</div>"; 
header("refresh: 1; kep_fajl.php?id=".$_POST['id']."&adatbazis=".$_POST['adatbazis']."");
/// kikapcsolásnál

mysql_close();
//print '<img src="'.$file_300.'"> <img src="'.$file_150.'"></form>';
//echo "The file named <strong>$fileName</strong> uploaded successfuly.<br /><br />";
//echo "It is <strong>$fileSize</strong> bytes in size.<br /><br />";
//echo "It is an <strong>$fileType</strong> type of file.<br /><br />";
//echo "The file extension is <strong>$fileExt</strong><br /><br />";
//echo "The Error Message output for this upload is: $fileErrorMsg";

?>