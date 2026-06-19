<?php
$to      = 'example@example.com';
$subject = 'FIGYELMEZTETÉS!!';
$message = 'https://www.setcronjob.com/plan/renew';
$headers = 'From: example@example.com' . "\r\n" .
    'Reply-To: example@example.com' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();

mail($to, $subject, $message, $headers);
?>