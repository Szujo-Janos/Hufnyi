<?php

	require("auth.php");
	require("inc.php");
// Configure the Variables Below
$dbhost = $DBhost;
$dbusername = $DBuser;
$dbpasswd = $DBpass;
$database_name = $DBName;

// Database Stuff
$connection = mysql_connect("$dbhost","$dbusername","$dbpasswd") 
	or die ("Szerverhiba.");
	
$db = mysql_select_db("$database_name", $connection)
	or die("Szerverhiba.");
?>