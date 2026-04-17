<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendOTP($email, $otp){

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'greatayush82@gmail.com'; // 🔥 change
        $mail->Password = 'izzo rjlu bqtp dzvj';   // 🔥 change

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // localhost fix
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('greatayush82@gmail.com', 'CMS System');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'OTP Verification';
        $mail->Body = "
            <h2>Your OTP is: $otp</h2>
            <p>Valid for 5 minutes</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}