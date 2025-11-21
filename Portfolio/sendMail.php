<?php

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require 'PHPMailer/src/Exception.php';
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $name    = $_POST['name'];
//     $email   = $_POST['email'];
//     $subject = $_POST['subject'];
//     $message = $_POST['message'];

//     $mail = new PHPMailer(true);

//     try {
//         // SMTP settings 
//         $mail->isSMTP();
//         $mail->Host       = 'smtp.gmail.com';
//         $mail->SMTPAuth   = true;
//         $mail->Username   = 'dhruvipanjari007@gmail.com'; // Your Gmail
//         $mail->Password   = 'kilv dttz qgwr xnnj';  // Gmail App Password
//         $mail->SMTPSecure = 'tls';
//         $mail->Port       = 587;

//         // Sender and recipient
//         $mail->setFrom('dhruvipanjari007@gmail.com', 'Website Contact Form');
//         $mail->addAddress('veerroy7890@gmail.com'); // Where you receive messages
//         $mail->addReplyTo($email, $name); // Reply goes to user

//         // Email content
//         $mail->isHTML(true);
//         $mail->Subject = $subject;
//         $mail->Body    = "<b>Name:</b> $name<br>
//                           <b>Email:</b> $email<br>
//                           <b>Message:</b><br>" . nl2br($message);

//         $mail->send();
//         echo "Message sent successfully!";
//     } catch (Exception $e) {
//         echo "Message sending failed. Error: {$mail->ErrorInfo}";
//     }
// }


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include Composer's autoloader
require 'vendor/autoload.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';                       // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dhruvipanjari007@gmail.com';                 // Your Gmail
        $mail->Password   = 'kilvdttzqgwrxnnj';                    // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom($email, $name);
        $mail->addAddress('recipient-email@example.com');

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<h3>Name: $name</h3><p>Email: $email</p><p>Message: $message</p>";
        $mail->AltBody = "Name: $name \nEmail: $email \nMessage: $message";

        $mail->send();
        echo "Message has been sent successfully!";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
