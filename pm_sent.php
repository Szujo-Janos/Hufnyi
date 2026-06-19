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
	echo "<br><p>Blah blah you arent logged in and stuff, you should do that or something</p><br>";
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
	
	//Next we come out of PHP and show some HTML, the inbox fullness, the pm we have sent that werent recieved or deleted yet
		  include("pm_bar.php");
        //Get all message that are sent by the logged in user, and that have the recieved field set to zero, meaning they have not been recieved, once read the view message page sets the recieved field for the message to 1
        $query = "SELECT * FROM pm WHERE sender='$user' AND recieved='0' ORDER BY frissites_datum DESC";
        $sqlinbox = mysql_query($query);
        
        //If there is a MySQL error we need to display the error because something has gone horribly wrong on the server.
        if(!$sqlinbox)
            {
            ?>
            <p><?php print '$query: '.$query.mysql_error();?></p>
            <?php
            }
        
        //If all pm sent by the user were recieved or deleted, then jsut say that there are no pm not recieved  
        elseif (!mysql_num_rows($sqlinbox) )
            {
           
		   echo "<div class='centered' id='my-timer'>Nincs elküldött üzenet!</div>";
						
            }
        
        //If there are pm that have not been recieved yet we need to display those pm to the user
        else
            {
            //Lets make a table for the pm to go in, to keep things organised and such
            ?>
            <table id="pattern-style-a" align="center" width="500px" border="0">
              <tr>
                  <td valign="top"><p><b><u>Tárgy</u></b></p></td>
                  <td valign="top"><p><b><u>Feladó</u></b></p></td>
				  <td valign="top"><p><b><u>Dátum</u></b></p></td>  
              </tr>
            <?php
            //This is a while loop that goes through the array while there are still things in it, getting the subject and reciever and displaying them
            while($inbox = mysql_fetch_array($sqlinbox))
                {
                $reciever = $inbox['reciever'];
                $subject = $inbox['subject'];
				$frissites = $inbox['frissites_datum'];
                ?>
                <tr>
                  <td  valign="top"><p><?php echo "$subject"; ?></p></td>
                  <td valign="top"><p><?php echo "$reciever"; ?></p></td>
				  <td valign="top"><p><?php echo "$frissites"; ?></p></td> 
                </tr>
                <?php
                }
            echo "</table>";
            }
        }    
    ?>