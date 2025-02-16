<?php

use PHPMailer\PHPMailer\PHPMailer;

class Mail {
  public static function getMailer(): PHPMailer {
    $mail = new PHPMailer();

    $mail->isSMTP();
    $mail->SMTPAuth = true;

    $mail->Host = env('MAIL_HOST');
    $mail->Username = env('MAIL_USERNAME');
    $mail->Password = env('MAIL_PASSWORD');

    $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));

    $mail->isHTML(true);
    
    return $mail;

  }
}