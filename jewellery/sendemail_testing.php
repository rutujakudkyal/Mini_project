<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'rutujakudkyal02@gmail.com';   // your gmail
$mail->Password = 'vcbynlwnmvpxashs';     // app password
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('rutujakudkyal02@gmail.com');
$mail->addAddress('rupaliyarzal1410@gmail.com');

$mail->Subject = 'Test Email';
$mail->Body    = 'This is a test email';

if($mail->send()){
    echo "Email Sent Successfully";
}else{
    echo "Email Failed";
}
?>