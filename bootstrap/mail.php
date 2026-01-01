<?php
use PHPMailer\PHPMailer\PHPMailer;
$phpmailer = new PHPMailer();
$phpmailer->isSMTP();
$phpmailer->Host = 'sandbox.smtp.mailtrap.io';
$phpmailer->SMTPAuth = true;
$phpmailer->Port = 25;
$phpmailer->Username = '4a24b6ead6cf06';
$phpmailer->Password = 'da88a0dce139a6';
$phpmailer->setFrom('test@mailtrap.io','Authentication Project');
$phpmailer->isHtml(true);
