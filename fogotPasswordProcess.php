<?php

include "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_GET["e"])) {
    $email = $_GET["e"];

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");

    $n = $rs->num_rows;

    if ($n == 1) {
        $code = uniqid();

        Database::iud("UPDATE `user` SET `verificationCode`='" . $code . "' WHERE `email`='" . $email . "'");

        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dilmisevindi246@gmail.com';
        $mail->Password = 'dkmpfuyzqhpzaxww';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom('dilmisevindi246@gmail.com', 'Reset Password');
        $mail->addReplyTo('dilmisevindi246@gmail.com', 'Reset Password');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Brocelle forgot password verification code.';
        $bodyContent = '<table style="width: 100%; font-family:sans-serif;">
    <tbody>
        <tr>
            <td align="center">
                <table style="max-width: 600px;">
                    <tr>
                        <td align="center">
                            <a href="#" style="font-size: 35px; font-weight: bold; color: black; text-decoration: none;">Borcelle Cake Shop</a>
                            <hr />
                        </td>
                    </tr>

                    <tr>

                        <td>
                            <h1 style="font-size: 35px; line-height: 45px; font-weight: 600;">Reset your Password</h1>
                            <p style="margin-bottom: 24px;">This is Your Brocelle Cake Shop Verification Code.</p>

                            <h1 style="color: red;">' . $code . '</h1>
                            
                            <p style="margin-top: 24px;">If you didn\'t ask to reset your password, you can ignore this email.</p>
                            <hr />
                        </td>
                    </tr>

                    <tr align="center">
                        <td style="font-weight: 500;">&copy; 2024 BorcelleCakeShop.lk || All Rights Reserved</td>
                    </tr>
                </table>
            </td>
        </tr>
    </tbody>
</table>';
        $bodyContent .= '******************';
        $mail->Body    = $bodyContent;

        if (!$mail->send()) {
            echo ("email Sendein fail");
        } else {
            echo ("success");
        }
    }
} else {

    echo ("Please Enter your name first");
}
