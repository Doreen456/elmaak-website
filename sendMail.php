<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $number = $_POST['number'] ?? '';
    $service = $_POST['service'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $message = $_POST['message'] ?? '';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'mail.elmaak.com'; // Wazohost mail server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@elmaak.com'; // Your email
        $mail->Password   = 'Elmaak@2025';   // TODO: Replace with your Wazohost email password
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        $mail->setFrom('info@elmaak.com', 'Elmaak Website');
        $mail->addAddress('info@elmaak.com'); // Send to self (you can add more)

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission';
        $mail->Body    = "<h3>New Message from Contact Form</h3>
                          <p><b>Name:</b> {$name}</p>
                          <p><b>Email:</b> {$email}</p>
                          <p><b>Mobile:</b> {$number}</p>
                          <p><b>Service:</b> {$service}</p>
                          <p><b>Date:</b> {$date}</p>
                          <p><b>Time:</b> {$time}</p>
                          <p><b>Message:</b><br>{$message}</p>";

        $mail->send();
header("Location: " . $_SERVER["HTTP_REFERER"] . "?status=success");
exit();

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>