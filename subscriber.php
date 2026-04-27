<?php
include("function.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(isset($_POST['subscriberemail'])){

 echo $email=$_POST['subscriberemail'];
// Check if email already exists
$sql = "SELECT * FROM subscribe_tbl WHERE email='$email'";
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) {
  echo '<p style="color:red;">Email already subscribed .</p>';
} else {
$email_config=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM email_setting WHERE id=1"));


$host=$email_config['host'];
$port=$email_config['port'];
$username='jeet.websutility@gmail.com';
$password='xcummtxptbvdatcm';



$email_temp='
<table style="border: solid 2px #DDEEEE; border-collapse: collapse; border-spacing: 0; font: normal 14px Roboto, sans-serif;">
  <thead>
  <tr>
     <th style="background-color: #DDEFEF; border: solid 1px #DDEEEE; color: #336B6B;  padding: 10px; text-align: left; text-shadow: 1px 1px 1px #fff; text-align:center;" colspan="2">
       Subscripstion
      </th>


    </tr>
    <tr>
      <th style="background-color: #DDEFEF; border: solid 1px #DDEEEE; color: #336B6B;  padding: 10px; text-align: left; text-shadow: 1px 1px 1px #fff;">
    Sno.
      </th>
     <th style="background-color: #DDEFEF; border: solid 1px #DDEEEE; color: #336B6B;  padding: 10px; text-align: left; text-shadow: 1px 1px 1px #fff;">
        Email Address
      </th>


    </tr>

  </thead>
  <tbody>
    <tr>
<td>1. </td>
        <td style="border: solid 1px #DDEEEE; color: #333; padding: 10px; text-shadow: 1px 1px 1px #fff;">'.$email.'</td>

  
    </tr>
  </tbody>
</table>
';



    $mail = new PHPMailer(true);
    #$mail->SMTPDebug = 2;
    $mail->isSMTP();                                           
    $mail->Host       = $host;                     
    $mail->SMTPAuth   = true;                                   
    $mail->Username   = ''.$username.'';                    
    $mail->Password   = ''.$password.'';                             
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
    $mail->Port       = $port;                                    
    $mail->setFrom($username, 'Show Art Production | Subscripstion');
    $mail->addAddress('radha.websutility@gmail.com'); 
     //$mail->addAddress($username);        
    $mail->isHTML(true);                                 
    $mail->Subject = 'Show Art Production:New Subscripstion';
    $mail->Body    = $email_temp;
   

if($mail->send()){

 // Insert email into database
  $sql = "INSERT INTO subscribe_tbl (email) VALUES ('$email')";
  if (mysqli_query($conn, $sql)) {
    echo '<p style="color:green;">Email subscribed successfully.</p>';
  } else {
    echo '<p style="color:red;">Error subscribing email.</p>';
  }
}else{
   echo "not working2";
}


}


}else{
  echo "not working4";
}

?>