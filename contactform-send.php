<?php
session_start();
	include("inc.php");
	print $header;
print "<div class='centered' id='my-timer'>";
if($_SESSION["titok"] == $_POST["titok"]){
        //Send message or anything else...

if(isset($_POST['email'])) {

     
    // EDIT THE 2 LINES BELOW AS REQUIRED
    $email_to = "example@example.com";
    $email_subject = "HÜFNYI érdeklõdés";
     
     
    function died($error) {
        // your error code can go here
        echo "Sajnáljuk, de hiba történt a küldés során. ";
        echo "Ezeket a hibákat találta rendszerünk:<br /><br />";
        echo $error."<br /><br />";
        echo "Kérjük, javítsa ezeket.<br /><br />".$vissza;
        die();
    }
     
    // validation expected data exists
    if(!isset($_POST['first_name']) ||
        !isset($_POST['last_name']) ||
        !isset($_POST['email']) ||
        !isset($_POST['telephone']) ||
        !isset($_POST['comments'])) {
        died('Sajnáljuk, de hiba történt a küldés során.');       
    }
     
    $first_name = $_POST['first_name']; // required
    $last_name = $_POST['last_name']; // required
    $email_from = $_POST['email']; // required
    $telephone = $_POST['telephone']; // not required
    $comments = $_POST['comments']; // required
     
    $error_message = "";
    $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';
  if(!preg_match($email_exp,$email_from)) {
    $error_message .= 'Az emailcím nem tûnik valódinak.<br />';
  }
 /*
    $string_exp = "/^[A-Za-z .'-]+$/";
  if(!preg_match($string_exp,$first_name)) {
    $error_message .= 'The First Name you entered does not appear to be valid.<br />';
  }
  if(!preg_match($string_exp,$last_name)) {
    $error_message .= 'The Last Name you entered does not appear to be valid.<br />';
  }
 */
  if(strlen($comments) < 2) {
    $error_message .= 'Az üzenet szövegével probléma van.<br />';
  }
  if(strlen($error_message) > 0) {
    died($error_message);
  }
    $email_message = "Üzenet szövege:\n\n";
     
    function clean_string($string) {
      $bad = array("content-type","bcc:","to:","cc:","href");
      return str_replace($bad,"",$string);
    }
     
    $email_message .= "Vezetéknév: ".clean_string($first_name)."\n";
    $email_message .= "Keresztnév: ".clean_string($last_name)."\n";
    $email_message .= "Email: ".clean_string($email_from)."\n";
    $email_message .= "Telefon: ".clean_string($telephone)."\n";
    $email_message .= "Üzenet: ".clean_string($comments)."\n";
     
     
// create email headers
$headers = 'From: HÜFNYI kontakt <example@example.com>' . "\r\n";
'Reply-To: '.$email_from."\r\n" .
'X-Mailer: PHP/' . phpversion();
@mail($email_to, $email_subject, $email_message, $headers);
print "Köszönjük. Üzenetét megkaptuk."; header("refresh: 1; index.php");
} } else { print "A biztonsági kérdésre nem adott megfelelõ választ! Próbálja meg újra!"; }
//print "</p>".$vissza."</div>";

unset($_SESSION['titok']);
?>