<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load the three PHPMailer files and your email settings
require_once __DIR__ . "/phpmailer/Exception.php";
require_once __DIR__ . "/phpmailer/PHPMailer.php";
require_once __DIR__ . "/phpmailer/SMTP.php";
// Load the email settings only if this machine has them
$config_file = __DIR__ . "/mail_config.php";
if (file_exists($config_file)) {
    require_once $config_file;
}

// Sends one plain-text email. Returns true if it was sent, false if not.
function send_mail($to_email, $to_name, $subject, $body)
{
    global $mail_username, $mail_password, $mail_from_name, $mail_error;
        // No settings on this machine: skip sending
    if (!isset($mail_username) || !isset($mail_password)) {
        $mail_error = "Email is not configured on this machine.";
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // Log in to Gmail's mail server
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = $mail_username;
        $mail->Password   = $mail_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->Timeout = 10;

        // Who it is from, who it is to, and what it says
        $mail->setFrom($mail_username, $mail_from_name);
        $mail->addAddress($to_email, $to_name);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Keep the reason, so we can see what went wrong
        $mail_error = $mail->ErrorInfo;
        return false;
    }
}
?>