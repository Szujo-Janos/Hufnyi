<?php
	require("auth.php");
	require("inc.php");
	echo $header;
	echo $bar;
	$user = $esetkezelo;

if (ISSET($_POST['valasz'])) {
		$reciever1 = $_POST['reciever1'];
		$datum1 = $_POST['datum'];
		$subject1 = "RE: ".$_POST['subject1'];
        $message1 = "*****\nRE: ".$reciever1." írta ekkor: ".$datum1."\n".$_POST['message1'];
 }
    //This checks to see if a user is logged in or not by seeing if the sessioned username varialble exists.
	//You could change this check to however you want to validate your members, this is just how I did it.
	print '<table id="pattern-style-a" align="center" width="500px">';
    if(!$user)
        {
        die("Nem vagy bejelentkezve!");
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
      
	  include("pm_bar.php");
	  
        //So here we get the variable submitted through the form to this page
        $reciever = $_POST['username'];
		$subject = $_POST['subject'];
        $message = $_POST['message'];
        $error = '0';
        
        //If they are all blank we jsut say to compose a message
        if(!$reciever AND !$subject AND !$message)
            {
            ?>
            Üzenet küldése
            <br>
            <?php
            }
        
        //Since this form was partially filled out we need to return an error message
        else
            {
            if (!$reciever)
                {
                $error = 'Minden mezõt ki kell tölteni!';
                }
            
            if (!$subject)
                {
                $error = 'Minden mezõt ki kell tölteni!';
                }
            
            if (!$message)
                {
                $error = 'Minden mezõt ki kell tölteni!';
                }
            
            //If the variable error is not set to zero, we have a problem and should show the error message
            if($error != '0')
                {
                echo "$error<br>";
                }
            
            //There are no errors so far which means the form is completely filled out    
            else
                {
                //Are the trying to send a message to a real user or to something they just made up?
                $user_check = mysql_query("SELECT username FROM members WHERE username='$reciever'");
                $user_check = mysql_num_rows($user_check);
                
                //The user is real and not made up if this is true
                if($user_check > '0')
                    {
                    //There might already be a sessioned time variable, if so we need to get it for the flood check
                    $time = $_SESSION['time'];
                    
                    //If there is a time variable already, set it to the varialbe $old_time
                    if($time > '0')
                        {
                        $old_time = $time;
                        }
                    
                    //Here we get the minutes and seconds on the server time using the date function, and set that to the $time variable
                    //Now we find the difference between this time ($time) and the time that the page was submitted ($old_time)
                    $time = date('is');
                    $difference = $time - $old_time;
                    
                    $_SESSION['time'] = $time;
                    
                    //If the two times have a difference greater or equal to 15, which is 15 seconds, they can submit the message, this is for flood protection
                    if($difference >= '3')
                        {
                        //Get their private message count
                        $sql = mysql_query ("SELECT pm_count FROM members WHERE username='$reciever'");
                        $row = mysql_fetch_array ($sql);
                        $pm_count = $row['pm_count'];
                        
                        //You cant have more than 50 private pm, if they try sending a message to a user with a full inbox return an error message
                        if(pm_count == '100')
                            {
                            $error = $reciever." postafiókja megtelt. Az üzenetet nem kézbesíti a rendszer.";
                            }
                            
                        else
                            {    
                            //And now we stick the message in the database with all the correct information
                            mysql_query("INSERT INTO pm (reciever, sender, subject, message) VALUES('$reciever', '$user', '$subject', '$message')") or die (mysql_error());
							//Add 1 to the pm count, update the reciever with the new pm count
							$pm_count++;
							mysql_query("UPDATE members SET pm_count='$pm_count' WHERE username='$reciever' ORDER BY frissites_datum DESC");
                            }
                            
                        //Let the user know everything went ok.
                        echo "<div class='centered' id='my-timer'>Sikeresen elküldted az üzenetet!</div>";
						header("refresh: 1; pm_inbox.php");
						exit;
                        }
                    
                    //Since they are trying to send pm faster than every 15 seconds, give them an error message    
                    else
                        {
                        $error = "Várnod kell legalább 15 másodpercet a következõ üzenet küldéséig.";
							
                        }
                    }
                
                //If they mis spelled or, made up a username, then give an error message telling them its wrong.
                else
                    {
                    $error = "Ilyen nevû kolléga ( ".$reciever." ) nincs a rendszerben. A névlista linkre mutatva megtalálod a címzettek listáját.";
                    }
                }
            }
            
        //Since we may have set the error variable to something while trying to send the messae, we need another error check
        if($error != '0')
            {
            echo "<div class='centered' id='my-timer'>$error</div><br>";
			header("refresh: 5; pm_inbox.php");
						exit;
            }
            
        else
            {
            //Here's the form for the input
            
			
			?>
            <form name="send" method="post" action="pm_compose.php">
		
			
              <tr>
                <td width="150px" align="left" valign="middle"><b>Címzett neve</b></td>
                <td width="150px" align="left" valign="middle">
				
				<input id="tags" name="username" type="text" id="username" value="<?php echo "$reciever1"; ?>"> <a title=" 
						<?
						$uname = mysql_query('SELECT username FROM members WHERE aktiv = 1 ORDER BY username ASC ') or die(mysql_error());
						while($unev = mysql_fetch_array( $uname )) { 
					    print $unev[username].', ';
								} ?>
				">Névlista</a></td>
              </tr>
              
              <tr>
                <td width="150px" align="left" valign="middle"><b>Tárgy</b></td>
                <td width="" align="left" valign="middle"><input name="subject" type="text" id="subject" value="<?php echo "$subject1"; ?>"></td>
              </tr>
              
              <tr>
                <td width="150px" align="left" valign="top"><b>Üzenet szövege</b></td>
                <td width="" align="left" valign="top"><textarea name="message" type="text" id="message" cols="50" rows="10"><?php echo "$message1"; ?></textarea></td>
              </tr>
                  
              <tr>  
                <td></td>
                <td><input type="submit" name="Submit" value="Üzenet küldése"></td>
              </tr>
            </table>
            </center>
            </form>
            <?php
            }
        }    
    ?>