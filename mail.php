<?php
include("config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(isset($_POST['contact'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $add_date = date('Y-m-d');
    
    $host = 'smtp.hostinger.com';
    $port = 587;
    $username = 'info@show-art.com';
    $password = 'G3s73rsh0w#2025';

    $email_temp = '
    <table style="border: solid 2px #eef3f3ff; border-collapse: collapse; font: normal 14px Roboto, sans-serif;">
        <thead>
            <tr>
                <th style="background-color:#DDEFEF; padding:10px;">Full Name</th>
                <th style="background-color:#DDEFEF; padding:10px;">Phone Number</th>
                <th style="background-color:#DDEFEF; padding:10px;">Email Address</th>
                <th style="background-color:#DDEFEF; padding:10px;">Message</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:10px;">'.$name.'</td>
                <td style="padding:10px;">'.$phone.'</td>
                <td style="padding:10px;">'.$email.'</td>
                <td style="padding:10px;">'.$message.'</td>
            </tr>
        </tbody>
    </table>
    ';

    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port = $port;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom($username, 'Show Art | Contact');
        $mail->addAddress('info@show-art.com'); 

        $mail->isHTML(true);
        $mail->Subject = 'Show Art: New Enquiry';
        $mail->Body = $email_temp;

        if($mail->send()) {
            $query = "INSERT INTO enquiry_tbl (name, email, phone, message, receive_date, status) VALUES ('$name', '$email', '$phone', '$message', '$add_date', 1)";
            if(mysqli_query($conn, $query)) {
                echo "<script>alert('Message was  successfully sent, wait for our event coordinator to contact you shortly of call us at ‪+971 4 262 6989‬'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Database Error: ".mysqli_error($conn)."'); window.location.href='index.php';</script>";
            }
        } else {
            echo "<script>alert('Mailer Error: ".$mail->ErrorInfo."'); window.location.href='index.php';</script>";
        }

    } catch (Exception $e) {
        echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}'); window.location.href='index.php';</script>";
    }
}
?>