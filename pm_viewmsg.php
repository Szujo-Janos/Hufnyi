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
        echo "<br>Be kellene jelentkezni!<br>";
        }
        
    else
        {
        //We need to grab the msg_id variable from the URL.
        $msg_id = $_REQUEST['msg_id'];
        
        //Get all of the information about the message with the id number sent through the URL
        $view_msg = mysql_query("SELECT * FROM pm WHERE id = '$msg_id'");
        $msg = mysql_fetch_array($view_msg);
        
        $reciever = $msg['reciever'];
        $sender = $msg['sender'];
        $subject = $msg['subject'];
        $message = $msg['message'];
		$datum = $msg['frissites_datum'];
        
        //If the person who is supposed to recieve the message is the currently logged in user everything is good
        if($reciever == $user)
            {
            //The message was recieved, so lets update the message in the database so it wont show up in the sent page any more
            mysql_query("UPDATE pm SET recieved='1' WHERE id = '$msg_id'");
            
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
            
            //Now we will display the little navigation thing, the fullness of the inbox, then display message information stuff, like who its from, the subject, and the body
           	  include("pm_bar.php");
			  ?>
            
            <table id="pattern-style-a" align="center" width="500px">
              <tr>
                <td><b>Feladó:</b></td>
                <td><?php echo $sender; ?></a></td>
              </tr>
			  <tr>
                <td><b>Dátum:</b></td>
                <td><?php echo $datum; ?></td>
              </tr>
              
              <tr>
                <td><b>Tárgy:</b></td>
                <td><?php echo $subject; ?></td>
              </tr>
              
              <tr>    
                <td><b>Üzenet szövege:</b></td>
                <td><?php echo $message; ?></td>
              </tr>
    <tr>
               
        <td colspan="2">
            <form action="pm_compose.php" method="post">
                <p><input type="submit" value="Beérkezõ üzenetek"><input type="submit" value="Válasz"></p>
				<input type="hidden" name="reciever1" value="<?php echo $sender; ?>">
				<input type="hidden" name="valasz" value="valasz">
				<input type="hidden" name="subject1" value="<?php echo $subject; ?>">
				<input type="hidden" name="message1" value="<?php echo $message; ?>">
				<input type="hidden" name="datum" value="<?php echo $datum; ?>">
        </td>
    </tr>
			 
            </table>
            </center>
            <?php
            }
        //Everything is not good, someone tried to look at somone else's private message
        else
            {
            ?>
            Másnak a levelében turkálni nem szép dolog. El innen!
            <?php
            }
        }
    ?>