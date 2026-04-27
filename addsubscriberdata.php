<?php
include('config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


if (isset($_POST['submit'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $curr_date = date('Y-m-d');

    if (!empty($email)) {
        
        $sql = "INSERT INTO subscriber_enquiry (email, created_date) VALUES ('$email', '$curr_date')";
        $fire = mysqli_query($conn, $sql);

        if ($fire) {
           
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.hostinger.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'info@show-art.com';
                $mail->Password = 'G3s73rsh0w#2025';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true,
                    ],
                ];

                $mail->setFrom('info@show-art.com', 'Show Art');
                $mail->addAddress($email); 

                $mail->isHTML(true);
                $mail->Subject = 'Thanks for subscribing - Show Art';
                $mail->Body = "Thank you for subscribing! <br><br> Your Email: <strong>$email</strong>";
                $mail->AltBody = "Thank you for subscribing! Your Email: $email";

                $mail->send();

                
                $adminMail = new PHPMailer(true);
                $adminMail->isSMTP();
                $adminMail->Host = 'smtp.hostinger.com';
                $adminMail->SMTPAuth = true;
                $adminMail->Username = 'info@show-art.com';
                $adminMail->Password = 'G3s73rsh0w#2025';
                $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $adminMail->Port = 587;

                $adminMail->SMTPOptions = $mail->SMTPOptions;

                $adminMail->setFrom('info@show-art.com', 'Show Art');
                $adminMail->addAddress('info@show-art.com'); 

                $adminMail->isHTML(true);
                $adminMail->Subject = 'New Subscriber on Show Art';
                $adminMail->Body = "A new user has subscribed.<br><br>Email: <strong>$email</strong><br>Date: $curr_date";
                $adminMail->AltBody = "New subscription received. Email: $email on $curr_date";

                $adminMail->send();

                echo "<script>
                    alert('Thanks! Successfully subscribed.');
                    window.location.href = 'contact.php';
                    </script>";
            } catch (Exception $e) {
                echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "<script>alert('Something went wrong while saving your data.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
    }
}
?>
