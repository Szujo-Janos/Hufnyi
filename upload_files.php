<?php
require("auth.php");
include("inc.php");
print $header;
if (!ISSET($_POST['id'])) {
die("Nana!");
}
if($_FILES["uploadedfile"]["error"] != 0) {
die("Fájl hiba!");
} 
if($_FILES["uploaded_file"]["error"] != 0) {
die("Fájl hiba!");
} 

$intezmeny_id = $_SESSION['intezmeny_id'];
$nevx = mysql_fetch_array(mysql_query("SELECT * FROM hufnyi WHERE id = $_POST[id] AND intezmeny_id = '$intezmeny_id'"));
$nev = $nevx['vezeteknev']."_".$nevx['keresztnev'];
$nev = str_replace(array("Á","É","Ö","Ó","Õ","Ü","Ú","Û","Í","ö","ó","õ","ü","ú","é","á","û","í"," "),array("a","e","o","o","o","u","u","u","i","o","o","o","u","u","e","a","u","i","_"),$nev);
$nev = strtolower($nev);
//$nev = preg_replace('/[^A-Za-z0-9\-]/', '', $nev);

$fileNev = $_POST["fileNev"];
$nevx = $_POST["fileNev"];
$fileNev = str_replace(array("Á","É","Ö","Ó","Õ","Ü","Ú","Û","Í","ö","ó","õ","ü","ú","é","á","û","í"," "),array("a","e","o","o","o","u","u","u","i","o","o","o","u","u","e","a","u","i","_"),$fileNev);
$fileNev = strtolower($fileNev);
$fileNev = preg_replace('/[^A-Za-z0-9\-]/', '_', $fileNev);


// Access the $_FILES global variable for this specific file being uploaded
// and create local PHP variables from the $_FILES array of information

$fileName = $_FILES["uploadedfile"]["name"]; // The file name
$fileTmpLoc = $_FILES["uploadedfile"]["tmp_name"]; // File in the PHP tmp folder
$fileType = $_FILES["uploadedfile"]["type"]; // The type of file it is
$fileSize = $_FILES["uploadedfile"]["size"]; // File size in bytes
$fileErrorMsg = $_FILES["uploadedfile"]["error"]; // 0 for false... and 1 for true
$kaboom = explode(".", $fileName); // Split file name into an array using the dot
$fileExt = end($kaboom); // Now target the last array element to get the file extension

if($fileSize > 5242880) { // if file size is larger than 5 Megabytes
    echo $header . "<div class='centered' id='my-timer'>A fájl mérete túl nagy. Legyen 5 Mb alatt.</div>"; 
    unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
	header("refresh: 3; kep_fajl.php?id=".$_POST['id']."&adatbazis=".$_POST['adatbazis']."");
    exit();
}


// változtatás

$rnd = rand(1000,9999);

$fileName = $nev."_".$fileNev."-".$rnd.".".$fileExt;

$target_path = "upload_files/";

$target_path = $target_path . $fileName;

if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
    echo "";
} else{
    echo "";
}

$sql="INSERT INTO upload_files (`hid`, `file`, `nev`, `esetkezelo`, `intezmeny_id`) VALUES ('$_POST[id]','$target_path','$nevx','$esetkezelo','$intezmeny_id')";
mysql_query($sql);
echo $header . "<div class='centered' id='my-timer'>Betöltés...</div>"; 
header("refresh: 1; kep_fajl.php?id=".$_POST['id']."&adatbazis=".$_POST['adatbazis']."");
/// kikapcsolásnál

mysql_close();


?>