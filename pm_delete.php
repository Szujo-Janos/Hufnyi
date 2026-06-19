<?php
require("auth.php");
	require("inc.php");
	echo $header;
	echo $bar;
$user = $esetkezelo;

//We do not have a user check on this page, because it seems silly to, you just send data to this page then it directs you right back to inbox

//We need to get the total number of private pm the user has
$sql = mysql_query ("SELECT pm_count FROM members WHERE username='$user'");
$row = mysql_fetch_array ($sql);
$pm_count = $row['pm_count'];
            
//A foreach loop for each pm in the array, get the values and set it as $pm_id because they were the ones selected for deletion
foreach($_POST['pms'] as $num => $pm_id)
	{
	//Delete the PM from the database
	mysql_query("DELETE FROM pm WHERE id='$pm_id' AND reciever='$user'");
	
	//Subtract a private message from the counter! YAY!
	$pm_count = $pm_count - '1';
	
	//Now update the members message count with the new value
	if ($pm_count<0) $pm_count = 0;
	mysql_query("UPDATE members SET pm_count='$pm_count' WHERE username='$user'");
	}
	
header("Location:pm_inbox.php");
?> 