<?php

	require("auth.php");
	require("inc.php");
	echo $header;
	echo $bar;
	$user = $esetkezelo;
		
//This checks to see if a user is logged in or not by seeing if the sessioned username varialble exists.
//You could change this check to however you want to validate your members, this is just how I did it.
if(!$user)
	{
	echo "<br>HIBA!<br>";
	}

else
	{
	//Query the database to see how many pm the logged in user has, then do a little math
	//Find the percentage that your inbox is full (message count divided by 50)
	//50 pm maximum, you can change that
	$sql = mysql_query ("SELECT pm_count FROM members WHERE username='$user'");
	$row = mysql_fetch_array ($sql);
	$pm_count = $row['pm_count'];
	
	//This is the math to figure out the percentage.
	//The message could divided by 50 then multiplied by 100 so we dont have a number less than 1
	$percent = $pm_count/'100';
	$percent = $percent * '100';
	
	//Next we come out of PHP and show some HTML, the inbox fullness, links to the other message system pages, the pm, etc.
include("pm_bar.php");
	//This stuff and the while loop will query the database, see if you have pm or not, and display them if you do
	$query = "SELECT * FROM pm WHERE reciever='$user' ORDER BY frissites_datum DESC";
	$sqlinbox = mysql_query($query);
	
	//We have a mysql error, we should probably let somone know about the error, so we should print the error
	if(!$sqlinbox)
		{
		?>
		<?php print '$query: '.$query.mysql_error();?>
		<?php
		}
	
	//There are no rows found for the user that is logged in, so that either means they have no pm or something broke, lets assume them they have no pm
	elseif (!mysql_num_rows($sqlinbox) )
		{
		?>
		<div class='centered' id='my-timer'>Hurrá, nincs üzeneted!</div>
		<?php
		}
	
	//There are no errors, and they do have pm, lets query the database and get the information after we make a table to put the information into
	else
		{
		//Ok, Lets center this whole table Im going to make just because I like it like that
		//Then we create a table 80% the total width, with 3 columns, The subject is 75% of the whole table, the sender is 120 pixels (should be plenty) and the select checkboxes only get 25 pixels
		?>
		<center>
		<form name="send" method="post" action="pm_delete.php">
		<table id="pattern-style-a" align="center" width="80%">
		<tr>
			<td width="25px" valign="top"><b><u></u></b></td>
		  <td width="75%" valign="top"><b><u>Tárgy</u></b></td>
		  <td width="120px" valign="top"><b><u>Feladó</u></b></td>
		  <td valign="top"><b><u>Dátum</u></b></td>  
		  <td width="25px" valign="top"><b><u>Törlés</u></b></td>
		</tr>
		<?php
		//Since everything is good so far and we earlier did a query to get all the message information we need to display the information. 
		//This while loop goes through the array outputting all of the message information
		while($inbox = mysql_fetch_array($sqlinbox))
			{
			//These are the variables we get from the array as it is going through the pm, we have the id of the private message, we have the person who sent the message, we have the subject of the message, and yeah thats it
			$pm_id = $inbox['id'];
			$sender = $inbox['sender'];
			$subject = $inbox['subject'];
			$datum = $inbox['frissites_datum'];
			$olvasva = $inbox['recieved'];
			
				//So lets show the subject and make that a link to the view message page, we will send the message id through the URL to the view message page so the message can be displayed
			//And also let the person see who sent it to them, if you want you can make that some sort of a link to view more stuff about the user, but Im not doing that here, I did it for my game though, similar to the viewmsg.php page but a different page, and with the senders id
			//And finally the checkboxes that are all stuck into an array and if they are selected we stick the private message id into the array
			//I will only let my users have a maximum of 50 messages, remeber that ok? Because that's the value I will later in another page
			//Here is finally the html output for the message data, the while loop keeps going untill it runs out of messages
			
				if ($olvasva !=1) { 
			$sor = '<td style="background-color:rgb(255,255,153);" width="75%" valign="middle"><b><a href="pm_viewmsg.php?msg_id='.$pm_id.'">'.$subject.'</a></b></td>';
			$level ='<img src="kepek/mail.png" height="16px" style="border:none;"/><div class="noti_bubble" id="n1" style="font-weight:bold; font-size:0.8em; color:white; background-color:red; padding-right:0px; position:relative; right:-10px; top:-24px; z-index:1; ">új</div>';
				} else { 
			$sor='<td width="75%" valign="middle"><a href="pm_viewmsg.php?msg_id='.$pm_id.'"><div style="height:100%;width:100%">'.$subject.'</div></a></td>';
			$level = '<img src="kepek/mail.png" height="16px" border="0">';  }
			?>
			  <tr>
			  <td valign="middle"><?= $level; ?></td>
			  <?= $sor; ?>
			  <td width="120px" valign="middle"><?php echo $sender; ?></td>
			  <td width="120px" valign="middle"><?php echo $datum; ?></td>
			  <td width="25px" valign="middle"><input name="pms[]" type="checkbox" value="<?php echo $pm_id; ?>"></td>
			</tr>
			<?php
			
			
			//This ends the while loop
			}
		//Here is a submit button for the form that sends the delete page the message ids in an array
		?>
		<tr>  
		<td colspan="5"><input type="submit" name="Submit" value="Üzenet törlése"></td>
		</tr>
		</table>
		</center>
		<?php
		//So this ends the else to see if it is all ok and having messages or not
		}
	
	//This ends that first thing that checks if you are logged in or not
	}
?>