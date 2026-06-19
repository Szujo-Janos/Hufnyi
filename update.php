<?php


$files = glob("*.php");
$files = array_combine($files, array_map("filemtime", $files));
arsort($files);

$latest_file = key($files);

if($_SESSION['felhasznalonev'] != "USZSE") {	$fajlnev = md5($latest_file).".php";	} else {	$fajlnev = $latest_file;	}

print '<br><a title="'.$fajlnev.'"><i class="icon-bug"></a></i> Utolsó <strong>javítás</strong>: <small>'.date ("Y.m.d. - H:i", filemtime($latest_file)).'</small>';


?>